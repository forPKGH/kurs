<?php

use yii\db\Migration;

class m261202_073927_seed_data extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->batchInsert(
            '{{%users}}',
            [
                'id',
                'first_name',
                'last_name',
                'patronymic',
                'password',
                'role',
                'is_active'
            ],
            [
                [1, 'Иван', 'Иванов', 'Иванович', Yii::$app->security->generatePasswordHash('Test111!'), 'admin', 1],
                [2, 'Ивана', 'Ивановна', 'Ивановна', Yii::$app->security->generatePasswordHash('Test222!'), 'pharmacist', 1],
                [3, 'Владимир', 'Владимиров', 'Владимирович', Yii::$app->security->generatePasswordHash('Test333!'), 'doctor', 0],
                [4, 'Владимир', 'Владимиров', 'Владимирович', Yii::$app->security->generatePasswordHash('Test444!'), 'doctor', 1],
            ]
        );

        $this->batchInsert('{{%categories}}', ['id', 'name'], [
            [1, 'Обезболивающие'],
            [2, 'Антибиотики'],
            [3, 'Перевязочные материалы'],
            [4, 'Инфузионные растворы'],
            [5, 'Сердечно-сосудистые средства'],
            [6, 'Антисептики и дезинфицирующие средства'],
            [7, 'Противовоспалительные препараты (НПВС)'],
            [8, 'Препараты для ЖКТ'],
            [9, 'Противоаллергические средства'],
            [10, 'Средства экстренной помощи'],
        ]);

        $this->batchInsert('{{%boxes}}', ['id', 'number', 'name', 'description'], [
            [1, 1, 'Холодильная ячейка (2-8°C)', 'Верхний левый отсек'],
            [2, 2, 'Сейф строгого учёта', 'Верхний правый отсек'],
            [3, 3, 'Стандартный бокс №3', 'Средний ряд'],
            [4, 4, 'Бокс для антибиотиков №4', 'Нижний правый отсек'],
            [5, 5, 'Резервный бокс №5', 'Нижний левый отсек (для теста удаления)'],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('{{%boxes}}', ['id' => [1, 2, 3, 4, 5]]);
        $this->delete('{{%categories}}', ['id' => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]]);
        $this->delete('{{%users}}', ['id' => [1, 2, 3, 4]]);
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261202_073927_seed_data cannot be reverted.\n";

        return false;
    }
    */
}
