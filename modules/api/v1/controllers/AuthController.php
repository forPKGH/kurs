<?php

namespace app\modules\api\v1\controllers;

use app\modules\api\v1\controllers\ApiController;
use app\modules\api\v1\forms\RegisterForm;
use app\modules\api\v1\forms\LoginForm;
use app\modules\api\v1\resources\DoctorResource;
use app\modules\api\v1\resources\UserResource;
use Yii;
use yii\web\UploadedFile;

class AuthController extends ApiController
{
  public function behaviors()
  {
    $behaviors = parent::behaviors();
    $behaviors['authenticator']['except'] = ['options', 'register', 'login', 'doctors'];
    return $behaviors;
  }

  public function actionRegister()
  {
    $form = new RegisterForm();
    $form->load(Yii::$app->request->post(), '');
    $form->avatar = UploadedFile::getInstanceByName('avatar');

    if ($form->register()) {
      return $this->noContent();
    }

    return $this->validationError($form->errors);
  }

  public function actionLogin()
  {
    $form = new LoginForm();
    $form->load(Yii::$app->request->post(), '');

    if ($user = $form->login()) {
      return $this->success(['token' => $user->plainToken]);
    }

    return $this->validationError($form->errors);
  }

  public function actionLogout()
  {
    $user = Yii::$app->user->identity;
    $user->token = null;
    $user->save(false);

    return $this->noContent();
  }

  public function actionDoctors()
  {
    $doctors = DoctorResource::find()->where(['is_active' => 1])->all();

    return $this->success($doctors);
  }

  public function actionMe()
  {
    $user = UserResource::findOne(Yii::$app->user->id);

    return $this->success($user);
  }
}
