<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%requests}}`.
 */
class m250918_012642_create_requests_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // неочень люблю енамы, но пусть будет
        $this->execute("CREATE TYPE request_status AS ENUM ('new', 'pending', 'pending_failed', 'approved', 'declined')");

        $this->createTable('requests', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'term' => $this->smallInteger()->unsigned()->notNull(),
            'amount' => $this->integer()->unsigned()->notNull(),
            'status' => "request_status NOT NULL DEFAULT 'new'",
            'pending_errors' => "jsonb NULL",
            'retry_cnt' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp(),
        ]);

        $this->execute("
            ALTER TABLE requests
            ADD CONSTRAINT chk_requests_status CHECK (status IN ('new', 'pending', 'pending_failed', 'approved', 'declined'))
        ");

        $this->addForeignKey(
            'fk_requests_users',
            'requests',
            'user_id',
            'users',
            'id',
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_requests_users', 'requests');
        $this->dropTable('requests');
        $this->execute("DROP TYPE request_status");
    }
}
