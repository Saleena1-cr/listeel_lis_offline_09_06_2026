<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\data\Sort;
use yii\helpers\ArrayHelper;

use app\modules\setup\models\Branch;
use app\modules\sales\models\Salesorder;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\stockDelivery\models\StockDeliverySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Stock Deliveries';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-delivery-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Prees here for newly Deliver', ['index_deliver'], ['class' => 'btn btn-info']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
		'pager' => [
				'prevPageLabel' => 'Previous',
				'nextPageLabel' => 'Next', 
				'firstPageLabel' => 'First',
				'lastPageLabel' => 'Last',
		],
        'rowOptions'=>function($model){
        						if($model->stock_delivery_status == "CAN")
								  {
								  	return ['class' => 'danger'];
								  }else if($model->stock_delivery_status == "FDL")
								  {
								  	return ['class' => 'info'];
								  }else{
										 return [];
									   }
          			},
         'showPageSummary'=>true,
        'pjax'=>true,
        'striped'=>true,
        'hover'=>true,
        'panel'=>['type'=>'primary', 'heading'=>'Stock item'],

        'columns' => [
            //['class' => 'kartik\grid\SerialColumn'],

            //'id',
            //'financialYear.financial_year_name',
            [
            'attribute'=>'branch_id',
            'width'=>'210px',
            'value'=>function ($model, $key, $index, $widget) {
                return $model->branch->branch_name;
            },
            'filterType'=>GridView::FILTER_SELECT2,
            'filter'=>ArrayHelper::map(Branch::find()->orderBy('branch_name')->asArray()->all(), 'id', 'branch_name'),
            'filterWidgetOptions'=>[
                'pluginOptions'=>['allowClear'=>true],
            ],
            'filterInputOptions'=>['placeholder'=>'Any category'],
            'group'=>true,  // enable grouping
            'subGroupOf'=>1 // supplier column index is the parent group
            ],

            'status.status_desc',
             [
            'attribute'=>'sales_order_id',
            'width'=>'210px',
            'value'=>function ($model, $key, $index, $widget) {
                return $model->sales_order_id;
            },
            'filterType'=>GridView::FILTER_SELECT2,
            'filter'=>ArrayHelper::map(SalesOrder::find()->orderBy('sales_order_no')->asArray()->all(), 'id', 'sales_order_no'),
            'filterWidgetOptions'=>[
                'pluginOptions'=>['allowClear'=>true],
            ],
            'filterInputOptions'=>['placeholder'=>'Any category'],
            'group'=>true,  // enable grouping
            'subGroupOf'=>1 // supplier column index is the parent group
            ],

            'delivery_truck_no',

            // 'stock_delivery_updated_by',
            // 'stock_delivery_updated_on',
            // 'stock_delivery_update_ops',
            // 'stock_delivery_remarks',

            [
						'header'=>'Action',
						'headerOptions' => ['width' => '80'],

						'content' => function($model, $key, $index, $column){
										if($model->stock_delivery_status == "PDL" || $model->stock_delivery_status == "RCV")
										  {
											return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id])
													. Html::a(' '). Html::a('<span class="glyphicon glyphicon-asterisk"></span>',['create', 'id' => $model->sales_order_id])
														. Html::a(' '). Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['cancel', 'id' => $model->id],['data' => [
									'confirm' => 'Are you sure you want to cancel this item?',
									'method' => 'post',
									],]);

										  }else if($model->stock_delivery_status == "FDL" || $model->stock_delivery_status == "CAN"){
											return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]);
										  }else{}
										},
					 ],
        ],
    ]); ?>

</div>
