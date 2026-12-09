<?php

namespace app\modules\api\v1\forms;

use app\models\User;
use Yii;
use yii\base\Model;
use yii\helpers\FileHelper;

class RegisterForm extends Model
{
  public $first_name;
  public $last_name;
  public $patronymic;
  public $password;
  public $avatar;

  public function rules()
  {
    return [
      [['first_name', 'last_name', 'patronymic', 'password'], 'required'],
      [['first_name', 'last_name', 'patronymic'], 'string', 'min' => 2, 'max' => 100],
      [['first_name', 'last_name', 'patronymic'], 'match', 'pattern' => '/^[а-яА-ЯёЁa-zA-Z\-]+$/u'],
      ['password', 'string', 'min' => 6],
      ['password',  'match', 'pattern' => '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'],
      ['avatar', 'file', 'skipOnEmpty' => true, 'extensions' => ['jpg', 'jpeg', 'png'], 'maxSize' => 2 * 1024 * 1024],
    ];
  }

  public function register(): ?User
  {
    if (!$this->validate()) {
      return null;
    }

    $fileName = null;
    if ($this->avatar) {
      $fileName = Yii::$app->security->generateRandomString(32) . '.' . $this->avatar->extension;
      $uploadPath = Yii::getAlias('@webroot/assets/upload/') . $fileName;
      FileHelper::createDirectory(dirname($uploadPath));
      $this->avatar->saveAs($uploadPath);
    }

    $user = new User();
    $user->first_name = $this->first_name;
    $user->last_name = $this->last_name;
    $user->patronymic = $this->patronymic;
    $user->setPassword($this->password);
    $user->avatar = $fileName;
    $user->role = 'doctor';
    $user->is_active = 0;

    return $user->save(false) ? $user : null;
  }
}
