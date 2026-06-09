<?php

namespace app\modules\sales\models;

use Yii;
use app\modules\setup\models\Truck;
use app\modules\setup\models\Driver;

/**
 * This is the model class for table "online_sales_complete".
 *
 * @property integer $id
 * @property integer $sales_order_id
 * @property integer $truck_id
 * @property integer $driver_id
 * @property integer $status
 * @property integer $remark
 * @property integer $created_by
 * @property string $created_date
 * @property string $updated_on
 *
 * @property Driver $driver
 * @property SalesOrder $salesOrder
 * @property Truck $truck
 */
class OnlineSalesComplete extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'online_sales_complete';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['sales_order_id', 'truck_id', 'driver_id', 'created_by', 'created_date'], 'required'],
            [['sales_order_id', 'truck_id', 'driver_id', 'remark', 'created_by'], 'integer'],
            [['created_date', 'updated_on'], 'safe'],
			[['status'], 'string', 'max' => 3],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'sales_order_id' => 'Sales Order ID',
            'truck_id' => 'Truck ID',
            'driver_id' => 'Driver ID',
            'status' => 'Status',
            'remark' => 'Remark',
            'created_by' => 'Created By',
            'created_date' => 'Created Date',
            'updated_on' => 'Updated On',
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
    public function getSalesOrder()
    {
        return $this->hasOne(SalesOrder::className(), ['id' => 'sales_order_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTruck()
    {
        return $this->hasOne(Truck::className(), ['id' => 'truck_id']);
    }
}
