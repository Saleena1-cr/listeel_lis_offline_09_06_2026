<?php

use yii\helpers\Html;

?>
<br><br><br>
<h4 class="text-center">
	Would you like to create <b>LABOUR</b> for this Sales Order?
</h4>
<br><br>
<div class="row">
	<div class="col-sm-6 text-center">
		<?= Html::a('CREATE LABOUR', ['/sales/salesorder/create-job', 'sales_order_no'=>$sales_order_no], ['class'=>'btn btn-primary']) ?>
	</div>
	<div class="col-sm-6 text-center">
		<?= Html::a('DO NOT CREATE', ['/sales/salesorder/nolabour', 'sales_order_no'=>$sales_order_no], ['class'=>'btn btn-default']) ?>
	</div>
</div>
<br><br><br>