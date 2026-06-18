<?php

declare(strict_types=1);

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $category_id
 * @property int|null $supplier_id
 * @property string $sku
 * @property string|null $barcode
 * @property string $name
 * @property string|null $description
 * @property float $cost_price
 * @property float $selling_price
 * @property int $quantity
 * @property int $reorder_level
 * @property string $unit
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Category $category
 * @property Supplier|null $supplier
 */
class Product extends ActiveRecord
{
    public const STATUS_INACTIVE = 0;
    public const STATUS_ACTIVE = 10;

    public static function tableName(): string
    {
        return '{{%product}}';
    }

    public function behaviors(): array
    {
        return [TimestampBehavior::class];
    }

    public function rules(): array
    {
        return [
            [['category_id', 'sku', 'name', 'cost_price', 'selling_price'], 'required'],
            [['category_id', 'supplier_id', 'quantity', 'reorder_level'], 'integer'],
            [['description'], 'string'],
            [['cost_price', 'selling_price'], 'number', 'min' => 0],
            [['sku'], 'string', 'max' => 64],
            [['barcode'], 'string', 'max' => 64],
            [['name'], 'string', 'max' => 255],
            [['unit'], 'string', 'max' => 32],
            [['sku', 'barcode'], 'unique'],
            ['status', 'in', 'range' => [self::STATUS_INACTIVE, self::STATUS_ACTIVE]],
            [['category_id'], 'exist', 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
            [['supplier_id'], 'exist', 'targetClass' => Supplier::class, 'targetAttribute' => ['supplier_id' => 'id'], 'skipOnEmpty' => true],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'category_id' => 'Category',
            'supplier_id' => 'Supplier',
            'sku' => 'SKU',
            'barcode' => 'Barcode',
            'name' => 'Product Name',
            'description' => 'Description',
            'cost_price' => 'Cost Price',
            'selling_price' => 'Selling Price',
            'quantity' => 'Stock Quantity',
            'reorder_level' => 'Reorder Level',
            'unit' => 'Unit',
            'status' => 'Status',
        ];
    }

    public function getCategory(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    public function getSupplier(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Supplier::class, ['id' => 'supplier_id']);
    }

    public function isLowStock(): bool
    {
        return $this->quantity <= $this->reorder_level;
    }

    public function adjustStock(int $quantity, string $type, string $reference = '', string $notes = ''): bool
    {
        $movement = new StockMovement([
            'product_id' => $this->id,
            'type' => $type,
            'quantity' => abs($quantity),
            'reference' => $reference,
            'notes' => $notes,
            'user_id' => \Yii::$app->user->id,
        ]);

        if ($type === StockMovement::TYPE_IN) {
            $this->quantity += abs($quantity);
        } elseif ($type === StockMovement::TYPE_OUT) {
            if ($this->quantity < abs($quantity)) {
                $this->addError('quantity', 'Insufficient stock.');
                return false;
            }
            $this->quantity -= abs($quantity);
        } else {
            $this->quantity = abs($quantity);
        }

        if (!$this->save(false)) {
            return false;
        }

        return $movement->save(false);
    }
}
