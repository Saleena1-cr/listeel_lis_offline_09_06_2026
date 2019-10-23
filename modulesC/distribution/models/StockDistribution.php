<?php

namespace app\modules\distribution\models;

use Yii;

/**
 * This is the model class for table "stock_distribution".
 *
 * @property integer $id
 * @property integer $financial_year_id
 * @property string $distribution_no
 * @property integer $source_branch
 * @property integer $source_warehouse_id
 * @property integer $target_branch
 * @property integer $target_warehouse_id
 * @property string $status
 * @property string $stock_distribution_updated_by
 * @property string $stock_distribution_updated_on
 * @property string $stock_distribution_update_ops
 * @property string $stock_distribution_reason
 *
 * @property DistributedItem[] $distributedItems
 * @property Branch $sourceBranch
 * @property Branch $targetBranch
 * @property FinancialYear $financialYear
 * @property Warehouse $sourceWarehouse
 * @property Warehouse $targetWarehouse
 */
class StockDistribution extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'stock_distribution';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['financial_year_id', 'source_branch', 'source_warehouse_id', 'target_branch', 'target_warehouse_id'], 'integer'],
            [['status', 'source_branch', 'source_warehouse_id', 'target_branch', 'target_warehouse_id'], 'required'],
            [['stock_distribution_updated_on'], 'safe'],
            [['distribution_no'], 'string', 'max' => 20],
            [['status', 'stock_distribution_update_ops'], 'string', 'max' => 3],
            [['stock_distribution_updated_by'], 'string', 'max' => 30],
            [['stock_distribution_reason'], 'string', 'max' => 100],
			[['distribution_no'], 'unique']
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
            'distribution_no' => 'Distribution No',
            'source_branch' => 'Source Branch',
            'source_warehouse_id' => 'Source Warehouse ID',
            'target_branch' => 'Target Branch',
            'target_warehouse_id' => 'Target Warehouse ID',
            'status' => 'Status',
            'stock_distribution_updated_by' => 'Stock Distribution Updated By',
            'stock_distribution_updated_on' => 'Stock Distribution Updated On',
            'stock_distribution_update_ops' => 'Stock Distribution Update Ops',
            'stock_distribution_reason' => 'Stock Distribution Reason',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDistributedItems()
    {
        return $this->hasMany(DistributedItem::className(), ['stock_distribution_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSourceBranch()
    {
        return $this->hasOne(Branch::className(), ['id' => 'source_branch']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTargetBranch()
    {
        return $this->hasOne(Branch::className(), ['id' => 'target_branch']);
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
    public function getSourceWarehouse()
    {
        return $this->hasOne(Warehouse::className(), ['id' => 'source_warehouse_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTargetWarehouse()
    {
        return $this->hasOne(Warehouse::className(), ['id' => 'target_warehouse_id']);
    }
}
