<?php

declare(strict_types=1);

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Product[] $products
 */
class Category extends ActiveRecord
{
    public const STATUS_INACTIVE = 0;
    public const STATUS_ACTIVE = 10;

    public static function tableName(): string
    {
        return '{{%category}}';
    }

    public function behaviors(): array
    {
        return [TimestampBehavior::class];
    }

    public function rules(): array
    {
        return [
            [['name'], 'required'],
            [['description'], 'string'],
            ['name', 'string', 'max' => 128],
            ['name', 'unique'],
            ['status', 'in', 'range' => [self::STATUS_INACTIVE, self::STATUS_ACTIVE]],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'name' => 'Category Name',
            'description' => 'Description',
            'status' => 'Status',
        ];
    }

    public function getProducts(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Product::class, ['category_id' => 'id']);
    }

    public static function activeList(): array
    {
        return static::find()
            ->select(['name', 'id'])
            ->where(['status' => self::STATUS_ACTIVE])
            ->orderBy(['name' => SORT_ASC])
            ->indexBy('id')
            ->column();
    }
}
