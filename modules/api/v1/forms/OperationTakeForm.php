<?php

namespace app\modules\api\v1\forms;

use app\models\Batch;
use app\models\Box;
use app\models\Medicine;
use app\models\Operation;
use Yii;
use yii\base\Model;

class OperationTakeForm extends Model
{
  public $medicine_id;
  public $quantity;

  public function rules(): array
  {
    return [
      [['medicine_id', 'quantity'], 'required'],
      [['medicine_id', 'quantity'], 'integer', 'min' => 1],
      ['medicine_id', 'exist', 'targetClass' => Medicine::class, 'targetAttribute' => 'id'],
    ];
  }

  public function take(): ?array
  {
    if (!$this->validate()) {
      return null;
    }

    $transaction = Yii::$app->db->beginTransaction();
    try {
      $batches = Batch::findBySql(
        'SELECT * FROM {{%batches}} WHERE medicine_id = :mid AND expiration_date >= :today AND quantity > 0 ORDER BY expiration_date ASC, id ASC FOR UPDATE',
        [':mid' => $this->medicine_id, ':today' => date('Y-m-d')]
      )->all();

      $totalAvailable = array_sum(array_map(fn(Batch $b) => (int)$b->quantity, $batches));
      $requestedQty = (int)$this->quantity;

      if ($totalAvailable < $requestedQty) {
        $transaction->rollBack();
        $this->addError('quantity', 'Недостаточно годного препарата на складе');
        return null;
      }

      $remainingToTake = $requestedQty;
      $boxesToOpen = [];
      $batchesLog = [];

      foreach ($batches as $batch) {
        if ($remainingToTake <= 0) {
          break;
        }

        $takeFromBatch = min((int)$batch->quantity, $remainingToTake);
        $batch->quantity = (int)$batch->quantity - $takeFromBatch;
        $batch->save(false);

        $remainingToTake -= $takeFromBatch;
        $boxId = (int)$batch->box_id;
        if (!isset($boxesToOpen[$boxId])) {
          $boxesToOpen[$boxId] = 0;
        }
        $boxesToOpen[$boxId] += $takeFromBatch;
        $batchesLog[] = [
          'batch_id' => $batch->id,
          'box_id' => (int)$batch->box_id,
          'take_from_box' => $takeFromBatch,
        ];
      }

      $boxNumbers = Box::find()
        ->select(['number', 'id'])
        ->where(['id' => array_keys($boxesToOpen)])
        ->indexBy('id')
        ->column();

      $boxesToOpen = array_map(
        static fn($boxId, $quantity) => [
          'box_id' => $boxId,
          'box_number' => isset($boxNumbers[$boxId]) ? (int)$boxNumbers[$boxId] : null,
          'take_from_box' => $quantity,
        ],
        array_keys($boxesToOpen),
        array_values($boxesToOpen)
      );

      $medicine = Medicine::findOne($this->medicine_id);
      $op = Operation::record('take', $medicine, $requestedQty, $batchesLog);

      $transaction->commit();

      $remainingTotal = $totalAvailable - $requestedQty;

      return [
        'operation_id' => $op->id,
        'medicine_id' => (int)$medicine->id,
        'taken_quantity' => $requestedQty,
        'boxes_to_open' => $boxesToOpen,
        'remaining_total' => $remainingTotal,
        'low_stock_warning' => $remainingTotal < (int)$medicine->min_quantity,
        'created_at' => $op->created_at,
      ];
    } catch (\Throwable $e) {
      $transaction->rollBack();
      throw $e;
    }
  }
}
