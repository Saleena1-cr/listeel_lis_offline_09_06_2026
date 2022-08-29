<?php

use dosamigos\datepicker\DatePicker;
use yii\helpers\Html;

$this->title = 'Stock Mismatch';
?>

<h4><?= $this->title ?></h4>

<?= Html::beginForm(['test'], 'GET') ?>

<div class="row">
	<div class="col-md-3">
		<?= DatePicker::widget([
		    'name' => 'date',
		    'value' => $date,
		    'clientOptions' => [
		        'autoclose' => true,
		        'format' => 'yyyy-mm-dd'
		    ]
		]);?>
	</div>
	<div class="col-md-3">
		<?= Html::dropDownList('item', $item, $items, ['id'=>'select2', 'class'=>'form-control', 'prompt'=>'All Items']) ?>
	</div>
	<div class="col-md-2">
		<?= Html::submitButton('Filter', ['class'=>'btn btn-primary']) ?>
	</div>
</div>

<?= Html::endForm() ?>

<br>

<?= $str ?>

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
