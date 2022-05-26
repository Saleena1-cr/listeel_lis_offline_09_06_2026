<?php
use yii\helpers\Html;

$this->title = 'Login As';
?>

<h2><?= $this->title ?></h2>
<br>

<div class="row">
	<div class="col-md-6">
		<table class="table table-striped table-condensed table-bordered">
			<tr>
				<td>Sl.</td>
				<td>Username</td>
				<td></td>
			</tr>
			<?php foreach($users as $sl => $user) { ?>
				<tr>
					<td><?= $sl+1 ?></td>
					<td><?= $user['username'] ?></td>
					<td><?= Html::a('Login As', ['login-as', 'user_id'=>$user['id']], ['class'=>'btn btn-primary btn-xs', 'data-method'=>'POST']) ?></td>
				</tr>
			<?php } ?>
		</table>
	</div>
</div>
