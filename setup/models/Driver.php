<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "driver".
 *
 * @property integer $id
 * @property string $driver_id
 * @property string $driver_name
 * @property string $driver_address
 * @property string $mobile_no
 * @property string $password_hash
 * @property string $status
 */
class Driver extends \yii\db\ActiveRecord
{
    public $passwordUpdate = '';
	/**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'driver';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['driver_id', 'driver_name', 'driver_address', 'mobile_no', 'password', 'status'], 'required'],
            [['driver_id'], 'string', 'max' => 20],
            [['driver_name'], 'string', 'max' => 50],
            [['driver_address'], 'string', 'max' => 100],
            [['mobile_no'], 'string', 'max' => 10],
			[['auth_key'], 'string', 'max' => 32],
            [['password'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 3],
			[['assign_status'], 'string', 'max' => 3],
			[['assign_id'], 'integer'],
            [['driver_id'], 'unique']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'driver_id' => 'Driver ID',
            'driver_name' => 'Driver Name',
            'driver_address' => 'Driver Address',
            'mobile_no' => 'Mobile No',
			'auth_key' => 'Auth Key',
            'password' => 'Password',
            'status' => 'Status',
			'assign_status' => 'Assign Status',
			'assign_id' => 'Assign ID',
        ];
    }
	
	public function getAssign()
    {
        return $this->hasOne(TruckAssign::className(), ['id' => 'assign_id']);
    }
}
