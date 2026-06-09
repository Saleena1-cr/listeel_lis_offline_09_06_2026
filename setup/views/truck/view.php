<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Truck */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Trucks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="truck-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'truck_id',
            'registration_no',
            'body_type',
            'engine_no',
            'chassis_no',
            //'status',
            [
                'label' => 'fuel_type',
                'value' => $model->fuel_type == 'petrol'? 'Petrol':'Diesel', 
            ],
			[
				'label' => 'Status',
				'value' => $model->status == '1'? 'Active':'Inactive', 
			],
            //'created_by',
			[
				'label' => 'Created By',
				'value' => $model->username,
			],
            'created_date',
        ],
    ]) ?>

</div>
