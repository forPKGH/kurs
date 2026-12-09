<?php

namespace app\modules\api\v1\controllers;

use app\models\Batch;
use app\models\Box;
use app\modules\api\v1\controllers\ApiController;
use app\modules\api\v1\forms\BatchCreateForm;
use app\modules\api\v1\forms\BatchWriteOffForm;
use app\modules\api\v1\forms\BoxForm;
use app\modules\api\v1\resources\BatchResource;
use Yii;
use yii\web\NotFoundHttpException;

class BatchController extends ApiController
{
  public function beforeAction($action)
  {
    if (!parent::beforeAction($action)) {
      return false;
    }
    $this->checkRole(['pharmacist']);
    return true;
  }

  public function actionIndex()
  {
    $query = BatchResource::find()->with('medicine')->orderBy(['expiration_date' => SORT_ASC]);
    if (Yii::$app->request->get('status') === 'expired') {
      $query->andWhere(['<', 'expiration_date', date('Y-m-d')]);
    }
    return $this->success($query->all());
  }

  public function actionCreate()
  {
    $form = new BatchCreateForm();
    $form->load(Yii::$app->request->post(), '');

    $batch = $form->save();
    if ($batch) {
      return $this->success([
        'id' => $batch->id,
        'medicine_id' => (int)$batch->medicine_id,
        'box_id' => (int)$batch->box_id,
        'quantity' => (int)$batch->quantity,
        'expiration_date' => $batch->expiration_date,
        'created_at' => $batch->created_at
      ], 201);
    }

    return $this->validationError($form->errors);
  }

  public function actionWriteOff($id)
  {
    $batch = Batch::findOne($id);

    if (!$batch) {
      throw new NotFoundHttpException;
    }

    $form = new BatchWriteOffForm();
    $form->load(Yii::$app->request->post(), '');

    if ($op = $form->writeOff($batch)) {
      return $this->success(['operation_id' => $op->id, 'batch_id' => $batch->id, 'written_off_quantity' => (int)$op->quantity, 'created_at' => $op->created_at]);
    }

    return $this->validationError($form->errors);
  }
}
