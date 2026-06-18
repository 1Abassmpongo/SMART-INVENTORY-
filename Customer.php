<?php

declare(strict_types=1);

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $name
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $address
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Sale[] $sales
 */
class Customer extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%customer}}';
    }

    public function behaviors(): array
    {
        return [TimestampBehavior::class];
    }

    public function rules(): array
    {
        return [
            [['name'], 'required'],
            [['address'], 'string'],
            [['name'], 'string', 'max' => 128],
            [['phone'], 'string', 'max' => 32],
            [['email'], 'string', 'max' => 128],
            ['email', 'email'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'name' => 'Customer Name',
            'phone' => 'Phone',
            'email' => 'Email',
            'address' => 'Address',
        ];
    }

    public function getSales(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Sale::class, ['customer_id' => 'id']);
    }
}
