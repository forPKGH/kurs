<?php

namespace app\modules\api\v1\controllers;

use app\modules\api\v1\forms\OperationTakeForm;
use app\modules\api\v1\resources\OperationResource;
use Yii;

class OperationController extends ApiController
{
  public function actionIndex()
  {
    $this->checkRole(['doctor', 'pharmacist']);

    $query = OperationResource::find()->orderBy(['id' => SORT_DESC]);

    if (Yii::$app->user->identity->role === 'doctor') {
      $query->where(['user_id' => Yii::$app->user->id]);
    }

    return $this->success($query->all());
  }

  public function actionTake()
  {
    $this->checkRole(['doctor']);

    $form = new OperationTakeForm();
    $form->load(Yii::$app->request->post(), '');

    if ($result = $form->take()) {
      return $this->success($result);
    }

    return $this->validationError($form->errors);
  }
}
