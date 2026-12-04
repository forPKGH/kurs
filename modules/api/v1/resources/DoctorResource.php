<?php

namespace app\modules\api\v1\resources;

use app\models\User;

class DoctorResource extends User
{
  public function fields(): array
  {
    return [
      'id',
      'first_name',
      'last_name',
      'patronymic',
      'role',
      'avatar'
    ];
  }
}
