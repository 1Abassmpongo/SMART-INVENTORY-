<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Customer;
use app\models\PosCheckoutForm;
use app\models\Product;
use Yii;
use yii\web\Response;

class PosController extends BaseController
{
    public function actionIndex(): string
    {
        $products = Product::find()
            ->with('category')
            ->where(['status' => Product::STATUS_ACTIVE])
            ->andWhere(['>', 'quantity', 0])
            ->orderBy(['name' => SORT_ASC])
            ->all();

        $customers = Customer::find()->orderBy(['name' => SORT_ASC])->all();

        return $this->render('index', [
            'products' => $products,
            'customers' => $customers,
        ]);
    }

    public function actionSearch(string $q = ''): Response
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $query = Product::find()
            ->where(['status' => Product::STATUS_ACTIVE])
            ->andWhere(['>', 'quantity', 0]);

        if ($q !== '') {
            $query->andWhere([
                'or',
                ['like', 'name', $q],
                ['like', 'sku', $q],
                ['like', 'barcode', $q],
            ]);
        }

        $products = $query->limit(20)->all();

        return $this->asJson(array_map(static fn (Product $p) => [
            'id' => $p->id,
            'name' => $p->name,
            'sku' => $p->sku,
            'barcode' => $p->barcode,
            'price' => (float) $p->selling_price,
            'quantity' => $p->quantity,
            'unit' => $p->unit,
        ], $products));
    }

    public function actionCheckout(): Response
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $form = new PosCheckoutForm();
        $form->load(Yii::$app->request->post(), '');

        $sale = $form->process();

        if ($sale) {
            return $this->asJson([
                'success' => true,
                'invoice_number' => $sale->invoice_number,
                'total' => (float) $sale->total,
                'change' => (float) $sale->change_amount,
                'redirect' => \yii\helpers\Url::to(['sale/view', 'id' => $sale->id]),
            ]);
        }

        return $this->asJson([
            'success' => false,
            'errors' => $form->getErrors(),
        ]);
    }
}
