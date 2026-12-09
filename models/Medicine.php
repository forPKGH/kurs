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
    // TODO: hasMany Batch (after adding Batch model)  
  }

  public function getTotalQuantity()
  {
    return 0; // TODO: sum quantity of non-expired batches
  }
}
