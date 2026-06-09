<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\setup\models\Truck;
use app\modules\setup\models\Driver;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\TruckAssignSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Truck Assigns';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="truck-assign-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Truck Assign', ['create'], ['class' => 'btn btn-success', 'data-toggle' => 'modal', 'data-target' => '#create']) ?>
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
			[
				'attribute' => 'truck_id',
				'value' => function($model) {
					return $model->truck->registration_no;
				},
				'filter'=>ArrayHelper::map(Truck::find()->where(['status' => '1'])->asArray()->all(), 'id', 'registration_no'),
			],
			/* [
				'attribute' => 'registration',
				 'value' => function($model) {
					return $model->registration;
				} 
			], */
            //'truck',
            //'driver_id',
			[
				'attribute' => 'driver_id',
				'value' => function($model) {
					return $model->driver->driver_name;
				},
				'filter'=>ArrayHelper::map(Driver::find()->where(['status' => '1'])->asArray()->all(), 'id', 'driver_name'),
			],
           // 'status',
			[
				'attribute' => 'status',
				'value' => function($model) {
					return $model->status == '1'? 'Active':'Inactive';
				},
				'filter' => ['1' => 'Active', '0' => 'Inactive'],
			],
            'created_date',
            // 'created_by',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
