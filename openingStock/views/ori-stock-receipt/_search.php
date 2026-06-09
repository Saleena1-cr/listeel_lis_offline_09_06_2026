<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\openingStock\models\StockReceiptSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="stock-receipt-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'financial_year') ?>

    <?= $form->field($model, 'stock_receipt_status') ?>

    <?= $form->field($model, 'stock_receipt_no') ?>

    <?= $form->field($model, 'purchase_order_id') ?>

    <?php // echo $form->field($model, 'stock_receipt_truck_no') ?>

    <?php // echo $form->field($model, 'branch_id') ?>

    <?php // echo $form->field($model, 'stock_receipt_updated_by') ?>

    <?php // echo $form->field($model, 'stock_receipt_updated_on') ?>

    <?php // echo $form->field($model, 'stock_receipt_update_ops') ?>

    <?php // echo $form->field($model, 'stock_receipt_remarks') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
