<?php

use yii\db\Migration;

class m261207_115042_create_user_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'role' => $this->string(20)->notNull()->defaultValue('student'),
            'student_book' => $this->string(50)->unique(),
            'username' => $this->string(50)->unique()->notNull(),
            'password_hash' => $this->string()->notNull(),
            'full_name' => $this->string(150)->notNull(),

        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%user}}');
    }
}
