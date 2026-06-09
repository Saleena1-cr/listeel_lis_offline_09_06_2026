<?php

namespace app\modules\stockDelivery\models;

use Yii;


use app\modules\distribution\models\Branch;
use app\modules\setup\models\Status;
use app\modules\setup\models\Driver;
//use app\modules\sales\models\Salesorder;
use app\modules\purchase\models\Ledgers;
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

	//here goes the user define variable
	public $display_status;
    public $display_branch;
	public $k=0;
	public $truckSelf;
	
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
           [['sales_order_id', 'branch_id'], 'required'],
            [['id', 'financial_year_id', 'sales_order_id', 'branch_id', 'driver_id'], 'integer'],
            [['stock_delivery_updated_on'], 'safe'],
            [['stock_delivery_status', 'stock_delivery_update_ops'], 'string', 'max' => 3],
            [['delivery_truck_no'], 'string', 'max' => 45],
            [['stock_delivery_updated_by'], 'string', 'max' => 30],
            [['stock_delivery_remarks'], 'string', 'max' => 100]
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
			'driver_id' => 'Driver ID',
            'branch_id' => 'Branch ID',
            'stock_delivery_updated_by' => 'Stock Delivery Updated By',
            'stock_delivery_updated_on' => 'Stock Delivery Updated On',
            'stock_delivery_update_ops' => 'Stock Delivery Update Ops',
            'stock_delivery_remarks' => 'Stock Delivery Remarks',
            'display_branch'         => 'branch_name',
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
        return $this->hasOne(Salesorder::className(), ['id' => 'sales_order_id']);
    }
//---------------------------------------------------------------------------------------------------
   /* public function getBranchname()
	{
		$Branch = Branch::findOne(['id'=>$this->branch_id]);
		return $Branch->branch_name;
	}*/

	public function getStatus()
    {
        return $this->hasOne(Status::className(), ['id' => 'stock_delivery_status']);
    }
	
	public function getDriver()
    {
        return $this->hasOne(Driver::className(), ['id' => 'driver_id']);
    }

	public function changeStatus()
    {
        $counts = StockDelivery::findAll(['sales_order_id' => $this->sales_order_id]);
		foreach($counts as $count){
			if($count->stock_delivery_status != "CAN"){
			$count->stock_delivery_status = $this->stock_delivery_status;
			$count->save();
			}
		}
    }

}
