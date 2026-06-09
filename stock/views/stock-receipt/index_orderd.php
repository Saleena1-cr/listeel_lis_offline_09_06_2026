<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use dosamigos\datepicker\DatePicker;


use app\modules\stock\models\Status;
use app\modules\stock\models\FinancialYear;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\stock\models\StockReceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Orderd List';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="Orderd-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a('Prees here for Received', ['index'], ['class' => 'btn btn-success']) ?>
    </p>
    <p><?= Html::a(' Create Receipt Manually ', ['manual'], ['class' => 'btn btn-warning']) ?></p>
		<?php Pjax::begin(['id' => 'Ordered']) ?>
		<?= GridView::widget([
				'dataProvider' => $dataProvider,
				'filterModel' => $searchModel,
				'columns' => [
					['class' => 'yii\grid\SerialColumn'],

					//'id',
					/*	[
									 'attribute'=>'financial_year_id',
									 'label'=>'Financial Year',
									 'format'=>'raw',
									 'content'=>function($data){
											return $data->getYear();
									  }
						],*/
						'purchase_order_no',
						[
									 'attribute'=>'purchase_order_date',
									 'label'=>'Order Date',
									 'format'=>'raw',
									 'filter'=>DatePicker::widget([
												 'model' => $searchModel,
												 'attribute' => 'purchase_order_date',
												 'template' => '{addon}{input}',
												 'clientOptions' => [
															'autoclose' => true,
															'format' => 'yyyy-mm-dd'
														]
												])
						],
						//'purchase_order_date',
						//'purchase_order_status',
						 //'purchase_order_expected_date',
						// 'purchase_order_amount',
						// 'purchase_order_balance_amt',
						 'supplier.supplier_name',
						// 'purchase_order_updated_by',
						 //'purchase_order_updated_on',
						 //'purchase_order_update_ops',
						// 'purchase_order_remarks',

					[
						'header'=>'Action',
						'headerOptions' => ['width' => '80'],
						
						'content' => function($model, $key, $index, $column){
										if($model->purchase_order_status == "SUB")
										  { 
											return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['viewpurchaseorder', 'id' => $model->id])
													. Html::a(' '). Html::a('<span class="glyphicon glyphicon-asterisk"></span>',['create', 'id' => $model->id]);
    
										  }
										},
					 ],
				],
			]); ?>
<?php Pjax::end() ?>
</div>