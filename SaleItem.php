<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $sale_id
 * @property int $product_id
 * @property string $product_name
 * @property int $quantity
 * @property float $unit_price
 * @property float $subtotal
 *
 * @property Sale $sale
 * @property Product $product
 */
class SaleItem extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%sale_item}}';
    }

    public function rules(): array
    {
        return [
            [['sale_id', 'product_id', 'product_name', 'quantity', 'unit_price', 'subtotal'], 'required'],
            [['sale_id', 'product_id', 'quantity'], 'integer'],
            [['unit_price', 'subtotal'], 'number', 'min' => 0],
            [['product_name'], 'string', 'max' => 255],
            [['sale_id'], 'exist', 'targetClass' => Sale::class, 'targetAttribute' => ['sale_id' => 'id']],
            [['product_id'], 'exist', 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
        ];
    }

    public function getSale(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Sale::class, ['id' => 'sale_id']);
    }

    public function getProduct(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }
}
