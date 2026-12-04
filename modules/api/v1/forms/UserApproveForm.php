<?php

namespace app\modules\api\v1\forms;

use app\models\User;
use yii\base\Model;

class UserApproveForm extends Model
{
  public $role;

  public function rules()
  {
    return [
      ['role', 'in', 'range' => ['doctor', 'pharmacist', 'admin']],
    ];
  }

  public function approve(User $user): ?User
  {
    if (!$this->validate()) {
      return null;
    }

    if ($this->role !== null) {
      $user->role = $this->role;
    }

    $user->is_active = 1;

    $user->save(false);
    return $user;
  }
}
