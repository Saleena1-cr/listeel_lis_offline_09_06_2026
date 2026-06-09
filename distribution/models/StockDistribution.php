<?php

namespace app\modules\distribution\models;

use Yii;

use app\modules\distribution\models\StockDistribution;
use app\modules\distribution\models\Stock;
use app\modules\distribution\models\StockDistributionSearch;
use app\modules\distribution\models\DistributedItem;
use app\modules\distribution\models\Branch;
use app\modules\distribution\models\Model;
use app\modules\distribution\models\Warehouse;
// use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;
use app\modules\setup\models\Itemuom;
use app\modules\distribution\models\FinancialYear;
use app\modules\sales\models\Counterdailly;
use app\modules\sales\models\Salesorder;
use app\modules\sales\models\Salesitem;
use app\models\UserBranch;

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
			[['distribution_no'], 'unique'],
			[['create_date', 'sales_related', 'sales_order_no'],'safe'],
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
            'sales_related' => 'This distribution is SALES RELATED'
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
	
	public function Stock_transfer($id)
    {
        
        $salesorder = Salesorder::findOne($id);
        //$salesorder->status = $status;
        $salesitems = Salesitem::find()->where(['sales_order_id'=>$salesorder->id])->all();
        $modelsStockDistribution = new StockDistribution();
        //$modelsDistributedItem = new DistributedItem();
        //$modelsStock = new Stock();
        $user_branch=UserBranch::find()->where(['user_id'=>Yii::$app->user->identity->id])->one();        
        $transaction = \Yii::$app->db->beginTransaction();
        try
        {

            date_default_timezone_set('Asia/Kolkata');
            $today=date('Y-m-d');
            $counter_order_no=Counterdailly::findOne("distribution_no");
            if($counter_order_no->day==$today)
            {
                $counter_order_no->value = $counter_order_no->value+1;
            }
            else
            {
                $counter_order_no->value = 1;
                $counter_order_no->day = $today;
            }
            $modelsStockDistribution->distribution_no="SDN".date('dmy').$counter_order_no->value;
            if(!$falg=$counter_order_no->save(false))
            {
                $transaction->rollBack();
            }
            //taking highest id value of finalcial year
            $max = FinancialYear::find()
                    ->where(['id' => FinancialYear::find()->max('id')])
                    ->one();
            $modelsStockDistribution->financial_year_id = $max->id;
            $modelsStockDistribution->stock_distribution_updated_by = Yii::$app->user->identity->username;
            $modelsStockDistribution->source_branch=$user_branch->branch_id;
            $modelsStockDistribution->target_branch=$salesorder->branch_id;
            //$modelsStockDistribution->stock_distribution_updated_on = date('Y-m-d H:m:s');
            $modelsStockDistribution->create_date = date('Y-m-d H:m:s');
            $modelsStockDistribution->stock_distribution_update_ops =$salesorder->sales_order_no;
            $modelsStockDistribution->status ="REQ";

            $modelsStockDistribution->stock_distribution_reason ="Order Processed by another Branch, Sales order no. is ".$salesorder->sales_order_no;


            if ($flag = $modelsStockDistribution->save(false))
            {
                foreach ($salesitems as $salesitem)
                {
                    $modelsDistributedItem = new DistributedItem();
                    $modelsDistributedItem->stock_distribution_id = $modelsStockDistribution->id;
                    $modelsDistributedItem->item_id=$salesitem->item_id;
                    $modelsDistributedItem->def_uom=$salesitem->sales_item_uom;
                    $modelsDistributedItem->def_qty=$salesitem->sales_item_qty;
                    //$modelsDistributedItem->alt_uom=$salesitem->
                    //$modelsDistributedItem->alt_qty=$salesitem->
                    //$modelsDistributedItem->distributed_item_updated_on=$salesitem->
                    //$modelsDistributedItem->distributed_item_update_ops=$salesitem->
                    //$modelsDistributedItem->save(false);                       

                    if (!($flag = $modelsDistributedItem->save(false))){
                        $transaction->rollBack();
                        
                        //Yii::$app->getSession()->setFlash('error','error in saving the distribution Item');
                        //return $this->redirect(['index']);
                        /*return $this->render('create', [
                        'modelsStockDistribution' => $modelsStockDistribution,
                        'modelsDistributedItem' => (empty($modelsDistributedItem)) ? [new DistributedItem] : $modelsDistributedItem
                        ]);*/
                    }
                }
            }

           
            if ($flag)
            {
                $transaction->commit();
                //if()
                return $this->redirect(['view', 'id' => $modelsStockDistribution->id]);
            }
        }catch (Exception $e)
        {
            $transaction->rollBack();
        }
           




    }

}
