<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_order".
 *
 * @property integer $sales_order_id
 * @property integer $financial_year_id
 * @property integer $branch_id
 * @property string $sales_order_no
 * @property string $sales_order_status
 * @property string $customer_id
 * @property string $sales_order_show_tax
 * @property string $sales_order_transport_charge
 * @property string $sales_order_discount_amt
 * @property string $sales_order_net_total
 * @property string $sales_order_net_balance
 * @property string $sales_order_updated_by
 * @property string $sales_order_updated_on
 * @property string $sales_order_update_ops
 * @property string $sales_order_remarks
 *
 * @property SalesOrderInvoice[] $salesOrderInvoices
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
	
	public $sub_total;
	public $total;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'required'],
            [['id', 'financial_year_id', 'branch_id'], 'integer'],
            [['sales_order_transport_charge', 'sales_order_net_total', 'sales_order_net_balance'], 'number'],
            [['sales_order_updated_on'], 'safe'],
            [['sales_order_no', 'customer_id'], 'string', 'max' => 20],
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
            'id' => 'Order ID',
            'financial_year_id' => 'Financial Year ID',
            'branch_id' => 'Branch ID',
            'sales_order_no' => 'Order No',
            'sales_order_status' => 'Order Status',
            'customer_id' => 'Customer ID',
            'sales_order_show_tax' => 'Show Tax',
            'sales_order_transport_charge' => 'Transport Charge',
            'sales_order_discount_amt' => 'Discount Amt',
            'sales_order_net_total' => 'Sales Order Net Total',
            'sales_order_net_balance' => 'Sales Order Net Balance',
            'sales_order_updated_by' => 'Sales Order Updated By',
            'sales_order_updated_on' => 'Sales Order Updated On',
            'sales_order_update_ops' => 'Sales Order Update Ops',
            'sales_order_remarks' => 'Sales Order Remarks',
            'sub_total' => 'Sub-Total',
            'total' => 'Total',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrderInvoices()
    {
        return $this->hasMany(SalesOrderInvoice::className(), ['sales_order_id' => 'sales_order_id']);
    }
    public function getSalesItems()
    {
        return $this->hasMany(Salesitem::className(), ['sales_order_id' => 'id']);
    }

}
