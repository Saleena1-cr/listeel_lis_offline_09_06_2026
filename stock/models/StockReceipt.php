<?php

namespace app\modules\stock\models;

use Yii;

use app\modules\distribution\models\Branch;
/**
 * This is the model class for table "stock_receipt".
 *
 * @property integer $id
 * @property integer $financial_year
 * @property string $stock_receipt_status
 * @property string $stock_receipt_no
 * @property integer $purchase_order_id
 * @property string $stock_receipt_truck_no
 * @property integer $branch_id
 * @property string $stock_receipt_updated_by
 * @property string $stock_receipt_updated_on
 * @property string $stock_receipt_update_ops
 * @property string $stock_receipt_remarks
 *
 * @property ReceivedItem[] $receivedItems
 * @property FinancialYear $financialYear
 * @property PurchaseOrder $purchaseOrder
 */
class StockReceipt extends \yii\db\ActiveRecord
{
	//here goes the user define variable
	public $display_status;
	public $k;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'stock_receipt';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['stock_receipt_truck_no', 'branch_id'], 'required'],
            [['id', 'financial_year', 'purchase_order_id', 'branch_id'], 'integer'],
            [['stock_receipt_updated_on'], 'safe'],
            [['stock_receipt_status', 'stock_receipt_update_ops'], 'string', 'max' => 3],
            [['stock_receipt_no'], 'string', 'max' => 20],
            [['stock_receipt_truck_no'], 'string', 'max' => 45],
            [['stock_receipt_updated_by'], 'string', 'max' => 30],
            [['stock_receipt_remarks'], 'string', 'max' => 100],
            [['stock_receipt_no'], 'unique']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'financial_year' => 'Financial Year',
            'stock_receipt_status' => 'Stock Receipt Status',
            'stock_receipt_no' => 'Stock Receipt No',
            'purchase_order_id' => 'Purchase Order ID',
            'stock_receipt_truck_no' => 'Stock Receipt Truck No',
            'branch_id' => 'Branch ID',
            'stock_receipt_updated_by' => 'Stock Receipt Updated By',
            'stock_receipt_updated_on' => 'Stock Receipt Updated On',
            'stock_receipt_update_ops' => 'Stock Receipt Update Ops',
            'stock_receipt_remarks' => 'Stock Receipt Remarks',
			'display_status' => 'Status',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReceivedItems()
    {
        return $this->hasMany(ReceivedItem::className(), ['stock_receipt_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFinancialYear()
    {
        return $this->hasOne(FinancialYear::className(), ['id' => 'financial_year']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::className(), ['id' => 'purchase_order_id']);
    }
//-----------------------------------------------------


	public function getStatus()
    {
        return $this->hasOne(Status::className(), ['id' => 'stock_receipt_status']);
    }

	public function getBranch()
    {
        return $this->hasOne(Branch::className(), ['id' => 'branch_id']);
    }

	public function changeStatus()
    {
        $counts = StockReceipt::findAll(['purchase_order_id' => $this->purchase_order_id]);
		foreach($counts as $count){
			if($count->stock_receipt_status != "CAN"){
			$count->stock_receipt_status = $this->stock_receipt_status;
			$count->save();
			}
		}
    }

}
