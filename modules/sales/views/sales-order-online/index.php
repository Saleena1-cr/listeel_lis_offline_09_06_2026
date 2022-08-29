<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\sales\models\Customer;
use app\modules\sales\models\Salesorder;
use app\modules\setup\models\OnlineStatus;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\SalesOrderOnlineSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Sales Order Onlines';
//$this->params['breadcrumbs'][] = $this->title;
$today = date('Y-m-d');
?>
<div class="sales-order-online-index">

	<div>
		<div class='col-md-6'>
			<h1><?= Html::encode($this->title) ?></h1>
		</div>
		<div class='col-md-offset-4 col-md-2' style='margin-top:25px;'>
		<?php echo Html::a('Refresh', ['refresh'], ['class' => 'btn btn-info pull-right']) ?>
		</div>
		<div class='clearfix'></div>
	</div>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php // Html::a('Create Sales Order Online', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

	<div>
		<span id='newOrder'></span>
	</div>
	
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
		'panel'=>['type'=>'primary', 'heading'=>'Online Order'],
		'pager' => [
				'prevPageLabel' => 'Previous',
				'nextPageLabel' => 'Next', 
				'firstPageLabel' => 'First',
				'lastPageLabel' => 'Last',
		],
		//'condensed' => true,
		'rowOptions' => function($model){
						$status_id = OnlineStatus::findOne(['id' => $model->status]);
						$status = $model->status;
        				if($status == "Price Confirmed")	{
							return ['class' => 'warning'];
						} else if ($status == "Order Placed") {
							return ['class' => 'info'];
						} else if ($status == "Rejected") {
                            return ['class' => 'danger'];
                        } else {
							return [];
						}
          			},
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

            //'id',
           // 'client_id',
			[
				//'header' => 'client_id',
				'attribute' => 'client_id',
				//'group' => true,
				'width'=>'10px',
				//'containerOptions' => ['width' => '10%'],
			],
			[
				'header'=>'<a href="">Customer Name</a>',
            	'attribute'=>'cus',
				//'format' => 'raw',
				//'value'=>'customer.customer_name',
				'value' => function ( $data ) {
					if ( $name = $data->name ) {
						return $name;
					} else {
						$client = Yii::$app->db2->createCommand('SELECT name FROM client_details WHERE id = "'.$data->client_id.'"');
						if (!$client) {
							return '';
						} else {
							$test = $client->queryAll();
							foreach ( $test as $data ) {
								$name = $data['name'];
							}
							return $name . ' (New Customer)';
						}
					}
					
				},
				//'group' => true,  // enable grouping
				//'subGroupOf' => 2
				/* 'filterType'=>GridView::FILTER_SELECT2,
				'filter'=>ArrayHelper::map(Customer::find()->where(['!=', 'online_id', 'null'])->asArray()->all(), 'id', 'customer_name'),
				'filterWidgetOptions'=>[
					'pluginOptions'=>['allowClear'=>true],
				],
				'filterInputOptions'=>['placeholder'=>'Any category'], */
			],
			
			//'sales_order_no',
			[
				'attribute' => 'sales_order_no',
				'format' => 'raw',
				'value' => function($model) {
					$id = Salesorder::find()->where(['sales_order_no' => $model->sales_order_no])->one();
					if ( $id ) {
						return '<a href="index.php?r=sales/salesorder/view&id='.$id->id.'" target="_blank">'.$model->sales_order_no.'</a>';
					} else {
						return '';
					}
					
				},
			],
			[
				'attribute'=>'delivery_date',
				'value' => function($model) use($today) {
					if($model->status=='Price Confirmed') {
						if($today==$model->delivery_date) {
							$txt = '<div title="Requested Delivery Today"><b class="text-success">'.$model->delivery_date.'</b></div>';
						} else if($today > $model->delivery_date) {
							$txt = '<div title="Past Delivery Date!"><b class="text-danger">'.$model->delivery_date.'</b> <span class="glyphicon glyphicon-exclamation-sign text-danger"></span></div>';
						} else {
							$txt = '<div title="Future Delivery Date"><b class="text-primary">'.$model->delivery_date.'</b> <span class="text-muted glyphicon glyphicon-time"></span></div>';
						}
					} else {
						$txt = '<div>'.$model->delivery_date.'</div>';
					}
					$txt.= '<div><small><small class="text-muted">Ordered: '.date('Y-m-d', strtotime($model->date)).'</small></small></div>';
					return $txt;
				},
				'format' => 'raw'
			],
            // 'date',
            'description',
			//'remark',
            //'created_by',
            //'updated_by',
            //'status',
			[
				'attribute' => 'status',
				'value' => function($model) {
					$status_id = OnlineStatus::findOne(['id' => $model->status]);
					return $status = $model->status;
				},
				'filter'=>ArrayHelper::map(OnlineStatus::find()->where(['status' => 'Y'])->orderBy('id')->asArray()->all(), 'status_name', 'status_name')
			],
			'coupon_code',
            // 's_date',
            // 'e_date',

            ['class' => 'kartik\grid\ActionColumn', 'template'=>'{view}'],
        ],
    ]); ?>

</div>


<?php
	$this->registerJs("
		$(window).on('load', function() {
			
			//$.get('index.php?r=sales/salesorder/online);
			//$.get('index.php?r=sales/salesorder/online-update);
			
		});
	");
?>