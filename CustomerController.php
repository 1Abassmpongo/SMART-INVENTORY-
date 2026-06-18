<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Customer;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class CustomerController extends BaseController
{
    public function actionIndex(): string
    {
        $customers = Customer::find()->orderBy(['name' => SORT_ASC])->all();

        return $this->render('index', ['customers' => $customers]);
    }

    public function actionCreate(): Response|string
    {
        $model = new Customer();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Customer created successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('form', ['model' => $model]);
    }

    public function actionUpdate(int $id): Response|string
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Customer updated successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('form', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Customer deleted successfully.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Customer
    {
        if (($model = Customer::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Customer not found.');
    }
}
