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
      'number' => (int)$this->number,
      'name',
      'description'
    ];
  }

  public function getBatches()
  {
    // TODO: check non-empty batches (after adding Batch model)
  }
}
