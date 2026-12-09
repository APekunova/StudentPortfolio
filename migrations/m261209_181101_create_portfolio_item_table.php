<?php

use yii\db\Migration;

class m261209_181101_create_portfolio_item_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%portfolio_item}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'category_id' => $this->integer()->notNull(),
            'title' => $this->string(150)->notNull(),
            'description' => $this->text(),
            'file_name' => $this->string(150)->notNull(),
            'file_type' => $this->string(50)->notNull(),
            'storage_key' => $this->string(500)->notNull()->unique(),
        ]);

        $this->createIndex(
            'idx-portfolio_item-user_id',
            '{{%portfolio_item}}',
            'user_id'
        );

        $this->createIndex(
            'idx-portfolio_item-category_id',
            '{{%portfolio_item}}',
            'category_id'
        );

        $this->addForeignKey(
            'fk-portfolio_item-user_id',
            '{{%portfolio_item}}',
            'user_id',
            '{{%user}}',
            'id'
        );

        $this->addForeignKey(
            'fk-portfolio_item-category_id',
            '{{%portfolio_item}}',
            'category_id',
            '{{%portfolio_category}}',
            'id'
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%portfolio_item}}');
    }
}
