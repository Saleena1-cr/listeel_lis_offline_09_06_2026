<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Driver */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Drivers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="driver-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
		<?= Html::a('Update Password', ['update-password', 'id' => $model->id], ['class' => 'btn btn-primary', 'data-toggle' => 'modal', 'data-target' => '#create']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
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

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'driver_id',
            'driver_name',
            'driver_address',
            'mobile_no',
			'auth_key',
            //'password',
            //'status',
			[
				'label' => 'Status',
				'value' => $model->status == '1'? 'Active':'Inactive', 
			],
        ],
    ]) ?>

</div>
