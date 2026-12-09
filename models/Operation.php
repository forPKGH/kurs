<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Operation extends ActiveRecord
{
  public static function tableName()
  {
    return '{{%operations}}';
  }

  public function getMedicine()
  {
    return $this->hasOne(Medicine::class, ['id' => 'medicine_id']);
  }

  public function getUser()
  {
    return $this->hasOne(User::class, ['id' => 'user_id']);
  }

  public static function record(
    string $type,
    Medicine $medicine,
    int $quantity,
    array $batches = [],
    ?string $reason = null
  ): self {
    $user = Yii::$app->user->identity;

    $op = new self();
    $op->type = $type;
    $op->user_id = $user->id;
    $op->user_name = $user->first_name . ' ' . $user->last_name;
    $op->medicine_id = $medicine->id;
    $op->medicine_name = $medicine->name;
    $op->quantity = $quantity;
    $op->batches = json_encode($batches, JSON_UNESCAPED_UNICODE);
    $op->reason = $reason;
    $op->created_at = date('Y-m-d H:i:s');
    $op->save(false);

    return $op;
  }
}
