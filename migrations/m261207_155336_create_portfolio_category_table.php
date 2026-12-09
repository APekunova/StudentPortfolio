<?php

use yii\db\Migration;

class m261207_155336_create_portfolio_category_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%portfolio_category}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(50)->unique()->notNull(),
            'description' => $this->text(),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%portfolio_category}}');
    }
}
