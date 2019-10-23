<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\SalesorderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Sales';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesorder-index">

   <p>
        <?= Html::a('Prees here for Delivered', ['index'], ['class' => 'btn btn-info']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            //'financial_year_id',
            //'branch_id',
            'sales_order_no',
            //'sales_order_status',
            [
            	'label'=>'Customer Name',
            	'attribute'=>'customer_id',
				'value'=>'customer.customer_name',
            ],
            // 'sales_order_show_tax',
            //'sales_order_transport_charge',
            //'sales_order_discount_amt',
            //'sales_order_net_total',
            'netBalance',
            // 'sales_order_updated_by',
            // 'sales_order_updated_on',
            // 'sales_order_update_ops',
            //'sales_order_remarks',

            [
						'header'=>'Action',
						'headerOptions' => ['width' => '80'],
						
						'content' => function($model, $key, $index, $column){
										if($model->sales_order_status == "SUB")
										  { 
											return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['viewsalesorder', 'id' => $model->id])
													. Html::a(' '). Html::a('<span class="glyphicon glyphicon-asterisk"></span>',['create', 'id' => $model->id]);
    
										  }
										},
					 ],
	
        ],
    ]); ?>

</div>
