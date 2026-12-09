<?php

namespace app\modules\api\v1\controllers;

use app\models\Category;
use app\modules\api\v1\controllers\ApiController;
use app\modules\api\v1\forms\CategoryForm;
use Yii;
use yii\web\NotFoundHttpException;

class CategoryController extends ApiController
{
  public function actionIndex()
  {
    $this->checkRole(['doctor', 'pharmacist']);
    return $this->success(Category::find()->orderBy(['name' => SORT_ASC])->all());
  }

  public function actionCreate()
  {
    $this->checkRole(['pharmacist']);

    $form = new CategoryForm();
    $form->load(Yii::$app->request->post(), '');

    $category = $form->save();
    if ($category) {
      return $this->success($category, 201);
    }

    return $this->validationError($form->errors);
  }

  public function actionUpdate($id)
  {
    $this->checkRole(['pharmacist']);

    $category = Category::findOne($id);

    if (!$category) {
      throw new NotFoundHttpException;
    }

    $form = new CategoryForm(['category' => $category]);
    $form->load(Yii::$app->request->post(), '');

    if ($form->save($category)) {
      return $this->success($category);
    }

    return $this->validationError($form->errors);
  }

  public function actionDelete($id)
  {
    $this->checkRole(['pharmacist']);

    $category = Category::findOne($id);
    if (!$category) {
      throw new NotFoundHttpException;
    }

    if ($category->getMedicines()->exists()) {
      return $this->validationError(['category' => ['Невозможно удалить категорию, содержащую препараты']]);
    }

    $category->delete();
    return $this->noContent();
  }
}
