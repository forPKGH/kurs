<?php

namespace app\modules\api\v1\controllers;

use app\models\User;
use app\modules\api\v1\forms\UserApproveForm;
use app\modules\api\v1\forms\UserUpdateForm;
use app\modules\api\v1\resources\UserResource;
use Yii;
use yii\web\UploadedFile;

class UserController extends ApiController
{
  public function beforeAction($action)
  {
    if (!parent::beforeAction($action)) {
      return false;
    }
    $this->checkRole(['admin']);
    return true;
  }

  public function actionIndex()
  {
    $users = UserResource::find()->all();
    return $this->success($users);
  }

  public function actionApprove($id)
  {
    $user = User::findOne($id);
    if (!$user) {
      throw new \yii\web\NotFoundHttpException();
    }

    $form = new UserApproveForm();
    $form->load(Yii::$app->request->post(), '');

    if ($form->approve($user)) {
      return $this->success([
        'id' => $user->id,
        'role' => $user->role,
        'is_active' => (int)$user->is_active,
      ]);
    } else {
      return $this->validationError($form->errors);
    }
  }

  public function actionUpdate($id)
  {
    $user = UserResource::findOne($id);
    if (!$user) {
      throw new \yii\web\NotFoundHttpException();
    }

    $form = new UserUpdateForm();
    $form->load(Yii::$app->request->post(), '');
    $form->avatar = UploadedFile::getInstanceByName('avatar');

    if ($form->update($user)) {
      return $this->success($user);
    } else {
      return $this->validationError($form->errors);
    }
  }

  public function actionDelete($id)
  {
    $user = User::findOne($id);
    if (!$user) {
      throw new \yii\web\NotFoundHttpException();
    }

    if ($user->id === Yii::$app->user->id) {
      return $this->validationError(['user' => ['Нельзя удалить собственную учётную запись']]);
    }

    $uploadDir = Yii::getAlias('@webroot/assets/upload/');
    if ($user->avatar && is_file($uploadDir . $user->avatar)) {
      unlink($uploadDir . $user->avatar);
    }

    $user->delete();

    return $this->noContent();
  }
}
