<?php
//use Yii;
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;

use app\modules\distribution\models\DistributedItemSearch;
use app\modules\distribution\models\DistributedItem;
use app\modules\distribution\models\StockDistributionSearch;
use app\modules\distribution\models\Item;
use app\modules\distribution\models\Uom;
use app\modules\distribution\models\Branch;
use app\modules\distribution\models\Warehouse;
use app\modules\distribution\models\FinancialYear;
use app\models\UserBranch;

use app\modules\distribution\models\StockDistributionViewSearch;
/* @var $this yii\web\View */
/* @var $modelsStockDistribution app\modules\distribution\models\StockDistribution */

$this->title = $modelsStockDistribution->id;
//$this->params['breadcrumbs'][] = ['label' => 'Stock Distributions', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;

$user_branch= UserBranch::find()->where(['user_id' =>Yii::$app->user->identity->id])->one();

?>

<!-- Updated sushil start -->
<!-- And the function calls to this below. And the data-confirm in accept btn below -->
<script type="text/javascript">
function disableBtn(btn) {
	btn.addClass("disabled");
	return false;
}
</script>
<!-- Updated sushil stop -->

<div class="stock-distribution-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if($modelsStockDistribution->status == "CAN"||($modelsStockDistribution->status == "CAN" && Yii::$app->user->identity->username=="admin")){
					  echo Html::a('Go Back', ['back'], ['class' => 'btn btn-success']);
				}else if($modelsStockDistribution->status == "NEW" ||($modelsStockDistribution->status == "NEW" && Yii::$app->user->identity->username=="admin")){
					 echo Html::a('Cancel', ['cancel', 'id' => $modelsStockDistribution->id], ['class' => 'btn btn-danger']);
					 echo "    ";
					 echo Html::a('Go Back', ['back'], ['class' => 'btn btn-success']);
				}else if($modelsStockDistribution->status == "REQ" && ($modelsStockDistribution->source_branch== $user_branch->branch_id||Yii::$app->user->identity->username=="admin")){
					
					 echo Html::a('Process', ['process', 'id' => $modelsStockDistribution->id], ['class' => 'btn btn-primary', 'onclick'=>'disableBtn($(this));']);
					echo "    ";
					 echo Html::a('Update', ['update', 'id' => $modelsStockDistribution->id], ['class' => 'btn btn-primary']);
					 
					 echo "    ";
					 echo Html::a('Submit', ['submit', 'id' => $modelsStockDistribution->id], ['class' => 'btn btn-primary', 'onclick'=>'disableBtn($(this));']);
					 echo "    ";
					 echo Html::a('Go Back', ['back'], ['class' => 'btn btn-success']);
					 echo "    ";
					 echo Html::a('Rejected', ['rejected', 'id' => $modelsStockDistribution->id], ['class' => 'btn btn-success']);
					 
				}
				else if($modelsStockDistribution->status == "SUB" && ($modelsStockDistribution->source_branch!= $user_branch->branch_id||Yii::$app->user->identity->username=="admin")){
				 echo Html::a('Accept', ['receive', 'id' => $modelsStockDistribution->id], ['class' => 'btn btn-primary', 'onclick'=>'disableBtn($(this));', 'data-confirm'=>'Confirm ACCEPT?']);
					 echo "    ";
					 echo Html::a('Go Back', ['back'], ['class' => 'btn btn-success']);
				}
				else if($modelsStockDistribution->status == "SUB" && $modelsStockDistribution->source_branch!= $user_branch->branch_id){
					 echo Html::a('Go Back', ['back'], ['class' => 'btn btn-success']);
				}
				else if($modelsStockDistribution->status == "PRO" && ($modelsStockDistribution->source_branch== $user_branch->branch_id||Yii::$app->user->identity->username=="admin")){
					
					
					 echo Html::a('Update', ['update', 'id' => $modelsStockDistribution->id], ['class' => 'btn btn-primary']);
					 
					 echo "    ";
					 echo Html::a('Submit', ['submit', 'id' => $modelsStockDistribution->id], ['class' => 'btn btn-primary']);
					 echo "    ";
					 echo Html::a('Go Back', ['back'], ['class' => 'btn btn-success']);
					 
					 echo "    ";
					 echo Html::a('Rejected', ['rejected', 'id' => $modelsStockDistribution->id], ['class' => 'btn btn-success']);
					 
				}
				

         ?>
    </p>

    <p style="text-align: right">
     <?= Html::a('Pdf', ['pdf', 'id' => $modelsStockDistribution->id], ['class' => 'btn btn-success']) ?>
    </p>

	 <?php
		$searchModel_item = new StockDistributionViewSearch(['id'=>$modelsStockDistribution->id]);
        $dataProvider = $searchModel_item->search(Yii::$app->request->queryParams);

	?>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
		'summary'=>'',
	    'showFooter'=>true,
	    'showHeader' => true,
        'columns' => [
            'financialYear.financial_year_name',
			'status',
			'distribution_no',
			 [
			    'attribute'=> "source_branch",
				'value' => "sourceBranch.branch_name",
	            'label'=>'Source Branch',
			 ],
			 [
			    'attribute' => "source_warehouse_id",
				'value'		=> "sourceWarehouse.warehouse_name",
	            'label'=>'Source Warehouse',
			 ],
			 [
			    'attribute' => "target_branch",
				'value'		=> "targetBranch.branch_name",
	            'label'=>'Target Branch',
			 ],
			 [
			    'attribute' => "target_warehouse_id",
				'value'		=> "targetWarehouse.warehouse_name",
	            'label'=>'Target Warehouse',
			 ],
			 [
			 	'attribute' => 'sales_related',
			 	'value' => function($model) {
			 		return $model->sales_related ? $model->sales_order_no : ' - ';
			 	},
			 	'label' => 'Sales Related'
			 ],
            'stock_distribution_updated_by',
            'stock_distribution_updated_on',
            'stock_distribution_update_ops',
            'stock_distribution_reason',
        ],

    ]); ?>

</div>

<div>
<div class="stock-index">

    <h1>Items</h1>

    <p>
        <?php
		$searchModel_item = new DistributedItemSearch(['stock_distribution_id'=>$modelsStockDistribution->id]);
        $dataProvider = $searchModel_item->search(Yii::$app->request->queryParams);

	    ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
       // 'filterModel' => $searchModel,
        'columns' => [
          //  ['class' => 'yii\grid\SerialColumn'],

           //'id',
            'item.item_code',
			[
			    'attribute'=>'defUom.uom_code',
	            'label'=>'Def uom',
			 ],

            'def_qty',
			[
			    'attribute'=>'altUom.uom_code',
	            'label'=>'Alt uom',
			 ],

            'alt_qty',

           // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
