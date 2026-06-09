<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "truck_assign".
 *
 * @property integer $id
 * @property integer $truck_id
 * @property integer $driver_id
 * @property string $status
 * @property string $created_date
 * @property integer $created_by
 *
 * @property Driver $driver
 * @property Truck $truck
 */
class TruckAssign extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'truck_assign';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['truck_id', 'driver_id', 'status'], 'required'],
            [['truck_id', 'driver_id', 'created_by'], 'integer'],
            [['created_date'], 'safe'],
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
            'truck_id' => 'Truck',
            'driver_id' => 'Driver',
            'status' => 'Status',
            'created_date' => 'Created Date',
            'created_by' => 'Created By',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDriver()
    {
        return $this->hasOne(Driver::className(), ['id' => 'driver_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTruck()
    {
        return $this->hasOne(Truck::className(), ['id' => 'truck_id']);
    }
	
	public function getRegistration() {
		return $this->truck->registration_no;
	}
}
