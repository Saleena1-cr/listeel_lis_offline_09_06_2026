<?php

use yii\helpers\Html;

?>
<br><br><br>
<h4 class="text-center">
	Would you like to create <b>LABOUR</b> for this Stock Receipt?
</h4>
<br><br>
<div class="row">
	<div class="col-sm-6 text-center">
		<?= Html::a('CREATE LABOUR', ['/stock/stock-receipt/create-job', 'id'=>$id], ['class'=>'btn btn-primary']) ?>
	</div>
	<div class="col-sm-6 text-center">
		<?= Html::a('DO NOT CREATE', ['/stock/stock-receipt/nolabour', 'id'=>$id], ['class'=>'btn btn-default']) ?>
	</div>
</div>
<br><br><br>
