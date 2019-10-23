<?php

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

use app\modules\distribution\models\StockDistributionViewSearch;
/* @var $this yii\web\View */
/* @var $modelsStockDistribution app\modules\distribution\models\StockDistribution */

$this->title = $modelsStockDistribution->id;
//$this->params['breadcrumbs'][] = ['label' => 'Stock Distributions', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-distribution-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if($modelsStockDistribution->status == "CAN"){
					  echo Html::a('Go Back', ['back'], ['class' => 'btn btn-success']);
				}else if($modelsStockDistribution->status == "NEW"){
					 echo Html::a('Cancel', ['cancel', 'id' => $modelsStockDistribution->id], ['class' => 'btn btn-danger']);
					 echo "    ";
					 echo Html::a('Go Back', ['back'], ['class' => 'btn btn-success']);
				}

         ?>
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
