<?php

namespace app\modules\stock\models;

use Yii;

/**
 * This is the model class for table "sales_order_invoice".
 *
 * @property integer $id
 * @property integer $sales_order_id
 * @property integer $account_id
 * @property string $sales_order_invoice_amount
 *
 * @property Account $account
 * @property SalesOrder $salesOrder
 * @property SalesPayment[] $salesPayments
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
            [['sales_order_id', 'sales_order_invoice_amount'], 'required'],
            [['id', 'sales_order_id', 'account_id'], 'integer'],
            [['sales_order_invoice_amount'], 'string', 'max' => 45]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'sales_order_id' => 'Sales Order ID',
            'account_id' => 'Account ID',
            'sales_order_invoice_amount' => 'Sales Order Invoice Amount',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccount()
    {
        return $this->hasOne(Account::className(), ['id' => 'account_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrder()
    {
        return $this->hasOne(SalesOrder::className(), ['id' => 'sales_order_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesPayments()
    {
        return $this->hasMany(SalesPayment::className(), ['sales_order_invoice_id' => 'id']);
    }
}
