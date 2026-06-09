<?php

namespace app\modules\purchase\models;

use Yii;

/**
 * This is the model class for table "purchase_order".
 *
 * @property integer $id
 * @property integer $financial_year_id
 * @property string $purchase_order_no
 * @property string $purchase_order_date
 * @property string $purchase_order_status
 * @property string $purchase_order_expected_date
 * @property string $purchase_order_amount
 * @property string $purchase_order_balance_amt
 * @property integer $supplier_id
 * @property string $purchase_order_updated_by
 * @property string $purchase_order_updated_on
 * @property string $purchase_order_update_ops
 * @property string $purchase_order_remarks
 *
 * @property FinancialYear $financialYear
 * @property Supplier $supplier
 * @property PurchaseOrderInvoice $purchaseOrderInvoice
 * @property PurchaseOrderItem[] $purchaseOrderItems
 * @property StockReceipt[] $stockReceipts
 */
class PurchaseOrder extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'purchase_order';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['supplier_id'], 'required'],
			[['financial_year_id', 'supplier_id', 'tax_type'], 'integer'],
            [['purchase_order_date', 'purchase_order_expected_date', 'purchase_order_updated_on', 'purchase_order_no'], 'safe'],
            [['purchase_order_amount', 'purchase_order_balance_amt'], 'number'],
            [['purchase_order_no'], 'string', 'max' => 20],
            [['purchase_order_status', 'purchase_order_update_ops'], 'string', 'max' => 3],
            [['purchase_order_updated_by'], 'string', 'max' => 10],
            [['purchase_order_remarks'], 'string', 'max' => 100],
            [['purchase_order_no'], 'unique']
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
            'purchase_order_no' => 'Purchase Order No',
            'purchase_order_date' => 'Purchase Order Date',
            'purchase_order_status' => 'Purchase Order Status',
			'tax_type' => 'Tax Type',
            'purchase_order_expected_date' => 'Purchase Order Expected Date',
            'purchase_order_amount' => 'Purchase Order Amount',
            'purchase_order_balance_amt' => 'Purchase Order Balance Amt',
            'supplier_id' => 'Supplier ID',
            'purchase_order_updated_by' => 'Purchase Order Updated By',
            'purchase_order_updated_on' => 'Purchase Order Updated On',
            'purchase_order_update_ops' => 'Purchase Order Update Ops',
            'purchase_order_remarks' => 'Purchase Order Remarks',
        ];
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
    public function getSupplier()
    {
        return $this->hasOne(Supplier::className(), ['id' => 'supplier_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrderInvoice()
    {
        return $this->hasOne(PurchaseOrderInvoice::className(), ['purchase_order_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::className(), ['purchase_order_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStockReceipts()
    {
        return $this->hasMany(StockReceipt::className(), ['purchase_order_id' => 'id']);
    }

	public function getYear(){
		$model=FinancialYear::findOne($this->financial_year_id);
		//$itemuom = Uom::findOne($model->purchase_order_item_uom);
		return $model?$model->financial_year_name:'';
	}

	public function getStatus()
    {
        return $this->hasOne(Status::className(), ['id' => 'purchase_order_status']);
    }

    public function getCostamount()
    {
        $purchaseItem = PurchaseOrderItem::findAll(['purchase_order_id' => $this->id]);
        $amount = 0.0;
        $total = 0.0;

        foreach ($purchaseItem as $item) {
            $amount = $item->purchase_order_item_qty * $item->purchase_order_item_rate;
            $total = $total + $amount;
        }

        return $total;
    }
}
