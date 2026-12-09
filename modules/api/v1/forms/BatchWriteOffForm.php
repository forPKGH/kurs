<?php

namespace app\modules\api\v1\forms;

use app\models\Batch;
use app\models\Box;
use app\models\Medicine;
use app\models\Operation;
use Yii;
use yii\base\Model;

class BatchWriteOffForm extends Model
{
  public $reason;

  public function rules(): array
  {
    return [
      ['reason', 'string', 'max' => 255]
    ];
  }

  public function writeOff(Batch $batch): ?Operation
  {
    if (!$this->validate()) {
      return null;
    }

    if ((int)$batch->quantity <= 0) {
      $this->addError('batch', 'Партия уже списана или имеет нулевой остаток');
      return null;
    }

    try {
      $transaction = Yii::$app->db->beginTransaction();
      $writtenOffQty = (int)$batch->quantity;
      $batch->quantity = 0;
      $batch->save(false);

      $operation = Operation::record('write_off', $batch->medicine, $writtenOffQty, [['batch_id' => $batch->id, 'box_id' => (int)$batch->box_id, 'quantity' => $writtenOffQty]], $this->reason ?: 'Истечение срока годности');

      $transaction->commit();
    } catch (\Throwable $e) {
      $transaction->rollBack();
      throw $e;
    }
    return $operation;
  }
}
