<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\setup\models\TruckType;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\TruckSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Trucks';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="truck-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Truck', ['create'], ['class' => 'btn btn-success', 'data-toggle' => 'modal', 'data-target' => '#create']) ?>
    </p>

	<!-- Modal -->
	<div class="modal fade" id="create" tabindex="-1" role="dialog" aria-labelledby="create">
	  <div class="modal-dialog modal-md" role="document">
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			<h4 class="modal-title" id="myModalLabel">Modal title</h4>
		  </div>
		  <div class="modal-body">
			...
		  </div>
		  <div class="modal-footer">
			<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			<button type="button" class="btn btn-primary">Save changes</button>
		  </div>
		</div>
	  </div>
	</div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'truck_id',
            'registration_no',
            //'body_type',
			[
				'attribute' => 'body_type',
				'value' => function($model) {
					return $model->bodyType->type;
				},
				'filter'=>ArrayHelper::map(TruckType::find()->where(['status' => '1'])->asArray()->all(), 'id', 'type'),
			],
            'engine_no',
            [
            	'attribute' => 'fuel_type',
            	'value' => function($model){
            		return $model->fuel_type == 'petrol'? 'Petrol':'Diesel';
            	},
            	'filter' => ['petrol' => 'Petrol', 'diesel' => 'Diesel'],
            ],
            // 'chassis_no',
           // 'status',
			[
				'attribute' => 'status',
				'value' => function($model) {
					return $model->status == '1'? 'Active':'Inactive';
				},
				'filter'=> ['1' => 'Active', '0' => 'Inactive'],
			],
            // 'created_by',
            // 'created_date',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
