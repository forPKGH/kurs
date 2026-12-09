<?php

namespace app\modules\api\v1\forms;

use app\models\Box;
use yii\base\Model;

class BoxForm extends Model
{
  public const SCENARIO_CREATE = 'create';
  public const SCENARIO_UPDATE = 'update';

  public function scenarios(): array
  {
    $scenarios = parent::scenarios();
    $scenarios[self::SCENARIO_UPDATE] = ['number', 'name', 'description'];
    return $scenarios;
  }

  public $number;
  public $name;
  public $description;
  public ?Box $box = null;

  public function rules(): array
  {
    return [
      [['number', 'name'], 'required', 'on' => self::SCENARIO_CREATE],
      ['number', 'integer', 'min' => 1],
      [
        'number',
        'unique',
        'targetClass' => Box::class,
        'filter' => fn($query) => $this->box ? $query->andWhere(['!=', 'id', $this->box->id]) : $query,
      ],
      ['name', 'string', 'min' => 2, 'max' => 100],
      ['description', 'string'],
    ];
  }

  public function save(?Box $box = null): ?Box
  {
    if (!$this->validate()) {
      return null;
    }

    $box = $box ?? new Box();
    $attributes = array_filter(
      $this->getAttributes(['number', 'name', 'description']),
      fn($value, $key) => $value !== null && ($value !== '' || $key === 'description'),
      ARRAY_FILTER_USE_BOTH
    );
    $box->setAttributes($attributes, false);

    return $box->save(false) ? $box : null;
  }
}
