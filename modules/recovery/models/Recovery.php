<?php

namespace app\modules\recovery\models;

use Yii;

use app\modules\setup\models\Customer;
use app\modules\sales\models\Branch;
/**
 * This is the model class for table "recovery".
 *
 * @property integer $id
 * @property string $receipt_no
 * @property string $payment_mode
 * @property string $selected_sales_order
 * @property integer $cr_id
 * @property integer $dr_id
 * @property string $amount
 * @property string $remark
 */
class Recovery extends \yii\db\ActiveRecord
{
    
    public $customer_name;
    public $salected_id;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'recovery';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['payment_mode','branch_id', 'cr_id', 'dr_id', 'amount', 'salected_id'], 'required'],
            [['selected_sales_order','salected_id', 'remark'], 'string'],
            [['cr_id', 'dr_id'], 'integer'],
            [['amount', 'advance_at_this_point'], 'number'],
            [['receipt_no'], 'string', 'max' => 15],
            [['payment_mode'], 'string', 'max' => 11],
            [['status'], 'string', 'max' => 3]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'receipt_no' => 'Receipt No',
            'payment_mode' => 'Payment Mode',
            'branch_id' => 'Branch',
            'selected_sales_order' => 'Selected Sales Order',
            'cr_id' => 'Cr ID',
            'dr_id' => 'Dr ID',
            'amount' => 'Amount',
            'advance_at_this_point' => 'Advance',
            'remark' => 'Remark',
        ];
    }

    public function getCustomer()
    {
        return $this->hasOne(Customer::className(), ['id' => 'cr_id']);
    }

    public function getPaymentOption()
    {
        return $this->hasOne(PaymentOption::className(), ['id' => 'payment_mode']);
    }

    public function getBranch()
    {
        return $this->hasOne(Branch::className(), ['id' => 'branch_id']);
    }
    
    public function sendSms($mobile,$text,$template_id=null)
     {
        if (!$template_id) return;

        $url = 'http://sms.bulksmsserviceproviders.com/api/send_http.php?authkey=396db3bf62b49896deab60a4eab59ee7&mobiles='.$mobile.'&message='.$text.'&sender=LISONS&route=B&Template_ID='.$template_id;
        $ch =curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true
        ]);
        $result = curl_exec($ch);
        curl_close($ch);

        /*$url = 'http://sms.bulksmsserviceproviders.com/api/send_http.php';
        $myvars = 'authkey=396db3bf62b49896deab60a4eab59ee7&mobiles='.$mobile.'&message='.$text.'&sender=LISONS&route=B';

        $ch = curl_init( $url );
        curl_setopt( $ch, CURLOPT_POST, 1);
        curl_setopt( $ch, CURLOPT_POSTFIELDS, $myvars);
        curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt( $ch, CURLOPT_HEADER, 0);
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1);

        $response = curl_exec( $ch );*/
    }
}
