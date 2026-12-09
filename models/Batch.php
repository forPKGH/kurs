<?php

namespace app\models;

use yii\db\ActiveRecord;

class Batch extends ActiveRecord
{
  public static function tableName()
  {
    return '{{%batches}}';
  }

  public function getMedicine()
  {
    return $this->hasOne(Medicine::class, ['id' => 'medicine_id']);
  }

  public function getBox()
  {
    return $this->hasOne(Box::class, ['id' => 'box_id']);
  }

  public function getIsExpired(): bool
  {
    return $this->expiration_date < date('Y-m-d');
  }
}
