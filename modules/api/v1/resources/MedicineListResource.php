<?php

namespace app\modules\api\v1\resources;

use app\models\Medicine;

class MedicineListResource extends Medicine
{
  public function fields(): array
  {
    return [
      'id',
      'category_id' => fn() => (int)$this->category_id,
      'name',
      'total_quantity' => fn() => $this->getTotalQuantity(),
      'min_quantity' => fn() => (int)$this->min_quantity,
      'is_low_stock' => fn() => $this->getTotalQuantity() < $this->min_quantity,
      'photo',
    ];
  }
}
