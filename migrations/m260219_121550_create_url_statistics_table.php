<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%url_statistics}}`.
 */
class m260219_121550_create_url_statistics_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%url_statistics}}', [
            'id' => $this->primaryKey(),
            'url_id' => $this->integer(),
            'count' => $this->integer()->defaultValue(0),
            'ip_address' => $this->string()->notNull(),
            'created_at' => $this->dateTime()->notNull(),
        ]);
        $this->addForeignKey('fk_url_id', '{{%url_statistics}}', 'url_id', '{{%urls}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_url_id', '{{%url_statistics}}');
        $this->dropTable('{{%url_statistics}}');
    }
}
