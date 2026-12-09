<?php

namespace app\modules\api\v1\forms;

use app\models\Category;
use app\models\Medicine;
use Yii;
use yii\base\Model;
use yii\helpers\FileHelper;

class MedicineUpdateForm extends Model
{
  public $category_id;
  public $name;
  public $description;
  public $min_quantity;
  public $photo;

  public function rules(): array
  {
    return [
      ['category_id', 'integer', 'min' => 1],
      ['category_id', 'exist', 'targetClass' => Category::class, 'targetAttribute' => 'id'],
      ['name', 'string', 'min' => 1, 'max' => 150],
      ['min_quantity', 'integer', 'min' => 0],
      ['description', 'string'],
      ['photo', 'file', 'skipOnEmpty' => true, 'extensions' => ['jpg', 'jpeg', 'png'], 'maxSize' => 2 * 1024 * 1024],
    ];
  }

  public function update(?Medicine $medicine = null): ?Medicine
  {
    if (!$this->validate()) {
      return null;
    }

    $attributes = array_filter(
      $this->getAttributes(['name', 'category_id', 'min_quantity', 'description']),
      fn($value, $key) => $value !== null && ($value !== '' || $key === 'description'),
      ARRAY_FILTER_USE_BOTH
    );

    $medicine->setAttributes($attributes, false);

    if ($this->photo) {
      $uploadDir = Yii::getAlias('@webroot/assets/upload/');
      if ($medicine->photo && is_file($uploadDir . $medicine->photo)) {
        unlink($uploadDir . $medicine->photo);
      }

      $fileName = Yii::$app->security->generateRandomString(32) . '.' . $this->photo->extension;
      FileHelper::createDirectory($uploadDir);
      $this->photo->saveAs($uploadDir . $fileName);
      $medicine->photo = $fileName;
    }

    return $medicine->save(false) ? $medicine : null;
  }
}
