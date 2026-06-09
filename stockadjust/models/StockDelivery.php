<?php

namespace app\modules\stockadjust\models;

use Yii;

use app\modules\setup\models\Branch;
use app\modules\setup\models\Status;
use app\modules\setup\models\FinancialYear;

/**
 * This is the model class for table "stock_delivery".
 *
 * @property integer $id
 * @property integer $financial_year_id
 * @property string $stock_delivery_status
 * @property integer $sales_order_id
 * @property string $delivery_truck_no
 * @property integer $branch_id
 * @property string $stock_delivery_updated_by
 * @property string $stock_delivery_updated_on
 * @property string $stock_delivery_update_ops
 * @property string $stock_delivery_remarks
 *
 * @property DeliveredItem[] $deliveredItems
 * @property Branch $branch
 * @property FinancialYear $financialYear
 * @property SalesOrder $salesOrder
 */
class StockDelivery extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'stock_delivery';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['financial_year_id', 'sales_order_id', 'branch_id'], 'integer'],
            [['stock_delivery_updated_on'], 'safe'],
            [['stock_delivery_status', 'stock_delivery_update_ops'], 'string', 'max' => 3],
            [['delivery_truck_no'], 'string', 'max' => 45],
            [['stock_delivery_updated_by'], 'string', 'max' => 10],
            [['stock_delivery_remarks'], 'string', 'max' => 100],
            [['adjust_no'], 'string', 'max' => 20],
            [['stock_delivery_remarks', 'branch_id'], 'required'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'financial_year_id' => 'Financial Year ID',
            'stock_delivery_status' => 'Stock Delivery Status',
            'sales_order_id' => 'Sales Order ID',
            'delivery_truck_no' => 'Delivery Truck No',
            'branch_id' => 'Branch ID',
            'stock_delivery_updated_by' => 'Stock Delivery Updated By',
            'stock_delivery_updated_on' => 'Stock Delivery Updated On',
            'stock_delivery_update_ops' => 'Stock Delivery Update Ops',
            'stock_delivery_remarks' => 'Stock Delivery Remarks',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDeliveredItems()
    {
        return $this->hasMany(DeliveredItem::className(), ['stock_delivery_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBranch()
    {
        return $this->hasOne(Branch::className(), ['id' => 'branch_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFinancialYear()
    {
        return $this->hasOne(FinancialYear::className(), ['id' => 'financial_year_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrder()
    {
        return $this->hasOne(SalesOrder::className(), ['id' => 'sales_order_id']);
    }

    public function getStatus()
    {
        return $this->hasOne(FinancialYear::className(), ['id' => 'stock_delivery_status']);
    }
}
