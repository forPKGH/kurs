<?php

namespace app\models;

use yii\db\ActiveRecord;

class Box extends ActiveRecord
{
  public static function tableName()
  {
    return '{{%boxes}}';
  }

  public function fields()
  {
    return [
      'id',
      'number' => fn() => (int)$this->number,
      'name',
      'description'
    ];
  }

  public function getBatches()
  {
    return $this->hasMany(Batch::class, ['box_id' => 'id']);
  }
}
