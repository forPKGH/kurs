<?php

namespace app\modules\api\v1\forms;

use app\models\Category;
use app\models\Medicine;
use Yii;
use yii\base\Model;
use yii\helpers\FileHelper;

class MedicineCreateForm extends Model
{
  public $category_id;
  public $name;
  public $description;
  public $min_quantity;
  public $photo;

  public function rules(): array
  {
    return [
      [['name', 'category_id', 'min_quantity', 'photo'], 'required'],
      ['category_id', 'integer', 'min' => 1],
      ['category_id', 'exist', 'targetClass' => Category::class, 'targetAttribute' => 'id'],
      ['name', 'string', 'min' => 1, 'max' => 150],
      ['min_quantity', 'integer', 'min' => 0],
      ['description', 'string'],
      ['photo', 'file', 'skipOnEmpty' => false, 'extensions' => ['jpg', 'jpeg', 'png'], 'maxSize' => 2 * 1024 * 1024],
    ];
  }

  public function save(?Medicine $medicine = null): ?Medicine
  {
    if (!$this->validate()) {
      return null;
    }

    $fileName = null;
    if ($this->photo) {
      $fileName = Yii::$app->security->generateRandomString(32) . '.' . $this->photo->extension;
      $uploadPath = Yii::getAlias('@webroot/assets/upload/') . $fileName;
      FileHelper::createDirectory(dirname($uploadPath));
      $this->photo->saveAs($uploadPath);
    }

    $medicine = new Medicine();
    $medicine->name = $this->name;
    $medicine->category_id = $this->category_id;
    $medicine->description = $this->description;
    $medicine->min_quantity = $this->min_quantity;
    $medicine->photo = $fileName;

    return $medicine->save(false) ? $medicine : null;
  }
}
