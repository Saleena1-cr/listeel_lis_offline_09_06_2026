<?php

namespace app\modules\purchase\models;

use Yii;

/**
 * This is the model class for table "purchase_payment".
 *
 * @property integer $id
 * @property integer $purchase_invoice_id
 * @property integer $financial_year_id
 * @property string $purchase_payment_mode
 * @property string $purchase_payment_date
 * @property string $purchase_payment_amt
 * @property string $purchase_payment_balance
 * @property string $purchase_payment_updated_by
 * @property string $purchase_payment_updated_on
 * @property string $purchase_payment_update_ops
 * @property string $purchase_payment_remarks
 *
 * @property PurchaseOrderInvoice $purchaseInvoice
 * @property FinancialYear $financialYear
 */
class PurchasePayment extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'purchase_payment';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
		    [['purchase_invoice_id', 'purchase_payment_mode', 'purchase_payment_amt'], 'required'],
            [['purchase_invoice_id', 'financial_year_id'], 'integer'],
            [['purchase_payment_date', 'purchase_payment_updated_on'], 'safe'],
            [['purchase_payment_amt', 'purchase_payment_balance'], 'number'],
            [['purchase_payment_mode'], 'string', 'max' => 5],
            [['purchase_payment_updated_by'], 'string', 'max' => 10],
            [['purchase_payment_update_ops'], 'string', 'max' => 3],
            [['purchase_payment_remarks'], 'string', 'max' => 100]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'purchase_invoice_id' => 'Purchase Invoice ID',
            'financial_year_id' => 'Financial Year ID',
            'purchase_payment_mode' => 'Purchase Payment Mode',
            'purchase_payment_date' => 'Purchase Payment Date',
            'purchase_payment_amt' => 'Purchase Payment Amt',
            'purchase_payment_balance' => 'Purchase Payment Balance',
            'purchase_payment_updated_by' => 'Purchase Payment Updated By',
            'purchase_payment_updated_on' => 'Purchase Payment Updated On',
            'purchase_payment_update_ops' => 'Purchase Payment Update Ops',
            'purchase_payment_remarks' => 'Purchase Payment Remarks',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseInvoice()
    {
        return $this->hasOne(PurchaseOrderInvoice::className(), ['id' => 'purchase_invoice_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFinancialYear()
    {
        return $this->hasOne(FinancialYear::className(), ['id' => 'financial_year_id']);
    }
	
	public function getYear(){
		$model=FinancialYear::findOne($this->financial_year_id);
		//$itemuom = Uom::findOne($model->purchase_order_item_uom);
		return $model?$model->financial_year_name:'';
	}
}
