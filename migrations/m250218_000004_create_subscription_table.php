<?php

use yii\db\Migration;

class m250218_000004_create_subscription_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('subscription', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'phone' => $this->string(20)->notNull(),
            'created_at' => $this->integer(),
        ]);

        $this->addForeignKey(
            'fk-subscription-author_id',
            'subscription',
            'author_id',
            'author',
            'id',
            'CASCADE'
        );

        $this->createIndex(
            'idx-subscription-author-phone',
            'subscription',
            ['author_id', 'phone'],
            true
        );
    }

    public function safeDown()
    {
        $this->dropTable('subscription');
    }
}