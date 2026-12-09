<?php

namespace app\modules\api\v1\resources;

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
      'batches' => fn() => [], //TO DO add batches after model
    ];
  }
}
