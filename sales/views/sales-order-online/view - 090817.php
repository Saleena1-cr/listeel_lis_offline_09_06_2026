<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesOrderOnline */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Sales Order Onlines', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sales-order-online-view">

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
	<div class='col-md-6'>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'client_id',
            'date',
            'description',
            'created_by',
            'updated_by',
            'status',
            's_date',
            'e_date',
        ],
    ]) ?>
	</div>
	
	<div class='col-md-6'>
<?php
		foreach ( $salesItem as $sales ) {
?>
		<table class='table table-bordered table-striped'>
			<tr>
				<th>product id</th>
				<td><?= $sales->product_id ?></td>
			</tr>
			
			<tr>
				<th>price</th>
				<td><?= $sales->price ?></td>
			</tr>
			
			<tr>
				<th>amount</th>
				<td><?= $sales->amount ?></td>
			</tr>
			
			<tr>
				<th>quantity</th>
				<td><?= $sales->quantity ?></td>
			</tr>
		</table>
<?php	
		}
?>
	</div>
	

</div>
