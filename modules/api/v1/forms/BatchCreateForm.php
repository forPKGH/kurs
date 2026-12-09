<?php

namespace app\modules\api\v1\forms;

use app\models\Batch;
use app\models\Box;
use app\models\Medicine;
use app\models\Operation;
use Yii;
use yii\base\Model;

class BatchCreateForm extends Model
{
  public $medicine_id;
  public $box_id;
  public $quantity;
  public $expiration_date;

  public function rules(): array
  {
    return [
      [['medicine_id', 'box_id', 'quantity', 'expiration_date'], 'required'],
      [['medicine_id', 'box_id', 'quantity'], 'integer', 'min' => 1],
      ['medicine_id', 'exist', 'targetClass' => Medicine::class, 'targetAttribute' => 'id'],
      ['box_id', 'exist', 'targetClass' => Box::class, 'targetAttribute' => 'id'],
      ['expiration_date', 'date', 'format' => 'php:Y-m-d'],
      ['expiration_date', 'compare', 'compareValue' => date('Y-m-d'), 'operator' => '>', 'message' => 'Срок годности должен быть больше текущей даты'],
    ];
  }

  public function save(): ?Batch
  {
    if (!$this->validate()) {
      return null;
    }

    try {
      $transaction = Yii::$app->db->beginTransaction();

      $batch = new Batch();
      $batch->medicine_id = $this->medicine_id;
      $batch->box_id = $this->box_id;
      $batch->quantity = $this->quantity;
      $batch->expiration_date = $this->expiration_date;
      $batch->created_at = date('Y-m-d H:i:s');

      $batch->save(false) ? $batch : null;

      Operation::record(
        'income',
        $batch->medicine,
        (int)$batch->quantity,
        [[
          'batch_id' => $batch->id,
          'box_id' => (int)$batch->box_id,
          'quantity' => (int)$batch->quantity
        ]]
      );

      $transaction->commit();
    } catch (\Throwable $e) {
      $transaction->rollBack();
      throw $e;
    }

    return $batch;
  }
}
