<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\PurchaseOrderSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="purchase-order-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'financial_year_id') ?>

    <?= $form->field($model, 'purchase_order_no') ?>

    <?= $form->field($model, 'purchase_order_date') ?>

    <?= $form->field($model, 'purchase_order_status') ?>

    <?php // echo $form->field($model, 'purchase_order_expected_date') ?>

    <?php // echo $form->field($model, 'purchase_order_amount') ?>

    <?php // echo $form->field($model, 'purchase_order_balance_amt') ?>

    <?php // echo $form->field($model, 'supplier_id') ?>

    <?php // echo $form->field($model, 'purchase_order_updated_by') ?>

    <?php // echo $form->field($model, 'purchase_order_updated_on') ?>

    <?php // echo $form->field($model, 'purchase_order_update_ops') ?>

    <?php // echo $form->field($model, 'purchase_order_remarks') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
