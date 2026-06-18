<?php

declare(strict_types=1);

namespace app\models;

use yii\base\Model;

class PosCheckoutForm extends Model
{
    public string $payment_method = 'cash';
    public float $discount = 0;
    public float $tax = 0;
    public float $amount_paid = 0;
    public string $notes = '';
    public int|null $customer_id = null;

    /** @var array<int, array{product_id: int, quantity: int}> */
    public array $cart = [];

    public function rules(): array
    {
        return [
            [['payment_method', 'cart'], 'required'],
            [['discount', 'tax', 'amount_paid'], 'number', 'min' => 0],
            [['notes'], 'string'],
            [['customer_id'], 'integer'],
            ['payment_method', 'in', 'range' => array_keys(Sale::paymentMethodOptions())],
            ['cart', 'validateCart'],
        ];
    }

    public function validateCart(string $attribute): void
    {
        if (empty($this->cart)) {
            $this->addError($attribute, 'Cart is empty.');
        }
    }

    public function getSubtotal(): float
    {
        $total = 0.0;

        foreach ($this->cart as $item) {
            $product = Product::findOne($item['product_id']);
            if ($product) {
                $total += (float) $product->selling_price * (int) $item['quantity'];
            }
        }

        return round($total, 2);
    }

    public function getTotal(): float
    {
        return round(max(0, $this->getSubtotal() - $this->discount + $this->tax), 2);
    }

    public function process(): Sale|null
    {
        if (!$this->validate()) {
            return null;
        }

        $total = $this->getTotal();

        if ($this->amount_paid < $total) {
            $this->addError('amount_paid', 'Amount paid is less than total.');
            return null;
        }

        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $sale = new Sale([
                'invoice_number' => Sale::generateInvoiceNumber(),
                'customer_id' => $this->customer_id ?: null,
                'user_id' => \Yii::$app->user->id,
                'subtotal' => $this->getSubtotal(),
                'discount' => $this->discount,
                'tax' => $this->tax,
                'total' => $total,
                'payment_method' => $this->payment_method,
                'amount_paid' => $this->amount_paid,
                'change_amount' => round($this->amount_paid - $total, 2),
                'status' => Sale::STATUS_COMPLETED,
                'notes' => $this->notes,
            ]);

            if (!$sale->save()) {
                $this->addErrors($sale->getErrors());
                $transaction->rollBack();
                return null;
            }

            foreach ($this->cart as $item) {
                $product = Product::findOne($item['product_id']);
                if (!$product) {
                    $this->addError('cart', 'Product not found.');
                    $transaction->rollBack();
                    return null;
                }

                $qty = (int) $item['quantity'];
                if ($product->quantity < $qty) {
                    $this->addError('cart', "Insufficient stock for {$product->name}.");
                    $transaction->rollBack();
                    return null;
                }

                $lineSubtotal = round((float) $product->selling_price * $qty, 2);
                $saleItem = new SaleItem([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $qty,
                    'unit_price' => $product->selling_price,
                    'subtotal' => $lineSubtotal,
                ]);

                if (!$saleItem->save()) {
                    $this->addErrors($saleItem->getErrors());
                    $transaction->rollBack();
                    return null;
                }

                if (!$product->adjustStock($qty, StockMovement::TYPE_OUT, $sale->invoice_number, 'POS sale')) {
                    $this->addError('cart', "Failed to update stock for {$product->name}.");
                    $transaction->rollBack();
                    return null;
                }
            }

            $transaction->commit();
            return $sale;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            $this->addError('cart', $e->getMessage());
            return null;
        }
    }
}
