<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "warehouse".
 *
 * @property integer $id
 * @property string $warehouse_code
 * @property string $warehouse_name
 * @property string $warehouse_location
 * @property integer $branch_id
 * @property string $warehouse_active_status
 *
 * @property DeliveredItem[] $deliveredItems
 * @property ReceivedItem[] $receivedItems
 * @property Stock[] $stocks
 * @property StockDistribution[] $stockDistributions
 * @property StockDistribution[] $stockDistributions0
 * @property StockLedger[] $stockLedgers
 * @property Branch $branch
 */
class Warehouse extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'warehouse';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['warehouse_code','branch_id','warehouse_name'], 'required'],
            [['warehouse_code','warehouse_name'], 'unique'],
            [['branch_id'], 'integer'],
            [['warehouse_code'], 'string', 'max' => 10],
            [['warehouse_name'], 'string', 'max' => 20],
            [['warehouse_location'], 'string', 'max' => 45],
            [['warehouse_active_status'], 'string', 'max' => 1]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'warehouse_code' => 'Warehouse Code',
            'warehouse_name' => 'Warehouse Name',
            'warehouse_location' => 'Warehouse Location',
            'branch_id' => 'Branch ID',
            'warehouse_active_status' => 'Warehouse Active Status',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDeliveredItems()
    {
        return $this->hasMany(DeliveredItem::className(), ['warehouse_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReceivedItems()
    {
        return $this->hasMany(ReceivedItem::className(), ['warehouse_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStocks()
    {
        return $this->hasMany(Stock::className(), ['warehouse_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStockDistributions()
    {
        return $this->hasMany(StockDistribution::className(), ['source_warehouse_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStockDistributions0()
    {
        return $this->hasMany(StockDistribution::className(), ['target_warehouse_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStockLedgers()
    {
        return $this->hasMany(StockLedger::className(), ['warehouse_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBranch()
    {
        return $this->hasOne(Branch::className(), ['id' => 'branch_id']);
    }
}
