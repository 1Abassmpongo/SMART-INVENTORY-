<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Sale;
use app\models\search\SaleSearch;
use Yii;
use yii\web\NotFoundHttpException;

class SaleController extends BaseController
{
    public function actionIndex(): string
    {
        $searchModel = new SaleSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView(int $id): string
    {
        $model = $this->findModel($id);

        return $this->render('view', ['model' => $model]);
    }

    protected function findModel(int $id): Sale
    {
        if (($model = Sale::find()->with(['items', 'customer', 'user'])->where(['id' => $id])->one()) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Sale not found.');
    }
}
