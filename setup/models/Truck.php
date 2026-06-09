<?php

namespace app\modules\setup\models;
use app\models\User;
use Yii;

/**
 * This is the model class for table "truck".
 *
 * @property integer $id
 * @property string $registration_no
 * @property integer $body_type
 * @property string $engine_no
 * @property string $chassis_no
 * @property string $status
 * @property integer $created_by
 * @property string $created_date
 * @property string $truck_id
 *
 * @property TruckType $bodyType
 */
class Truck extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'truck';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['registration_no', 'body_type', 'status', 'created_by', 'created_date', 'truck_id', 'fuel_type'], 'required'],
            [['body_type', 'created_by'], 'integer'],
            [['created_date', 'fuel_type'], 'safe'],
			[['owner'], 'string', 'max' => 50],
            [['registration_no', 'engine_no', 'chassis_no', 'truck_id'], 'string', 'max' => 30],
            [['status'], 'string', 'max' => 3],
            [['registration_no'], 'unique'],
            [['truck_id'], 'unique']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
			'owner' => 'Owner',
            'registration_no' => 'Registration No',
            'body_type' => 'Body Type',
            'engine_no' => 'Engine No',
            'chassis_no' => 'Chassis No',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_date' => 'Created Date',
            'truck_id' => 'Truck ID',
            'fuel_type' => 'Fuel Type',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBodyType()
    {
        return $this->hasOne(TruckType::className(), ['id' => 'body_type']);
    }
	
	public function getUser() {
		return $this->hasOne(User::className(), ['id' => 'created_by']);
	}
	
	public function getUsername() {
		return $this->user->username;
	}
}
