<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\stockDelivery\models\StockDeliverySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */



use app\modules\stockDelivery\models\StockDeliveryViewSearch;
use app\modules\stockDelivery\models\StockDeliverySearch;
use app\modules\stockDelivery\models\DeliveredItemSearch;



$this->title = 'Stock Deliveries';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-delivery-view">

    <h1><?= Html::encode($this->title) ?></h1>

<p><?php if($modelsStockDelivery->stock_delivery_status == "CAN"){
	       echo Html::a(' Go Back ', ['back'], ['class' => 'btn btn-success']) ;
		   }else{
		   echo Html::a('Cancel', ['cancel', 'id' => $modelsStockDelivery->id], ['class' => 'btn btn-danger']);
					 echo "    ";
					 echo Html::a('Go Back', ['back'], ['class' => 'btn btn-success']);
		   }
		   ?>
</p>

   <?php
		$searchModel_item = new StockDeliveryViewSearch(['id'=>$modelsStockDelivery->id]);
        $dataProvider = $searchModel_item->search(Yii::$app->request->queryParams);

	?>

	<section class='gridBox'>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
		'condensed' => true,
        'columns' => [
         

            'id',
            'financialYear.financial_year_name',
            'status.status_desc',
            'salesOrder.sales_order_no',
            'delivery_truck_no',
            'branch.branch_name',
            'stock_delivery_updated_by',
            'stock_delivery_updated_on',
            'stock_delivery_update_ops',
            'stock_delivery_remarks',

		]
    ]); ?>
	</section>
</div>


<div class="delivered-item-view">

    <h1><?= Html::encode($this->title) ?></h1>
   <?php
		$searchModel_item = new DeliveredItemSearch(['stock_delivery_id'=>$modelsStockDelivery->id]);
        $dataProvider = $searchModel_item->search(Yii::$app->request->queryParams);

	?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
           
            'id',
            
            'item.item_code',
            'warehouse.warehouse_name',
            [
				         'attribute'=>'item_uom',
						 'label'=>'def UOM',
						 'format'=>'raw',
						 'content'=>function($data){
						 		return $data->getDefUom();
						  }
			],
            'item_qty',
            // 'delivered_item_updated_by',
            // 'delivered_item_updated_on',
            // 'delivered_item_update_ops',
             [
				         'attribute'=> 'alt_item_uom',
						 'label'=>'Alt UOM',
						 'format'=>'raw',
						 'content'=>function($data){
						 		return $data->getAltUom();
						  }
			],
            'alt_item_qty',
            
			 [
				         'attribute'=> 'ordered_quantity',
						 'label'=>'Ord Qty',
						 'format'=>'raw',
						 'content'=>function($data){
						 		return $data->getOrdQty();
						  }
			],
			[
				         'attribute'=> 'received_quantity',
						 'label'=>'Rcv Qty',
						 'format'=>'raw',
						 'content'=>function($data){
						 		return $data->getReceived();
						  }
			],
			[
				         'attribute'=> 'remaining_quantity',
						 'label'=>'Rem Qty',
						 'format'=>'raw',
						 'content'=>function($data){
						 	$remQty = $data->getRemQty();
					 		return $remQty < 1 ? 0: $remQty;
						  }
			],

        ],
    ]); ?>

</div>
