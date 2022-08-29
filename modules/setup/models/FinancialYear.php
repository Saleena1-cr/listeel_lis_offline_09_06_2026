<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "financial_year".
 *
 * @property integer $id
 * @property string $financial_year_name
 * @property string $financial_year_start_date
 * @property string $financial_year_end_date
 * @property string $financial_year_updated_by
 * @property string $financial_year_updated_on
 * @property string $financial_year_update_ops
 *
 * @property PurchaseOrder[] $purchaseOrders
 * @property PurchasePayment[] $purchasePayments
 * @property SalesOrder[] $salesOrders
 * @property StockDelivery[] $stockDeliveries
 * @property StockDistribution[] $stockDistributions
 * @property StockLedger[] $stockLedgers
 * @property StockReceipt[] $stockReceipts
 */
class FinancialYear extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'financial_year';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['financial_year_start_date', 'financial_year_end_date','financial_year_name'], 'required'],
            ['financial_year_name', 'unique'],
            [['financial_year_start_date', 'financial_year_end_date', 'financial_year_updated_on'], 'safe'],
            [['financial_year_name'], 'string', 'max' => 9],
            [['financial_year_updated_by'], 'string', 'max' => 10],
            [['financial_year_update_ops'], 'string', 'max' => 3]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'financial_year_name' => 'Financial Year Name',
            'financial_year_start_date' => 'Financial Year Start Date',
            'financial_year_end_date' => 'Financial Year End Date',
            'financial_year_updated_by' => 'Financial Year Updated By',
            'financial_year_updated_on' => 'Financial Year Updated On',
            'financial_year_update_ops' => 'Financial Year Update Ops',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::className(), ['financial_year_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPurchasePayments()
    {
        return $this->hasMany(PurchasePayment::className(), ['financial_year_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrders()
    {
        return $this->hasMany(SalesOrder::className(), ['financial_year_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStockDeliveries()
    {
        return $this->hasMany(StockDelivery::className(), ['financial_year_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStockDistributions()
    {
        return $this->hasMany(StockDistribution::className(), ['financial_year_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStockLedgers()
    {
        return $this->hasMany(StockLedger::className(), ['financial_year_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStockReceipts()
    {
        return $this->hasMany(StockReceipt::className(), ['financial_year' => 'id']);
    }
}
