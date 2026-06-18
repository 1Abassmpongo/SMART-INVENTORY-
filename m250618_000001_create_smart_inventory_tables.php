<?php

use yii\db\Migration;

class m250618_000001_create_smart_inventory_tables extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string(64)->notNull()->unique(),
            'password_hash' => $this->string()->notNull(),
            'auth_key' => $this->string(32)->notNull(),
            'email' => $this->string(128)->notNull()->unique(),
            'full_name' => $this->string(128)->notNull(),
            'role' => $this->string(20)->notNull()->defaultValue('cashier'),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createTable('{{%category}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(128)->notNull()->unique(),
            'description' => $this->text(),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createTable('{{%supplier}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(128)->notNull(),
            'contact_person' => $this->string(128),
            'phone' => $this->string(32),
            'email' => $this->string(128),
            'address' => $this->text(),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createTable('{{%product}}', [
            'id' => $this->primaryKey(),
            'category_id' => $this->integer()->notNull(),
            'supplier_id' => $this->integer(),
            'sku' => $this->string(64)->notNull()->unique(),
            'barcode' => $this->string(64)->unique(),
            'name' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'cost_price' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'selling_price' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'quantity' => $this->integer()->notNull()->defaultValue(0),
            'reorder_level' => $this->integer()->notNull()->defaultValue(10),
            'unit' => $this->string(32)->notNull()->defaultValue('pcs'),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createTable('{{%stock_movement}}', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'type' => $this->string(20)->notNull(),
            'quantity' => $this->integer()->notNull(),
            'reference' => $this->string(128),
            'notes' => $this->text(),
            'user_id' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->createTable('{{%customer}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(128)->notNull(),
            'phone' => $this->string(32),
            'email' => $this->string(128),
            'address' => $this->text(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createTable('{{%sale}}', [
            'id' => $this->primaryKey(),
            'invoice_number' => $this->string(32)->notNull()->unique(),
            'customer_id' => $this->integer(),
            'user_id' => $this->integer()->notNull(),
            'subtotal' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'discount' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'tax' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'total' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'payment_method' => $this->string(32)->notNull()->defaultValue('cash'),
            'amount_paid' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'change_amount' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'status' => $this->string(20)->notNull()->defaultValue('completed'),
            'notes' => $this->text(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->createTable('{{%sale_item}}', [
            'id' => $this->primaryKey(),
            'sale_id' => $this->integer()->notNull(),
            'product_id' => $this->integer()->notNull(),
            'product_name' => $this->string(255)->notNull(),
            'quantity' => $this->integer()->notNull(),
            'unit_price' => $this->decimal(12, 2)->notNull(),
            'subtotal' => $this->decimal(12, 2)->notNull(),
        ]);

        $this->addForeignKey('fk_product_category', '{{%product}}', 'category_id', '{{%category}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk_product_supplier', '{{%product}}', 'supplier_id', '{{%supplier}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk_stock_product', '{{%stock_movement}}', 'product_id', '{{%product}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_stock_user', '{{%stock_movement}}', 'user_id', '{{%user}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk_sale_customer', '{{%sale}}', 'customer_id', '{{%customer}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk_sale_user', '{{%sale}}', 'user_id', '{{%user}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk_sale_item_sale', '{{%sale_item}}', 'sale_id', '{{%sale}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_sale_item_product', '{{%sale_item}}', 'product_id', '{{%product}}', 'id', 'RESTRICT', 'CASCADE');

        $time = time();
        $this->insert('{{%user}}', [
            'username' => 'admin',
            'password_hash' => Yii::$app->security->generatePasswordHash('admin123'),
            'auth_key' => Yii::$app->security->generateRandomString(),
            'email' => 'admin@smartinventory.local',
            'full_name' => 'System Administrator',
            'role' => 'admin',
            'status' => 10,
            'created_at' => $time,
            'updated_at' => $time,
        ]);

        $categories = ['Electronics', 'Groceries', 'Clothing', 'Stationery'];
        foreach ($categories as $name) {
            $this->insert('{{%category}}', [
                'name' => $name,
                'description' => $name . ' products',
                'status' => 10,
                'created_at' => $time,
                'updated_at' => $time,
            ]);
        }

        $this->insert('{{%supplier}}', [
            'name' => 'Default Supplier',
            'contact_person' => 'John Doe',
            'phone' => '555-0100',
            'email' => 'supplier@example.com',
            'address' => '123 Supply Street',
            'status' => 10,
            'created_at' => $time,
            'updated_at' => $time,
        ]);

        $sampleProducts = [
            ['SKU-001', '1234567890123', 'Wireless Mouse', 1, 15.00, 29.99, 50],
            ['SKU-002', '1234567890124', 'USB Keyboard', 1, 20.00, 39.99, 35],
            ['SKU-003', '1234567890125', 'Notebook A5', 4, 1.50, 3.99, 200],
            ['SKU-004', '1234567890126', 'Ballpoint Pen Pack', 4, 2.00, 4.99, 150],
            ['SKU-005', '1234567890127', 'Organic Rice 1kg', 2, 1.20, 2.49, 80],
        ];

        foreach ($sampleProducts as [$sku, $barcode, $name, $categoryId, $cost, $price, $qty]) {
            $this->insert('{{%product}}', [
                'category_id' => $categoryId,
                'supplier_id' => 1,
                'sku' => $sku,
                'barcode' => $barcode,
                'name' => $name,
                'description' => $name,
                'cost_price' => $cost,
                'selling_price' => $price,
                'quantity' => $qty,
                'reorder_level' => 10,
                'unit' => 'pcs',
                'status' => 10,
                'created_at' => $time,
                'updated_at' => $time,
            ]);
        }
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_sale_item_product', '{{%sale_item}}');
        $this->dropForeignKey('fk_sale_item_sale', '{{%sale_item}}');
        $this->dropForeignKey('fk_sale_user', '{{%sale}}');
        $this->dropForeignKey('fk_sale_customer', '{{%sale}}');
        $this->dropForeignKey('fk_stock_user', '{{%stock_movement}}');
        $this->dropForeignKey('fk_stock_product', '{{%stock_movement}}');
        $this->dropForeignKey('fk_product_supplier', '{{%product}}');
        $this->dropForeignKey('fk_product_category', '{{%product}}');

        $this->dropTable('{{%sale_item}}');
        $this->dropTable('{{%sale}}');
        $this->dropTable('{{%customer}}');
        $this->dropTable('{{%stock_movement}}');
        $this->dropTable('{{%product}}');
        $this->dropTable('{{%supplier}}');
        $this->dropTable('{{%category}}');
        $this->dropTable('{{%user}}');
    }
}
