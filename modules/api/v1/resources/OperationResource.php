<?php

namespace app\modules\api\v1\resources;

use app\models\Operation;

class OperationResource extends Operation
{
  public function fields(): array
  {
    return [
      'id',
      'type',
      'user_id' => fn() => $this->user_id !== null ? (int)$this->user_id : null,
      'user_name',
      'medicine_name',
      'quantity' => fn() => (int)$this->quantity,
      'created_at',
    ];
  }
}
