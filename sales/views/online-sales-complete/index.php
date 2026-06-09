<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\setup\models\Driver;
use app\modules\setup\models\Truck;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\OnlineSalesCompleteSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Online Sales Completes';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="online-sales-complete-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php // Html::a('Create Online Sales Complete', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

           // 'id',
            //'sales_order_id',
			[
				'attribute' => 'sales_order_id',
				'value' => function($model){
					return $model->salesOrder->sales_order_no;
				},
			],
            //'truck_id',
			[
				'attribute' => 'truck_id',
				'value' => function($model){
					return $model->truck->registration_no;
				},
				'filterType'=>GridView::FILTER_SELECT2,
				'filter'=>ArrayHelper::map(Truck::find()->where(['status' => '1'])->orderBy('id')->asArray()->all(), 'id', 'registration_no'),
				'filterWidgetOptions'=>[
					'pluginOptions'=>['allowClear'=>true],
				],
				'filterInputOptions'=>['placeholder'=>'Select Truck'],
				'width'=>'180px',
			],
			[
				'attribute' => 'driver_id',
				'value' => function($model){
					return $model->driver->driver_name;
				},
				'filterType'=>GridView::FILTER_SELECT2,
				'filter'=>ArrayHelper::map(Driver::find()->where(['status' => '1'])->orderBy('id')->asArray()->all(), 'id', 'driver_name'),
				'filterWidgetOptions'=>[
					'pluginOptions'=>['allowClear'=>true],
				],
				'filterInputOptions'=>['placeholder'=>'Select Driver'],
				//'width'=>'190px',
			],
            //'driver_id',
            'status',
            // 'remark',
            // 'created_by',
            'created_date',
            // 'updated_on',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
