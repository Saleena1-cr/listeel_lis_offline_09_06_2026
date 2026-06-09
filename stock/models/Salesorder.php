<?php

namespace app\modules\stock\models;

use Yii;

/**
 * This is the model class for table "sales_order".
 *
 * @property integer $id
 * @property integer $financial_year_id
 * @property integer $branch_id
 * @property string $sales_order_no
 * @property string $sales_order_status
 * @property integer $customer_id
 * @property string $sales_order_show_tax
 * @property string $sales_order_transport_charge
 * @property string $sales_order_discount_amt
 * @property string $sales_order_net_total
 * @property string $sales_order_net_balance
 * @property string $sales_order_advance
 * @property string $sales_order_due
 * @property string $sales_order_updated_by
 * @property string $sales_order_updated_on
 * @property string $sales_order_update_ops
 * @property string $sales_order_remarks
 * @property string $created_date
 *
 * @property SalesItem[] $salesItems
 * @property SalesItemTax[] $salesItemTaxes
 * @property Branch $branch
 * @property Customer $customer
 * @property FinancialYear $financialYear
 * @property SalesOrderInvoice[] $salesOrderInvoices
 * @property SalesReturn[] $salesReturns
 * @property StockDelivery[] $stockDeliveries
 */
class Salesorder extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_order';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customer_id','financial_year_id'], 'required'],
            [['id', 'financial_year_id', 'branch_id', 'customer_id'], 'integer'],
            [['sales_order_transport_charge', 'sales_order_net_total', 'sales_order_net_balance', 'sales_order_advance', 'sales_order_due'], 'number'],
            [['sales_order_updated_on', 'created_date'], 'safe'],
            [['sales_order_no'], 'string', 'max' => 20],
            [['sales_order_status', 'sales_order_update_ops'], 'string', 'max' => 3],
            [['sales_order_show_tax'], 'string', 'max' => 1],
            [['sales_order_discount_amt'], 'string', 'max' => 45],
            [['sales_order_updated_by'], 'string', 'max' => 10],
            [['sales_order_remarks'], 'string', 'max' => 100]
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
            'branch_id' => 'Branch ID',
            'sales_order_no' => 'Sales Order No',
            'sales_order_status' => 'Sales Order Status',
            'customer_id' => 'Customer ID',
            'sales_order_show_tax' => 'Sales Order Show Tax',
            'sales_order_transport_charge' => 'Sales Order Transport Charge',
            'sales_order_discount_amt' => 'Sales Order Discount Amt',
            'sales_order_net_total' => 'Sales Order Net Total',
            'sales_order_net_balance' => 'Sales Order Net Balance',
            'sales_order_advance' => 'Sales Order Advance',
            'sales_order_due' => 'Sales Order Due',
            'sales_order_updated_by' => 'Sales Order Updated By',
            'sales_order_updated_on' => 'Sales Order Updated On',
            'sales_order_update_ops' => 'Sales Order Update Ops',
            'sales_order_remarks' => 'Sales Order Remarks',
            'created_date' => 'Created Date',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesItems()
    {
        return $this->hasMany(SalesItem::className(), ['sales_order_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesItemTaxes()
    {
        return $this->hasMany(SalesItemTax::className(), ['sales_order_id' => 'id']);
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
    public function getCustomer()
    {
        return $this->hasOne(Customer::className(), ['id' => 'customer_id']);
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
    public function getSalesOrderInvoices()
    {
        return $this->hasMany(SalesOrderInvoice::className(), ['sales_order_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesReturns()
    {
        return $this->hasMany(SalesReturn::className(), ['sales_order_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStockDeliveries()
    {
        return $this->hasMany(StockDelivery::className(), ['sales_order_id' => 'id']);
    }
}
