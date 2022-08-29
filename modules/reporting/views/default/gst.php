<?php

use yii\helpers\Html;
use dosamigos\datepicker\DateRangePicker;

$this->title = 'GST Report';

$sl = 1;
$gt_sp = $gt_price = 0;
$gt_tax = [];

$columns = ['real_sales_price'=>'Real Sales Price', 'sales_item_cost_price'=>'Item Cost Price', 'sales_item_discount_price'=>'Item Selling Price'];
?>

<h3><?= $this->title ?> | <?= date('d-M-Y', strtotime($s)) ?> - <?= date('d-M-Y', strtotime($e)) ?></h3>

<?php if(!$pdf) { ?>
<?= Html::beginForm(['gst'], 'GET') ?>
<div class="row">
	<div class="col-md-3">
		<label>Date Range</label>
		<?= DateRangePicker::widget([
		    'name' => 's',
		    'value' => date('d-M-Y', strtotime($s)),
		    'nameTo' => 'e',
		    'valueTo' => date('d-M-Y', strtotime($e)),
		    'clientOptions' => [
		        'autoclose' => true,
		        'format' => 'dd-M-yyyy'
		    ]
		]);?>
	</div>
	<div class="col-md-3">
		<label>Calculate Tax On</label>
		<?= Html::dropDownList('col', $col, $columns, ['class'=>'form-control']) ?>
	</div>
	<div class="col-md-1">
		<?= Html::submitButton('Submit', ['class'=>'btn btn-primary btn-sm', 'style'=>'margin-top: 24px;']) ?>
	</div>
	<div class="col-md-2 text-center">
		<?= Html::a('Export to Excel', Yii::$app->request->url.'&excel=1', ['class'=>'btn btn-info btn-sm', 'style'=>'margin-top: 24px;']) ?>
	</div>
	<div class="col-md-2">
		<?= Html::a('Print to PDF', Yii::$app->request->url.'&pdf=1', ['class'=>'btn btn-default btn-sm', 'style'=>'margin-top: 24px;', 'target'=>'_blank']) ?>
	</div>
</div>
<?= Html::endForm() ?>
<hr>
<?php } ?>

<p>Total <?= count($data) ?> sales orders</p>

