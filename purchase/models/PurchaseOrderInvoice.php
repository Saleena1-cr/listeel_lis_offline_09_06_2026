<?php

namespace app\modules\purchase\models;

use Yii;

/**
 * This is the model class for table "purchase_order_invoice".
 *
 * @property integer $id
 * @property integer $purchase_order_id
 * @property integer $account_id
 * @property string $purchase_order_invoice_amount
 *
 * @property PurchaseOrder $purchaseOrder
 * @property Account $account
 * @property PurchasePayment[] $purchasePayments
 */
class PurchaseOrderInvoice extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'purchase_order_invoice';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['purchase_order_id'], 'unique'],
            [['purchase_order_id', 'account_id'], 'integer'],
            [['purchase_order_invoice_amount'], 'number']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'purchase_order_id' => 'Purchase Order ID',
            'account_id' => 'Account ID',
            'purchase_order_invoice_amount' => 'Purchase Order Invoice Amount',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::className(), ['id' => 'purchase_order_id']);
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
    public function getPurchasePayments()
    {
        return $this->hasMany(PurchasePayment::className(), ['purchase_invoice_id' => 'id']);
    }
}
