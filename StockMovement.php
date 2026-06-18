<?php

declare(strict_types=1);

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $product_id
 * @property string $type
 * @property int $quantity
 * @property string|null $reference
 * @property string|null $notes
 * @property int $user_id
 * @property int $created_at
 *
 * @property Product $product
 * @property User $user
 */
class StockMovement extends ActiveRecord
{
    public const TYPE_IN = 'in';
    public const TYPE_OUT = 'out';
    public const TYPE_ADJUSTMENT = 'adjustment';

    public static function tableName(): string
    {
        return '{{%stock_movement}}';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            [['product_id', 'type', 'quantity', 'user_id'], 'required'],
            [['product_id', 'quantity', 'user_id'], 'integer'],
            [['notes'], 'string'],
            [['reference'], 'string', 'max' => 128],
            ['type', 'in', 'range' => [self::TYPE_IN, self::TYPE_OUT, self::TYPE_ADJUSTMENT]],
            [['product_id'], 'exist', 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
            [['user_id'], 'exist', 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'product_id' => 'Product',
            'type' => 'Movement Type',
            'quantity' => 'Quantity',
            'reference' => 'Reference',
            'notes' => 'Notes',
            'user_id' => 'Recorded By',
            'created_at' => 'Date',
        ];
    }

    public function getProduct(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    public function getUser(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public static function typeOptions(): array
    {
        return [
            self::TYPE_IN => 'Stock In',
            self::TYPE_OUT => 'Stock Out',
            self::TYPE_ADJUSTMENT => 'Adjustment',
        ];
    }
}
