<?php

namespace app\models;

use yii\db\ActiveRecord;

class Category extends ActiveRecord
{
  public static function tableName()
  {
    return '{{%categories}}';
  }

  public function fields()
  {
    return [
      'id',
      'name',
    ];
  }

  public function getMedicines()
  {
    return $this->hasMany(Medicine::class, ['category_id' => 'id']);
  }
}
