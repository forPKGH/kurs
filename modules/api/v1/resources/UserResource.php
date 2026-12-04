<?php

namespace app\modules\api\v1\resources;

use app\models\User;

class UserResource extends User
{
  public function fields(): array
  {
    return [
      'id',
      'first_name',
      'last_name',
      'patronymic',
      'role',
      'avatar',
      'is_active' => fn() => (int)$this->is_active
    ];
  }
}
