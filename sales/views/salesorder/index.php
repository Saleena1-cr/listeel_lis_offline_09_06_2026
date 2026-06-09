<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\data\Sort;
use yii\helpers\ArrayHelper;
use app\models\User;
use app\modules\setup\models\Branch;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\SalesorderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Salesorders';
$this->params['breadcrumbs'][] = $this->title;

$today = date('Y-m-d');
?>
<div class="salesorder-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Salesorder', ['create'], ['class' => 'btn btn-success']) ?>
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
		'rowOptions' => function($model){

					$deliveryDate = !empty($model->sales_order_updated_on)
						? strtotime($model->sales_order_updated_on)
						: null;

					$today = strtotime(date('Y-m-d'));

					$daysDiff = 0;

					if ($deliveryDate) {
						$daysDiff = ($today - $deliveryDate) / 86400;
					}

					$netBalance = (float)$model->netBalanceInt;

					if ($daysDiff > 30 && $netBalance > 0) {
						return [
							'style' => '
								background:#ff4d4d !important;
								color:#ffffff !important;
								font-weight:bold;
							'
						];
					}

					if ($model->sales_order_status == "CAN") {
						return ['class' => 'danger'];
					} else if ($model->sales_order_status == "FDL") {
						return ['class' => 'info'];
					} else if ($model->sales_order_status == "PRO") {
						return ['class' => 'warning'];
					}

					return [];
				},
        'showPageSummary'=>true,
        'condensed' => true,
        'pjax'=>true,
        'striped'=>true,
        'hover'=>true,
        'panel'=>['type'=>'primary', 'heading'=>'Stock item'],

        'columns' => [
            //['class' => 'kartik\grid\SerialColumn'],

            //'id',
            //'financial_year_id',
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
				//'group'=>true,  // enable grouping
				'group'=>true,  // enable grouping
				'subGroupOf'=>1 // supplier column index is the parent group
            ],
            //'branch.branch_name',
            [
            	'attribute'=>'sales_order_no',
            	'value' => function($model) use($today) {
            		$txt = '<div>'.$model->sales_order_no.'</div>';
            		if($model->delivery_date > $today) {
            			$txt.= '<div class="text-center" title="Future delivery"><small><b class="text-primary">'.$model->delivery_date.'</b> <span class="text-muted glyphicon glyphicon-time"></span></small></div>';
            		}
            		return $txt;
            	},
            	'format' => 'raw'
            ],
            [
                'label'=>'Status',
                'attribute'=>'sales_order_status',
                'value'=>'status.status_desc',
            ],
            
            [
            	'label'=>'Customer Name',
            	'attribute'=>'customer_id',
				'value'=>'customer.customer_name',
            ],
            // 'sales_order_show_tax',
            'sales_order_transport_charge',
            'sales_order_discount_amt',
            'sales_order_net_total',
            [
				'attribute' => 'net_balance_filter',
				'label' => 'Net Balance',
				'value' => function($model) {
					return $model->netBalance;
				},
				'filter' => [
					'Due' => 'Due',
					'Full Paid' => 'Full Paid',
					'Advance' => 'Advance',
				],
			],
            'sales_order_updated_by',
            // 'sales_order_updated_on',
            // 'sales_order_update_ops',
            'sales_order_remarks',
			//['class' => 'yii\grid\ActionColumn'],
			
            /*[
				'value'=>function($model) {
					if($model->labour_lock=='0')
						return Html::a('Labour', ['create-job', 'sales_order_no'=>$model->sales_order_no], ['data-confirm'=>'Create Job for this order?', 'class'=>'btn-xs btn btn-primary']);
					else
						return '<i class="glyphicon glyphicon-stop" title="Stock Distribution created"></i>';
				},
				'format' => 'raw'
			],*/
            [
	            'header' => 'Action',
	            'headerOptions' => ['width' => '80'],
				'content' => function($model, $key, $index, $column){
                    
					if($model->sales_order_status == "NEW"){
						$role = '';
						//echo Yii::$app->user->getId() . '<br>';
						$roles = Yii::$app->authManager->getRolesByUser(Yii::$app->user->getId());
						foreach ( $roles as $data ) {
							if ( $data->name == 'admin-bill' ) {
								$role = $data->name;
								break;
							} 
							//echo $data->name . ', ';
						}
						if ( $role == 'admin-bill' ) {
							return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]) . Html::a(' ') . Html::a('<span class="glyphicon glyphicon-pencil"></span>', ['update', 'id' => $model->id]) . Html::a(' '). Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['cancelonly', 'id' => $model->id],['data' => [
									'confirm' => 'Are you sure you want to cancel this item?',
									'method' => 'post',
									],]);
						} else {
							return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]) . Html::a(' ') . Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['cancelonly', 'id' => $model->id],['data' => [
									'confirm' => 'Are you sure you want to cancel this item?',
									'method' => 'post',
								],
							]);
						}
                        
					} else if ($model->sales_order_status == "CAN"  ){
                        return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]);
                    } else if ($model->sales_order_status == "FDL"  ){
                        return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]);
                    } else if ($model->sales_order_status == "PDL"  ){
                        return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]);
                    } else if ($model->sales_order_status == "SUB" || $model->sales_order_status == "PRO"){
                        return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]). Html::a(' '). Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['cancel', 'id' => $model->id],['data' => [
                                    'confirm' => 'Are you sure you want to cancel this item?',
                                    'method' => 'post',
                                    ],]);
                    }
				},
			],
        ],
    ]); ?>

</div>
