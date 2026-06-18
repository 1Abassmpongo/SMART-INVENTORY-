<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Product;
use app\models\Sale;
use Yii;

class DashboardController extends BaseController
{
    public function actionIndex(): string
    {
        $todayStart = strtotime('today');

        $stats = [
            'products' => Product::find()->where(['status' => Product::STATUS_ACTIVE])->count(),
            'lowStock' => Product::find()
                ->where(['status' => Product::STATUS_ACTIVE])
                ->andWhere('quantity <= reorder_level')
                ->count(),
            'todaySales' => (float) Sale::find()
                ->where(['status' => Sale::STATUS_COMPLETED])
                ->andWhere(['>=', 'created_at', $todayStart])
                ->sum('total'),
            'todayOrders' => Sale::find()
                ->where(['status' => Sale::STATUS_COMPLETED])
                ->andWhere(['>=', 'created_at', $todayStart])
                ->count(),
        ];

        $lowStockProducts = Product::find()
            ->with('category')
            ->where(['status' => Product::STATUS_ACTIVE])
            ->andWhere('quantity <= reorder_level')
            ->orderBy(['quantity' => SORT_ASC])
            ->limit(10)
            ->all();

        $recentSales = Sale::find()
            ->with(['customer', 'user'])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(8)
            ->all();

        return $this->render('index', [
            'stats' => $stats,
            'lowStockProducts' => $lowStockProducts,
            'recentSales' => $recentSales,
        ]);
    }
}
