<?php

declare(strict_types=1);

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $invoice_number
 * @property int|null $customer_id
 * @property int $user_id
 * @property float $subtotal
 * @property float $discount
 * @property float $tax
 * @property float $total
 * @property string $payment_method
 * @property float $amount_paid
 * @property float $change_amount
 * @property string $status
 * @property string|null $notes
 * @property int $created_at
 *
 * @property Customer|null $customer
 * @property User $user
 * @property SaleItem[] $items
 */
class Sale extends ActiveRecord
{
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_VOID = 'void';

    public static function tableName(): string
    {
        return '{{%sale}}';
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
            [['invoice_number', 'user_id'], 'required'],
            [['customer_id', 'user_id'], 'integer'],
            [['notes'], 'string'],
            [['subtotal', 'discount', 'tax', 'total', 'amount_paid', 'change_amount'], 'number', 'min' => 0],
            [['invoice_number'], 'string', 'max' => 32],
            [['invoice_number'], 'unique'],
            [['payment_method'], 'string', 'max' => 32],
            ['status', 'in', 'range' => [self::STATUS_COMPLETED, self::STATUS_VOID]],
            [['customer_id'], 'exist', 'targetClass' => Customer::class, 'targetAttribute' => ['customer_id' => 'id'], 'skipOnEmpty' => true],
            [['user_id'], 'exist', 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'invoice_number' => 'Invoice #',
            'customer_id' => 'Customer',
            'user_id' => 'Cashier',
            'subtotal' => 'Subtotal',
            'discount' => 'Discount',
            'tax' => 'Tax',
            'total' => 'Total',
            'payment_method' => 'Payment Method',
            'amount_paid' => 'Amount Paid',
            'change_amount' => 'Change',
            'status' => 'Status',
            'notes' => 'Notes',
            'created_at' => 'Date',
        ];
    }

    public function getCustomer(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Customer::class, ['id' => 'customer_id']);
    }

    public function getUser(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getItems(): \yii\db\ActiveQuery
    {
        return $this->hasMany(SaleItem::class, ['sale_id' => 'id']);
    }

    public static function generateInvoiceNumber(): string
    {
        return 'INV-' . date('Ymd') . '-' . str_pad((string) (static::find()->where(['>=', 'created_at', strtotime('today')])->count() + 1), 4, '0', STR_PAD_LEFT);
    }

    public static function paymentMethodOptions(): array
    {
        return [
            'cash' => 'Cash',
            'mobile' => 'Mobile Money',
        ];
    }
}