<table class="table table-bordered table-condensed">
	<thead>
		<tr>
			<th>#</th>
			<th>Sales Order No</th>
			<th>Sales Items</th>
			<th>Qty</th>
			<th class="<?= $showsp?'':'hidden' ?>">Selling Price<div class="small-label">With Tax</div></th>
			<th class="<?= $showsp?'':'hidden' ?>">Total S.P</th>
			<th>Real Selling Price<div class="small-label">For Tax Calculation</div></th>
			<th>Total Real S.P</th>
			<th>Tax Applicable</th>
			<th>Tax Total</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach($data as $sales_order_no => $sales) { ?>
			<?php
			$st_sp = $st_price = 0;
			$st_tax = [];
			?>
			<tr>
				<td rowspan="<?= $sales['tax_rows'] ?>"><?= $sl++ ?></td>
				<?php // $tax_count = count($item['tax']) ?>
				<td rowspan="<?= $sales['tax_rows'] ?>"><?= $sales_order_no.'<div class="text-muted">'.$sales['created_date'].'</div>' ?></td>
				<?php foreach($sales['items'] as $i => $item) { ?>
					<?php
					$st_sp+= $item['sp']*$item['sales_item_qty'];
					$st_price+= $item['real_sales_price']*$item['sales_item_qty'];
					if($i>0)
						echo '<tr>';
					?>
						<?php $tax_count = count($item['tax']) ?>
						<td rowspan="<?= $tax_count ?>"><?= $item['item'] ?></td>
						<td rowspan="<?= $tax_count ?>"><?= $item['sales_item_qty'].' '.$item['uom'] ?></td>
						<td class="text-right <?= $showsp?'':'hidden' ?>" rowspan="<?= $tax_count ?>">&#8377;<?= $item['sp'] ?></td>
						<td class="text-right <?= $showsp?'':'hidden' ?>" rowspan="<?= $tax_count ?>">&#8377;<?= $item['sp']*$item['sales_item_qty'] ?></td>
						<td class="text-right" rowspan="<?= $tax_count ?>">&#8377;<?= $item['real_sales_price'] ?></td>
						<td class="text-right" rowspan="<?= $tax_count ?>">&#8377;<?= $item['real_sales_price']*$item['sales_item_qty'] ?></td>
						<?php $j = 0; ?>
						<?php foreach($item['tax'] as $tax => $amt) { ?>
							<?php
							$st_tax[$tax] = isset($st_tax[$tax]) ? $st_tax[$tax] + $amt : $amt;
							if($j++>0)
								echo '<tr>';
							?>
								<td><?= $tax ?></td>
								<td class="text-right">&#8377;<?= $amt ?></td>
							</tr>
						<?php } ?>
				<?php } ?>

			<?php $tax_types_count = count($st_tax)+1 ?>
			<tr class="sub-total">
				<td rowspan="<?= $tax_types_count ?>" class="text-right" colspan="5">SUB-TOTAL</td>
				<td rowspan="<?= $tax_types_count ?>" class="text-right <?= $showsp?'':'hidden' ?>">&#8377;<?= $st_sp ?></td>
				<?php
				$k = 0;
				if($showsp)
					echo '<td rowspan="'.$tax_types_count.'"></td>';
				?>
				<td rowspan="<?= $tax_types_count ?>" class="text-right">&#8377;<?= $st_price ?></td>
				<?php foreach($st_tax as $tax => $s_t) { ?>
					<?php
					if($k++>0)
						echo '<tr class="sub-total">';
					?>
						<td><?= $tax ?></td>
						<td class="text-right">&#8377;<?= $s_t ?></td>
					</tr>
				<?php } ?>
				<tr class="sub-total">
					<td><b>TOTAL TAX</b></td>
					<td class="text-right"><b>&#8377;<?= array_sum($st_tax) ?></b></td>
				</tr>
			<?php
			$gt_sp+= $st_sp;
			$gt_price+= $st_price;
			foreach($st_tax as $tax => $s_t) {
				$gt_tax[$tax] = isset($gt_tax[$tax]) ? $gt_tax[$tax] + $s_t : $s_t;
			}
			?>
		<?php } ?>
		<tr>
			<td colspan="<?= $showsp?'10':'8' ?>" style="font-size: 4px;">&nbsp;</td>
		</tr>
	</tbody>

	<?php $tax_types_count = count($gt_tax)+1 ?>
	<tfooter>
		<tr class="grand-total">
			<th rowspan="<?= $tax_types_count ?>" class="text-right" colspan="5">GRAND TOTAL</th>
			<th rowspan="<?= $tax_types_count ?>" class="text-right <?= $showsp?'':'hidden' ?>">&#8377;<?= $gt_sp ?></th>
			<?php
			$k = 0;
			if($showsp)
				echo '<th rowspan="'.$tax_types_count.'"></th>';
			?>
			<th rowspan="<?= $tax_types_count ?>" class="text-right">&#8377;<?= $gt_price ?></th>
			<?php foreach($gt_tax as $tax => $g_t) { ?>
				<?php
				if($k++>0)
					echo '<tr class="grand-total">';
				?>
					<th><?= $tax ?></th>
					<th class="text-right">&#8377;<?= $g_t ?></th>					
				</tr>
			<?php } ?>
			<tr class="grand-total">
				<th>TOTAL TAX</th>
				<th class="text-right">&#8377;<?= array_sum($gt_tax) ?></th>
			</tr>
	</tfooter>
</table>

<style type="text/css">
table {
	width: 100%;
	border-collapse: collapse;
}
.small-label {
	font-size: 10px;
	color: #7f7783;
	font-weight: normal;
}
table td, table th {
	font-size: 11px;
	text-align: center;
	vertical-align: middle !important;
}
.sub-total td {
	background-color: #e8f5e9;
	color: #424242;
}
.grand-total th {
	background-color: #c8e6c9;
	font-size: 14px;
	color: #424242 !important;
}
.hidden {
	display: none;
}
</style>

<?php
if($pdf)
$this->registerJs(<<<JS
window.print();
JS
);
