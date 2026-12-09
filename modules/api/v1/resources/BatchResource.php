<?php

namespace app\modules\api\v1\resources;

use app\models\Batch;

class BatchResource extends Batch
{
  public function fields(): array
  {
    return [
      'id',
      'medicine_id' => fn() => (int)$this->medicine_id,
      'medicine_name' => fn() => $this->medicine?->name,
      'box_id' => fn() => (int)$this->box_id,
      'quantity' => fn() => (int)$this->quantity,
      'expiration_date',
      'is_expired' => fn() => $this->getIsExpired(),
    ];
  }
}
