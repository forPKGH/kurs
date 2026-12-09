<?php

namespace app\modules\api\v1\controllers;

use app\models\Batch;
use app\models\Box;
use app\modules\api\v1\controllers\ApiController;
use app\modules\api\v1\forms\BoxForm;
use Yii;
use yii\web\NotFoundHttpException;

class BoxController extends ApiController
{
  public function actionIndex()
  {
    return $this->success(Box::find()->orderBy(['number' => SORT_ASC])->all());
  }

  public function actionCreate()
  {
    $this->checkRole(['admin']);

    $form = new BoxForm(['scenario' => BoxForm::SCENARIO_CREATE]);
    $form->load(Yii::$app->request->post(), '');

    $box = $form->save();
    if ($box) {
      return $this->success($box, 201);
    }

    return $this->validationError($form->errors);
  }

  public function actionUpdate($id)
  {
    $this->checkRole(['admin']);

    $box = Box::findOne($id);

    if (!$box) {
      throw new NotFoundHttpException;
    }

    $form = new BoxForm(['scenario' => BoxForm::SCENARIO_UPDATE, 'box' => $box]);
    $form->load(Yii::$app->request->post(), '');

    if ($form->save($box)) {
      return $this->success($box);
    }

    return $this->validationError($form->errors);
  }

  public function actionDelete($id)
  {
    $this->checkRole(['admin']);

    $box = Box::findOne($id);
    if (!$box) {
      throw new NotFoundHttpException;
    }

    if ($box->getBatches()->andWhere(['>', 'quantity', 0])->exists()) {
      return $this->validationError(['box' => ['Невозможно удалить ящик, в котором находятся партии медикаментов']]);
    }

    $transaction = Yii::$app->db->beginTransaction();
    try {
      Batch::deleteAll(['box_id' => $box->id, 'quantity' => 0]);
      $box->delete();
      $transaction->commit();
    } catch (\Throwable $e) {
      $transaction->rollBack();
      throw $e;
    }

    return $this->noContent();
  }
}
