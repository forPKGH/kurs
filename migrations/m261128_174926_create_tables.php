<?php

use yii\db\Migration;

class m261128_174926_create_tables extends Migration
{
  /**
   * {@inheritdoc}
   */
  public function safeUp()
  {
    $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

    $this->createTable('{{%users}}', [
      'id' => $this->primaryKey(),
      'first_name' => $this->string(100)->notNull(),
      'last_name' => $this->string(100)->notNull(),
      'patronymic' => $this->string(100)->notNull(),
      'password' => $this->string(256)->notNull(),
      'avatar' => $this->string(256),
      'role' => $this->string(256)->notNull()->defaultValue('doctor'),
      'is_active' => $this->tinyInteger(1)->notNull()->defaultValue(0),
      'token' => $this->string(256)->unique(),
    ], $tableOptions);

    $this->createTable('{{%operations}}', [
      'id' => $this->primaryKey(),
      'medicine_id' => $this->integer(),
      'medicine_name' => $this->string()->notNull(),
      'user_id' => $this->integer(),
      'user_name' => $this->string()->notNull(),
      'batches' => $this->text(),
      'quantity' => $this->integer()->notNull(),
      'type' => $this->string(128)->notNull(),
      'reason' => $this->text(),
      'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
    ], $tableOptions);

    $this->addForeignKey(
      'fk-operations-user_id',
      '{{%operations}}',
      'user_id',
      '{{%users}}',
      'id',
      'SET NULL',
      'CASCADE'
    );

    $this->createTable('{{%categories}}', [
      'id' => $this->primaryKey(),
      'name' => $this->string(100)->notNull()->unique(),
    ], $tableOptions);

    $this->createTable('{{%medicines}}', [
      'id' => $this->primaryKey(),
      'name' => $this->string(150)->notNull(),
      'description' => $this->text(),
      'min_quantity' => $this->integer()->notNull(),
      'photo' => $this->string(128)->notNull(),
      'category_id' => $this->integer()->notNull(),
    ], $tableOptions);

    $this->addForeignKey(
      'fk-medicines-category_id',
      '{{%medicines}}',
      'category_id',
      '{{%categories}}',
      'id',
      'RESTRICT',
      'CASCADE'
    );

    $this->addForeignKey(
      'fk-operations-medicine_id',
      '{{%operations}}',
      'medicine_id',
      '{{%medicines}}',
      'id',
      'SET NULL',
      'CASCADE'
    );

    $this->createTable('{{%boxes}}', [
      'id' => $this->primaryKey(),
      'number' => $this->integer()->notNull()->unique(),
      'name' => $this->string(100)->notNull(),
      'description' => $this->text(),
    ], $tableOptions);

    $this->createTable('{{%batches}}', [
      'id' => $this->primaryKey(),
      'medicine_id' => $this->integer()->notNull(),
      'box_id' => $this->integer()->notNull(),
      'quantity' => $this->integer()->notNull(),
      'expiration_date' => $this->date()->notNull(),
      'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
    ], $tableOptions);

    $this->addForeignKey(
      'fk-batches-box_id',
      '{{%batches}}',
      'box_id',
      '{{%boxes}}',
      'id',
      'RESTRICT',
      'CASCADE'
    );

    $this->addForeignKey(
      'fk-batches-medicine_id',
      '{{%batches}}',
      'medicine_id',
      '{{%medicines}}',
      'id',
      'RESTRICT',
      'CASCADE'
    );

    $this->createIndex(
      'idx-batches-medicine_id-expiration_date',
      '{{%batches}}',
      [
        'medicine_id',
        'expiration_date',
      ]
    );

    $this->createIndex(
      'idx-users-is_active',
      '{{%users}}',
      'is_active'
    );

    $this->createIndex(
      'idx-medicines-name',
      '{{%medicines}}',
      'name'
    );
  }

  /**
   * {@inheritdoc}
   */
  public function safeDown()
{
    $this->dropTable('{{%batches}}');
    $this->dropTable('{{%boxes}}');
    $this->dropTable('{{%operations}}');
    $this->dropTable('{{%medicines}}');
    $this->dropTable('{{%categories}}');
    $this->dropTable('{{%users}}');
}


  /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261128_174926_create_tables cannot be reverted.\n";

        return false;
    }
    */
}
