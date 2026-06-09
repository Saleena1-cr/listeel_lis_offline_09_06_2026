
<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\data\Sort;
use yii\helpers\ArrayHelper;
use yii\widgets\Pjax;
use dosamigos\datepicker\DatePicker;


use app\modules\setup\models\Branch;
use app\modules\stock\models\Status;
use app\modules\stock\models\FinancialYear;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\stock\models\StockReceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Stock Receipts';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-receipt-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Prees here for newly Receive', ['index_orderd'], ['class' => 'btn btn-info']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions'=>function($model){
        						if($model->stock_receipt_status == "CAN")
								  {
								  	return ['class' => 'danger'];
								  }else if($model->stock_receipt_status == "FRC")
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
           // 'financial_year',
            [
            'attribute'=>'branch_id',
            'width'=>'210px',
            'value'=>function ($model, $key, $index, $widget) {
                return $model->branch ? $model->branch->branch_name : '-';
            },
            'filterType'=>GridView::FILTER_SELECT2,
            'filter'=>ArrayHelper::map(Branch::find()->orderBy('branch_name')->asArray()->all(), 'id', 'branch_name'),
            'filterWidgetOptions'=>[
                'pluginOptions'=>['allowClear'=>true],
            ],
            'filterInputOptions'=>['placeholder'=>'Any category'],
            'group'=>true,  // enable grouping
             'group'=>true,  // enable grouping
            'subGroupOf'=>1 // supplier column index is the parent group
            ],

            'status.status_desc',
            'stock_receipt_no',
            [
                'attribute' => 'purchase_order_id',
                'value'     => 'purchaseOrder.purchase_order_no',
                'label'     => 'Purchase Order No',
            ],


            // 'stock_receipt_truck_no',
            // 'branch_id',
            // 'stock_receipt_updated_by',

		  /* [
		    'attribute'=>'stock_receipt_updated_on',
		    'label'=>'Order Date',
			'format'=>'raw',
			'filter'=>DatePicker::widget([
			'model' => $searchModel,
			'attribute' => 'stock_receipt_updated_on',
		    'template' => '{addon}{input}',
			'clientOptions' => [
			'autoclose' => true,
			'format' => 'yyyy-mm-dd'
						]
					])
		  ],*/
            // 'stock_receipt_update_ops',
            // 'stock_receipt_remarks',

            [
						'header'=>'Action',
						'headerOptions' => ['width' => '80'],

						'content' => function($model, $key, $index, $column){
										if($model->stock_receipt_status == "PRC" || $model->stock_receipt_status == "RCV")
										  {
											return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id])
													. Html::a(' '). Html::a('<span class="glyphicon glyphicon-asterisk"></span>',['create', 'id' => $model->purchase_order_id])
														. Html::a(' '). Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['cancelation', 'id' => $model->id],['data' => [
									'confirm' => 'Are you sure you want to cancel this item?',
									'method' => 'post',
									],]);

										  }else if( $model->stock_receipt_status == "FRC" ){
											return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id])
											. Html::a(' '). Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['cancelation', 'id' => $model->id],['data' => [
																'confirm' => 'Are you sure you want to cancel this item? man ',
																'method' => 'post',
																],]);
										  }if($model->stock_receipt_status == "MAN")
											  {
												return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['viewmanual', 'id' => $model->id])
															. Html::a(' '). Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['cancelationmanual', 'id' => $model->id],['data' => [
																'confirm' => 'Are you sure you want to cancel this item? man ',
																'method' => 'post',
																],]);

											  }else if($model->stock_receipt_status == "CAN"){
											return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]);
											}
										},
					 ],
        ],
    ]); ?>

</div>

