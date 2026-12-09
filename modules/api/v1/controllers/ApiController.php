<?php

namespace app\modules\api\v1\controllers;

use Override;
use Yii;
use yii\rest\Controller;
use yii\web\ForbiddenHttpException;

class ApiController extends Controller
{
  public $enableCsrfValidation = false;

  #[Override]
  public function behaviors()
  {
    $behaviors = parent::behaviors();
    unset($behaviors['authenticator']);

    $behaviors['corsFilter'] = [
      'class' => \yii\filters\Cors::class,
      'cors' => [
        'Origin' => ['*'],
        'Access-Control-Request-Method' => ['*'],
        'Access-Control-Request-Headers' => ['*'],
        'Access-Control-Allow-Headers' => ['*'],
        'Access-Control-Allow-Credentials' => false,
      ]
    ];

    $behaviors['contentNegotiator'] = [
      'class' => \yii\filters\ContentNegotiator::class,
      'formats' => [
        'application/json' => \yii\web\Response::FORMAT_JSON
      ]
    ];

    $behaviors['authenticator'] = [
      'class' => \yii\filters\auth\HttpBearerAuth::class,
      'except' => ['options'],
    ];

    return $behaviors;
  }

  public function actionOptions()
  {
    return $this->noContent();
  }

  protected function success($data, int $code = 200)
  {
    Yii::$app->response->statusCode = $code;
    return ['data' => $data];
  }

  protected function noContent()
  {
    Yii::$app->response->statusCode = 204;
    return null;
  }

  protected function validationError(array $errors)
  {
    Yii::$app->response->statusCode = 422;
    return [
      'errors' => $errors
    ];
  }

  protected function checkRole(array $roles)
  {
    if (!in_array(Yii::$app->user->identity->role, $roles)) {
      throw new ForbiddenHttpException();
    }
  }
}
