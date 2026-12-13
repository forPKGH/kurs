<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
  /**
   * Открытый токен текущего запроса. В базе хранится только его SHA-256-хеш,
   * поэтому исходное значение доступно лишь до сохранения и не попадает в БД.
   */
  public ?string $plainToken = null;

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
    if (!is_string($token) || $token === '') {
      return null;
    }

    return static::findOne(['token' => self::hashToken($token), 'is_active' => 1]);
  }

  public static function hashToken(string $token): string
  {
    return hash('sha256', $token);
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

  /**
   * Генерирует новый токен: клиенту возвращается открытое значение,
   * в БД сохраняется только его хеш.
   */
  public function generateToken(): string
  {
    $this->plainToken = Yii::$app->security->generateRandomString(64);
    $this->token = self::hashToken($this->plainToken);

    return $this->plainToken;
  }
}
