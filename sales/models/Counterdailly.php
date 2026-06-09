<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "counter_dailly".
 *
 * @property string $field_name
 * @property string $day
 * @property integer $value
 */
class Counterdailly extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'counter_dailly';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['field_name', 'day', 'value'], 'required'],
            [['day'], 'safe'],
            [['value'], 'integer'],
            [['field_name'], 'string', 'max' => 50]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'field_name' => 'Field Name',
            'day' => 'Day',
            'value' => 'Value',
        ];
    }
}
