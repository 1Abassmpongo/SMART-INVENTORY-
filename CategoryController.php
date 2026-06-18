<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Category;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class CategoryController extends BaseController
{
    public function actionIndex(): string
    {
        $categories = Category::find()->orderBy(['name' => SORT_ASC])->all();

        return $this->render('index', ['categories' => $categories]);
    }

    public function actionCreate(): Response|string
    {
        $model = new Category();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Category created successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('form', ['model' => $model]);
    }

    public function actionUpdate(int $id): Response|string
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Category updated successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('form', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);

        if ($model->getProducts()->exists()) {
            Yii::$app->session->setFlash('error', 'Cannot delete category with linked products.');
            return $this->redirect(['index']);
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Category deleted successfully.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Category
    {
        if (($model = Category::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Category not found.');
    }
}
