<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\deposit\models\Deposit */

//$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Deposits', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="deposit-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
		<?= Html::a('Go Back', ['index'], ['class' => 'btn btn-primary']) ?>
        <?php //echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php /* echo Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ])  */?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            //'id',
            //'c_ledger_id',
            //'d_ledger_id',
            'amount',
            [
				'attribute'=>'created_by',
				'value'=>$model->created_by?$model->createdUser->username:" ",
			],
            //'created_date',
			[
				'attribute'=>'created_date',
				'value'=>$model->created_date?$model->created_date:" ",
			],
            //'updated_by',
			[
				'attribute'=>'updated_by',
				'value'=>$model->updated_by?$model->createdUser->username:" ",
			],
			[
				'attribute'=>'updated_date',
				'value'=>$model->updated_date?$model->updated_date:" ",
			],
            //'updated_date',
            //'approved_by',
			[
				'attribute'=>'approved_by',
				'value'=>$model->approved_by?$model->approvedUser->username:" ",
			],
            //'approved_date',
			[
				'attribute'=>'approved_date',
				'value'=>$model->approved_date?$model->approved_date:" ",
			],
            'status',
			'remark',
        ],
    ]) ?>

</div>
