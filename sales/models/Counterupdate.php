<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "counter_update".
 *
 * @property integer $id
 * @property string $field_name
 * @property string $id_name
 * @property integer $value
 */
class Counterupdate extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'counter_update';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['field_name', 'id_name', 'value'], 'required'],
            [['value'], 'integer'],
            [['field_name', 'id_name'], 'string', 'max' => 40]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'field_name' => 'Field Name',
            'id_name' => 'Id Name',
            'value' => 'Value',
        ];
    }
}
