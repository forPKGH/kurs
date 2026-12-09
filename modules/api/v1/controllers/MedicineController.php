<?php

namespace app\modules\api\v1\controllers;

use app\models\Batch;
use app\models\Medicine;
use app\modules\api\v1\controllers\ApiController;
use app\modules\api\v1\forms\MedicineCreateForm;
use app\modules\api\v1\forms\MedicineUpdateForm;
use app\modules\api\v1\resources\MedicineListResource;
use app\modules\api\v1\resources\MedicineViewResource;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class MedicineController extends ApiController
{
  public function actionIndex()
  {
    $this->checkRole(['doctor', 'pharmacist']);
    $query = MedicineListResource::find()->orderBy(['name' => SORT_ASC]);
    $query->andFilterWhere(['category_id' => Yii::$app->request->get('category_id')]);
    $query->andFilterWhere(['like', 'name', Yii::$app->request->get('search')]);
    return $this->success($query->all());
  }

  public function actionView($id)
  {
    $this->checkRole(['doctor', 'pharmacist']);

    $medicine = MedicineViewResource::findOne($id);
    if (!$medicine) {
      throw new NotFoundHttpException();
    }
    return $this->success($medicine);
  }

  public function actionCreate()
  {
    $this->checkRole(['pharmacist']);

    $form = new MedicineCreateForm();
    $form->load(Yii::$app->request->post(), '');
    $form->photo = UploadedFile::getInstanceByName('photo');

    $medicine = $form->save();
    if ($medicine) {
      return $this->success([
        'id' => $medicine->id,
        'name' => $medicine->name,
        'photo' => $medicine->photo
      ], 201);
    }

    return $this->validationError($form->errors);
  }

  public function actionUpdate($id)
  {
    $this->checkRole(['pharmacist']);

    $medicine = Medicine::findOne($id);

    if (!$medicine) {
      throw new NotFoundHttpException;
    }

    $form = new MedicineUpdateForm();
    $form->load(Yii::$app->request->post(), '');
    $form->photo = UploadedFile::getInstanceByName('photo');

    if ($form->update($medicine)) {
      return $this->success(
        [
          'id' => $medicine->id,
          'name' => $medicine->name,
          'min_quantity' => (int)$medicine->min_quantity,
          'photo' => $medicine->photo
        ]
      );
    }

    return $this->validationError($form->errors);
  }

  public function actionDelete($id)
  {
    $this->checkRole(['pharmacist']);

    $medicine = Medicine::findOne($id);
    if (!$medicine) {
      throw new NotFoundHttpException;
    }

    $photo = $medicine->photo;
    $uploadDir = Yii::getAlias('@webroot/assets/upload/');

    $transaction = Yii::$app->db->beginTransaction();
    try {
      Batch::deleteAll(['medicine_id' => $medicine->id]);
      $medicine->delete();
      $transaction->commit();
    } catch (\Throwable $e) {
      $transaction->rollBack();
      throw $e;
    }

    if ($photo && is_file($uploadDir . $photo)) {
      unlink($uploadDir . $photo);
    }

    return $this->noContent();
  }
}
