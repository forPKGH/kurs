<?php

namespace app\modules\api\v1\forms;

use app\models\User;
use Yii;
use yii\base\Model;
use yii\web\UnauthorizedHttpException;

class LoginForm extends Model
{
  public $user_id;
  public $password;

  public function rules(): array
  {
    return [
      [['user_id', 'password'], 'required'],
      [['user_id'], 'integer', 'min' => 1],
      ['password', 'string']
    ];
  }

  public function login(): ?User
  {
    if (!$this->validate()) {
      return null;
    }

    $user = User::findOne(['id' => $this->user_id, 'is_active' => 1]);

    if (!$user || !$user->validatePassword($this->password)) {
      throw new UnauthorizedHttpException();
    }

    $user->generateToken();
    $user->save(false);

    return $user;
  }
}
