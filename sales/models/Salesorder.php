<?php

namespace app\modules\sales\models;

use Yii;

use app\modules\setup\models\Status;
use app\modules\stockDelivery\models\StockDelivery;
use app\modules\mistry\models\Mistry;

/**
 * This is the model class for table "sales_orderr".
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
 * @property string $sales_order_updated_by
 * @property string $sales_order_updated_on
 * @property string $sales_order_update_ops
 * @property string $sales_order_remarks
 *
 * @property SalesItem[] $salesItems
 * @property SalesOrderInvoice[] $salesOrderInvoices
 * @property Branch $branch
 * @property Customer $customer
 * @property FinancialYear $financialYear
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
	public $total_paid;
	public $sales_order_net_balance;
	public $sales_order_due;
	public $sales_order_advance;
	public $balance;
    public $customeraddress;
    public $txn_id;
    public $payment_mode;
	public $customer_name,$month,$branch_n,$month1,$start_date,$end_date;

    public $mistry_sales_order_id;
    public $name;
    public $updated_date;
    public $total_amount;
    public $reffer_by, $coupon_code, $payment_status, $order_source;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['branch_id', 'customer_id'], 'required'],
			[['sales_order_no', 'invoice'], 'unique'],
			//[['sales_order_no'], 'unique'],
            [['id', 'financial_year_id', 'branch_id', 'customer_id', 'online_client_id'], 'integer'],
            [['sales_order_transport_charge', 'sales_order_net_total'], 'number'],
            ['sales_order_transport_charge', 'compare', 'compareValue' => 0, 'operator' => '>='],
            ['sales_order_discount_amt', 'compare', 'compareValue' => 0, 'operator' => '>='],

            [['sales_order_updated_on', 'customeraddress','created_date'], 'safe'],
            [['sales_order_no'], 'string', 'max' => 20],
			//[['invoice'], 'string', 'max' => 20],
            [['sales_order_status', 'sales_order_update_ops', 'online'], 'string', 'max' => 3],
            [['sales_order_show_tax'], 'string', 'max' => 1],
            [['sales_order_discount_amt'], 'string', 'max' => 45],
            [['sales_order_updated_by'], 'string', 'max' => 255],
            [['sales_order_remarks', 'customer_name'], 'string', 'max' => 255],
			[['month','branch_n','month1','refer_by','start_date','end_date', 'labour_lock', 'sdn_by'],'safe'],
            [['reward_point_discount'], 'number', 'min'=>0],
            [['mistry_sales_order_id'], 'integer'],
    
            
            [['txn_id'], 'string', 'max' => 50],

            [
                ['txn_id'],
                'required',
                'when' => function ($model) {
                    return $model->payment_mode == 'NETBN';
                },
                'whenClient' => "function (attribute, value) {
                    return $('#payment_mode').val() == 'Netbanking';
                }"
            ],
            // [
            //     ['client_id'],
            //     'exist',
            //     'skipOnError' => true,
            //     'targetClass' => Clientdetails::className(),
            //     'targetAttribute' => ['client_id' => 'id']
            // ],

            [
                ['mistry_sales_order_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Mistry::className(),
                'targetAttribute' => ['mistry_sales_order_id' => 'id']
            ],

            [
                [
                    'name',
                    'updated_date',
                    'total_amount',
                    'reffer_by',
                    'coupon_code',
                    'payment_status',
                    'order_source'
                ],
                'safe'
            ],

            [['reward_point_discount'], 'number', 'min' => 0],
            [['txn_id'], 'required', 'when' => function ($model) {
                    return $model->payment_mode == 'NETBN';
                }, 'whenClient' => "function (attribute, value) {
                    return $('#salesorder-payment_mode').val() == 'NETBN';
                }"
            ],

            [['cash_discount',
            'cash_back_discount',
            'total_quantity_discount'], 'number'],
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
			//'invoice' => 'Invoice',
            'sales_order_status' => 'Status',
			'online' => 'Online Order',
            'customer_id' => 'Customer ID',
			'online_client_id' => 'Online Client Id',
            'sales_order_show_tax' => 'Show Tax',
            'sales_order_transport_charge' => 'Transport Charge',
            'sales_order_discount_amt' => 'Discount Amt',
            'sales_order_net_total' => 'Net Total',
            'sales_order_net_balance' => 'Net Balance',
            'sales_order_updated_by' => 'Updated By',
            'sales_order_updated_on' => 'Updated On',
            'sales_order_update_ops' => 'Update Ops',
            'sales_order_remarks' => 'Remarks',
            'customeraddress'   => 'Address',
			'created_date' => "Date of creation",
			'customer_name' => "Customer Name",
            'mistry_sales_order_id' => 'Mistry Sales Order ID',
            'cash_discount' => 'Cash Discount',
            'cash_back_discount' => 'Cash Back Discount',
            'quantity_discount' => 'Quantity Discount',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNetBalanceInt()
    {
    	$id = $this->id;
		$net_total = $this->sales_order_net_total;
		$invoice = Salesorderinvoice::findOne(['sales_order_id'=>$id]);
		$invoice_id = $invoice->id;
    	//$payments = Salespayment::findAll(['sales_order_invoice_id'=>37])->sum('sales_payment_amt');
		$paid=Salespayment::find()->where(['sales_order_invoice_id'=>$invoice->id])->sum('sales_payment_amt');
        $amount = $net_total - $paid;
		return $amount;
    }

    public function getNetBalance()
    {
    	$id = $this->id;
		$net_total = $this->sales_order_net_total;
		if($invoice = Salesorderinvoice::findOne(['sales_order_id'=>$id]))
			{
			$invoice_id = $invoice->id;
	    	//$payments = Salespayment::findAll(['sales_order_invoice_id'=>37])->sum('sales_payment_amt');
			$paid=Salespayment::find()->where(['sales_order_invoice_id'=>$invoice->id])->sum('sales_payment_amt');
	        $amount = $net_total - $paid;
			if($amount == 0)
				{ return "Full Paid";}
			elseif($amount>0)
				return "Due: ".$amount;
			else{
				$amount = $amount * (-1);
				return "Adv : ".$amount;
			}
		}
		else {
			return "Due: ".$net_total;
		}
    }

    public function getSalesItems()
    {
        return $this->hasMany(Salesitem::className(), ['sales_order_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrderInvoices()
    {
        return $this->hasOne(Salesorderinvoice::className(), ['sales_order_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBranch()
    {
        return $this->hasOne(Branch::className(), ['id' => 'branch_id']);
    }

	public function getStatus()
    {
        return $this->hasOne(Status::className(), ['id' => 'sales_order_status']);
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
    public function getStockDeliveries()
    {
        return $this->hasMany(StockDelivery::className(), ['sales_order_id' => 'id']);
    }
	
	public function getDeliveryStatus($id) {
		$stock = StockDelivery::findOne(['sales_order_id' => $id]);
		if ( $stock->delivery_truck_no != 'Y' ) {
			return true;
		} else {
			return false;
		}
	}
}
