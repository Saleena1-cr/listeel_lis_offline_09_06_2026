<?php

use dosamigos\datepicker\DatePicker;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use app\modules\distribution\models\StockDistribution;
use app\modules\openingStock\models\StockReceipt;
use app\modules\stockDelivery\models\StockDelivery;
use app\modules\stockDelivery\models\SalesOrder;

$this->title = 'Stock Transactions';

$stock_dist = ArrayHelper::map(StockDistribution::find()->asArray()->select('id, distribution_no')->all(), 'id', 'distribution_no');
$stock_receipt = ArrayHelper::map(StockReceipt::find()->asArray()->select('id, stock_receipt_no')->all(), 'id', 'stock_receipt_no');
$stock_del = ArrayHelper::map(StockDelivery::find()->asArray()->select('id, sales_order_id')->all(), 'id', 'sales_order_id');
$sales_orders = ArrayHelper::map(SalesOrder::find()->asArray()->select('id, sales_order_no')->all(), 'id', 'sales_order_no');

$sdist = $srct = $sdel = $audit_minus = $audit_plus = 0;
?>
<h4><?= $this->title ?></h4>
<?= Html::beginForm(['check'], 'GET') ?>

<div class="row">
	<div class="col-md-3">
		<?= DatePicker::widget([
		    'name' => 'd',
		    'value' => $d,
		    'clientOptions' => [
		        'autoclose' => true,
		        'format' => 'yyyy-mm-dd'
		    ]
		]);?>
	</div>
	<div class="col-md-3">
		<?= Html::dropDownList('i', $i, $items, ['id'=>'select2', 'class'=>'form-control', 'required'=>true]) ?>
	</div>
	<div class="col-md-2">
		<?= Html::submitButton('Filter', ['class'=>'btn btn-primary']) ?>
	</div>
</div>

<?= Html::endForm() ?>
<br>
<table class="table table-bordered">
	<tr>
		<th style="width: 25%;">DISRIBUTION</th>
		<th style="width: 25%;">RECEIPT</th>
		<th style="width: 25%;">DELIVERY</th>
		<th style="width: 25%;">AUDIT</th>
	</tr>
	<tr>
		<td>
			<?php foreach ($stockDist as $value) { ?>
				<div><?= isset($stock_dist[$value['stock_distribution_id']]) ? $stock_dist[$value['stock_distribution_id']] : $value['stock_distribution_id'] ?></div>
				<div><?= isset($items[$value['item_id']]) ? $items[$value['item_id']] : $value['item_id'] ?></div>
				<div>Qty: <?= $value['def_qty'] ?></div>
				<hr>
				<?php $sdist+= $value['def_qty'] ?>
			<?php } ?>
		</td>
		<td>
			<?php foreach ($stockRect as $value) { ?>
				<div><?= isset($stock_receipt[$value['stock_receipt_id']]) ? $stock_receipt[$value['stock_receipt_id']] : $value['stock_receipt_id'] ?></div>
				<div><?= isset($warehouses[$value['warehouse_id']]) ? $warehouses[$value['warehouse_id']] : $value['item_id'] ?></div>
				<div><?= isset($items[$value['item_id']]) ? $items[$value['item_id']] : $value['item_id'] ?></div>
				<div>Qty: <?= $value['def_item_qty'] ?></div>
				<hr>
				<?php $srct+= $value['def_item_qty'] ?>
			<?php } ?>
		</td>
		<td>
			<?php foreach ($stockDel as $value) { ?>
				<div><?= isset($sales_orders[$stock_del[$value['stock_delivery_id']]]) ? $sales_orders[$stock_del[$value['stock_delivery_id']]] : $value['stock_delivery_id'] ?></div>
				<div><?= isset($warehouses[$value['warehouse_id']]) ? $warehouses[$value['warehouse_id']] : $value['item_id'] ?></div>
				<div><?= isset($items[$value['item_id']]) ? $items[$value['item_id']] : $value['item_id'] ?></div>
				<div>Qty: <?= $value['item_qty'] ?></div>
				<hr>
				<?php $sdel+= $value['item_qty'] ?>
			<?php } ?>
		</td>
		<td>
			<?php foreach ($stockAudit as $value) { ?>
				<div><?= isset($warehouses[$value['warehouse_id']]) ? $warehouses[$value['warehouse_id']] : $value['item_id'] ?></div>
				<div><?= isset($items[$value['item_id']]) ? $items[$value['item_id']] : $value['item_id'] ?></div>
				<div>Qty: <?= $value['quantity_added'] ?></div>
				<hr>
				<?php
				if($value['quantity_added'] < 0)
					$audit_minus+= ($value['quantity_added']*-1);
				else
					$audit_plus+= $value['quantity_added'];
				?>
			<?php } ?>
		</td>
	</tr>
	<tr>
		<th><?= $sdist ?></th>
		<th><?= $srct ?></th>
		<th><?= $sdel ?></th>
		<th><?= 'Minus: '.$audit_minus.', Plus: '.$audit_plus ?></th>
	</tr>
</table>

<style type="text/css">
.select2-container .select2-selection--single {
	height: 34px;
}
</style>

<?php
$this->registerJs(<<<JS
$("#select2").select2();
JS
);
