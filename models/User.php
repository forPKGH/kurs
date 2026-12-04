<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
  public static function tableName()
  {
    return '{{%users}}';
  }

  public static function findIdentity($id): static|null
  {
    return static::findOne(['id' => $id, 'is_active' => 1]);
  }

  public static function findIdentityByAccessToken($token, $type = null): static|null
  {
    return static::findOne(['token' => $token, 'is_active' => 1]);
  }
  public function getId(): int|string
  {
    return $this->id;
  }

  public function getAuthKey(): string|null
  {
    return null;
  }

  public function validateAuthKey($authKey): bool
  {
    return false;
  }

  public function validatePassword($password): bool
  {
    return Yii::$app->security->validatePassword($password, $this->password);
  }

  public function setPassword($password): void
  {
    $this->password = Yii::$app->security->generatePasswordHash($password);
  }

  public function generateToken()
  {
    return $this->token = Yii::$app->security->generateRandomString(64);
  }
}
