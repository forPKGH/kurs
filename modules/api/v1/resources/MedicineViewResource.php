<?php

namespace app\modules\api\v1\resources;

use app\models\Batch;
use app\models\Medicine;

class MedicineViewResource extends Medicine
{
  public function fields(): array
  {
    return [
      'id',
      'category_id' => fn() => (int)$this->category_id,
      'name',
      'photo',
      'description',
      'total_quantity' => fn() => $this->getTotalQuantity(),
      'is_low_stock' => fn() => $this->getTotalQuantity() < $this->min_quantity,
      'min_quantity' => fn() => (int)$this->min_quantity,
      'batches' => fn() => array_map(fn(Batch $b) => [
        'id' => $b->id,
        'box_id' => (int)$b->box_id,
        'quantity' => (int)$b->quantity,
        'expiration_date' => $b->expiration_date,
      ], $this->getBatches()
        ->andWhere(['>=', 'expiration_date', date('Y-m-d')])
        ->andWhere(['>', 'quantity', 0])
        ->orderBy(['expiration_date' => SORT_ASC])
        ->all()),
    ];
  }
}
