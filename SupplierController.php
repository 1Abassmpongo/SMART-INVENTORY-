<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Supplier;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class SupplierController extends BaseController
{
    public function actionIndex(): string
    {
        $suppliers = Supplier::find()->orderBy(['name' => SORT_ASC])->all();

        return $this->render('index', ['suppliers' => $suppliers]);
    }

    public function actionCreate(): Response|string
    {
        $model = new Supplier();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Supplier created successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('form', ['model' => $model]);
    }

    public function actionUpdate(int $id): Response|string
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Supplier updated successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('form', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Supplier deleted successfully.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Supplier
    {
        if (($model = Supplier::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Supplier not found.');
    }
}
