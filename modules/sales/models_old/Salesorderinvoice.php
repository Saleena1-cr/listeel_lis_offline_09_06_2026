<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_order_invoice".
 *
 * @property integer $sales_order_invoice_id
 * @property integer $sales_order_id
 * @property integer $account_no
 * @property string $sales_order_invoice_amount
 *
 * @property SalesOrder $salesOrder
 * @property Account $accountNo
 */
class Salesorderinvoice extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_order_invoice';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['sales_order_invoice_id'], 'required'],
            [['sales_order_invoice_id', 'sales_order_id', 'account_no'], 'integer'],
            [['sales_order_invoice_amount'], 'string', 'max' => 45]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'sales_order_invoice_id' => 'Sales Order Invoice ID',
            'sales_order_id' => 'Sales Order ID',
            'account_no' => 'Account No',
            'sales_order_invoice_amount' => 'Sales Order Invoice Amount',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrder()
    {
        return $this->hasOne(SalesOrder::className(), ['sales_order_id' => 'sales_order_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccountNo()
    {
        return $this->hasOne(Account::className(), ['account_no' => 'account_no']);
    }
}
