<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "counter".
 *
 * @property string $table_name
 * @property string $value
 */
class Counter extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'counter';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['table_name', 'value'], 'required'],
            [['table_name'], 'string', 'max' => 20],
            [['value'], 'string', 'max' => 30]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'table_name' => 'Table Name',
            'value' => 'Value',
        ];
    }
}
