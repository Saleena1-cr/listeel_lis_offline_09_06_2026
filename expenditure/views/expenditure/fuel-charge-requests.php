<?php
use app\modules\setup\models\Branch;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

$this->title = 'Pending Labour Charge Expenses';

$branch_list =ArrayHelper::map(Branch::find()->all(), 'id', 'branch_name');
?>

<h2><?= $this->title ?></h2>
<br>
<table class="table table-striped table-bordered">
	<tr>
		<th>Sl</th>
		<th>Branch</th>
		<th>Truck</th>
		<th>Amount</th>
		<th>Request Date</th>
		<th></th>
		<th></th>
	</tr>
	<?php foreach ($exp_requests as $key => $value) { ?>
		<tr>
			<td><?= $key+1 ?></td>
			<td><?= $branch_list[1] ?></td>
			<td><?= $value['truck_no'] ?></td>
			<td><?= $value['cash_grant'] ?></td>
			<td><?= date('jS M Y, h:i a', strtotime($value['created_date'])) ?></td>
			<td><?= Html::a('Create', ['create', 'id'=>$value['fuel_request_id'], 'type'=>'fuel'], ['class'=>'btn btn-primary']) ?></td>
			<td><?= Html::a('Reject', ['reject-fuel-request', 'id'=>$value['fuel_request_id']], ['class'=>'btn btn-danger', 'data-confirm'=>'Confirm REJECT?', 'data-method'=>'POST']) ?></td>
		</tr>
	<?php } ?>
</table>
