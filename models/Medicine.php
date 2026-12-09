<?php

namespace app\models;

use yii\db\ActiveRecord;

class Medicine extends ActiveRecord
{
  public static function tableName()
  {
    return '{{%medicines}}';
  }

  public function getCategory()
  {
    return $this->hasOne(Category::class, ['id' => 'category_id']);
  }

  public function getBatches()
  {
    return $this->hasMany(Batch::class, ['medicine_id' => 'id']);
  }

  public function getTotalQuantity()
  {
    return (int) $this->getBatches()
      ->andWhere(['>=', 'expiration_date', date('Y-m-d')])
      ->andWhere(['>', 'quantity', 0])
      ->sum('quantity');
  }
}
