<?php

namespace app\modules\api\v1\forms;

use app\models\User;
use Yii;
use yii\base\Model;
use yii\helpers\FileHelper;

class UserUpdateForm extends Model
{
  public $first_name;
  public $last_name;
  public $patronymic;
  public $password;
  public $avatar;
  public $role;
  public $is_active;

  public function rules()
  {
    return [
      [['first_name', 'last_name', 'patronymic'], 'string', 'min' => 2, 'max' => 100],
      [['first_name', 'last_name', 'patronymic'], 'match', 'pattern' => '/^[а-яА-ЯёЁa-zA-Z\-]+$/u'],
      ['password', 'string', 'min' => 6],
      ['password',  'match', 'pattern' => '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'],
      ['role', 'in', 'range' => ['doctor', 'pharmacist', 'admin']],
      ['is_active', 'in', 'range' => [0, 1, '0', '1']],
      ['avatar', 'file', 'skipOnEmpty' => true, 'extensions' => ['jpg', 'jpeg', 'png'], 'maxSize' => 2 * 1024 * 1024],
    ];
  }

  public function update(User $user): ?User
  {
    if (!$this->validate()) {
      return null;
    }

    $attributes = array_filter(
      $this->getAttributes(['first_name', 'last_name', 'patronymic', 'role', 'is_active']),
      fn($value) => $value !== null && $value !== ''
    );

    $user->setAttributes($attributes, false);

    if ($this->password !== null && $this->password !== '') {
      $user->setPassword($this->password);
      $user->token = null;
    }

    if ($this->avatar) {
      $uploadDir = Yii::getAlias('@webroot/assets/upload/');
      if ($user->avatar && is_file($uploadDir . $user->avatar)) {
        unlink($uploadDir . $user->avatar);
      }

      $fileName = Yii::$app->security->generateRandomString(32) . '.' . $this->avatar->extension;
      FileHelper::createDirectory($uploadDir);
      $this->avatar->saveAs($uploadDir . $fileName);
      $user->avatar = $fileName;
    }

    return $user->save(false) ? $user : null;
  }
}
