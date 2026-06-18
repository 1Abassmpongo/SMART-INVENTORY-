<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Product;
use app\models\search\ProductSearch;
use app\models\StockMovement;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ProductController extends BaseController
{
    public function actionIndex(): string
    {
        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate(): Response|string
    {
        $model = new Product();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Product created successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('form', ['model' => $model]);
    }

    public function actionUpdate(int $id): Response|string
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Product updated successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('form', ['model' => $model]);
    }

    public function actionView(int $id): string
    {
        $model = $this->findModel($id);
        $movements = StockMovement::find()
            ->where(['product_id' => $id])
            ->with('user')
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(20)
            ->all();

        return $this->render('view', [
            'model' => $model,
            'movements' => $movements,
        ]);
    }

    public function actionAdjustStock(int $id): Response|string
    {
        $product = $this->findModel($id);
        $movement = new StockMovement([
            'product_id' => $product->id,
            'user_id' => Yii::$app->user->id,
        ]);

        if ($movement->load(Yii::$app->request->post())) {
            if ($product->adjustStock(
                (int) $movement->quantity,
                $movement->type,
                $movement->reference ?? '',
                $movement->notes ?? '',
            )) {
                Yii::$app->session->setFlash('success', 'Stock updated successfully.');
                return $this->redirect(['view', 'id' => $product->id]);
            }

            Yii::$app->session->setFlash('error', 'Failed to update stock.');
        }

        return $this->render('adjust-stock', [
            'product' => $product,
            'movement' => $movement,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);
        $model->status = Product::STATUS_INACTIVE;
        $model->save(false);

        Yii::$app->session->setFlash('success', 'Product deactivated successfully.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Product
    {
        if (($model = Product::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Product not found.');
    }
}
