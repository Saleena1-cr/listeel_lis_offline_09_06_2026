<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "truck_type".
 *
 * @property integer $id
 * @property string $type
 * @property string $status
 *
 * @property Truck[] $trucks
 */
class TruckType extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'truck_type';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['type', 'status'], 'required'],
            [['type'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 3]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'type' => 'Type',
            'status' => 'Status',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTrucks()
    {
        return $this->hasMany(Truck::className(), ['body_type' => 'id']);
    }
}
