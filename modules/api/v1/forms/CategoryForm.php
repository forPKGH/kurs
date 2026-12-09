<?php

namespace app\modules\api\v1\forms;

use app\models\Category;
use yii\base\Model;

class CategoryForm extends Model
{
  public $name;
  public ?Category $category = null;

  public function rules(): array
  {
    return [
      [['name'], 'required'],
      [
        'name',
        'unique',
        'targetClass' => Category::class,
        'filter' => fn($query) => $this->category ? $query->andWhere(['!=', 'id', $this->category->id]) : $query,
      ],
      ['name', 'string', 'min' => 2, 'max' => 100],
    ];
  }

  public function save(?Category $category = null): ?Category
  {
    if (!$this->validate()) {
      return null;
    }

    $category = $category ?? new Category();
    $attributes = array_filter(
      $this->getAttributes(['name']),
      fn($value) => $value !== null
    );
    $category->setAttributes($attributes, false);

    return $category->save(false) ? $category : null;
  }
}
