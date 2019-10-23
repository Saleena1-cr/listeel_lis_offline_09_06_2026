<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_payment".
 *
 * @property integer $id
 * @property integer $sales_order_invoice_id
 * @property string $sales_payment_mode
 * @property string $sales_payment_date
 * @property string $sales_payment_amt
 * @property string $sales_payment_balance
 * @property string $sales_payment_updated_by
 * @property string $sales_payment_updated_on
 * @property string $sales_payment_update_ops
 * @property string $sales_payment_remarks
 *
 * @property SalesOrderInvoice $salesOrderInvoice
 */
class Salespayment extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_payment';
    }

	public $remaining_amount;
	public $due_amount;
	public $advance_amount;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['sales_payment_amt', 'sales_order_invoice_id', 'sales_payment_mode'], 'required'],
            [['id', 'sales_order_invoice_id','recovery_id'], 'integer'],
            [['sales_payment_date', 'sales_payment_updated_on'], 'safe'],
            [['sales_payment_amt', 'sales_payment_balance'], 'number'],
            ['sales_payment_amt', 'compare', 'compareValue' => 0, 'operator' => '>='],

            [['sales_payment_mode'], 'string', 'max' => 5],
            [['sales_payment_updated_by'], 'string', 'max' => 10],
            [['sales_payment_update_ops'], 'string', 'max' => 3],
            [['sales_payment_remarks'], 'string', 'max' => 100]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'sales_order_invoice_id' => 'Sales Order Invoice ID',
            'sales_payment_mode' => 'Sales Payment Mode',
            'sales_payment_date' => 'Sales Payment Date',
            'sales_payment_amt' => 'Sales Payment Amt',
            'sales_payment_balance' => 'Sales Payment Balance',
            'sales_payment_updated_by' => 'Sales Payment Updated By',
            'sales_payment_updated_on' => 'Sales Payment Updated On',
            'sales_payment_update_ops' => 'Sales Payment Update Ops',
            'sales_payment_remarks' => 'Sales Payment Remarks',
            'recovery_id' => 'Recovery',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrderInvoice()
    {
        return $this->hasOne(SalesOrderInvoice::className(), ['id' => 'sales_order_invoice_id']);
    }
	
	public function sendSms($mobile,$text)
    {

            $url = 'http://sms.bulksmsserviceproviders.com/api/send_http.php';
            $myvars = 'authkey=396db3bf62b49896deab60a4eab59ee7&mobiles='.$mobile.'&message='.urlencode($text).'&sender=LISONS&route=B';

            $ch = curl_init( $url );
            curl_setopt( $ch, CURLOPT_POST, 1);
            curl_setopt( $ch, CURLOPT_POSTFIELDS, $myvars);
            curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt( $ch, CURLOPT_HEADER, 0);
            curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1);

            $response = curl_exec( $ch );

            /*$curl_connection = curl_init('http://sms.bulksmsserviceproviders.com/api/send_http.php?authkey=4225ded355d45706b251efce9c603d86&mobiles='.$mobile.'&message='.urlencode($text).'&sender=LISONS&route=B');
            
            $result = curl_exec($curl_connection);*/
    }
}
