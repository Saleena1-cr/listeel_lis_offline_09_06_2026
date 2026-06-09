<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesorderSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salesorder-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'sales_order_id') ?>

    <?= $form->field($model, 'financial_year_id') ?>

    <?= $form->field($model, 'branch_id') ?>

    <?= $form->field($model, 'sales_order_no') ?>

    <?= $form->field($model, 'sales_order_status') ?>

    <?php // echo $form->field($model, 'customer_id') ?>

    <?php // echo $form->field($model, 'sales_order_show_tax') ?>

    <?php // echo $form->field($model, 'sales_order_transport_charge') ?>

    <?php // echo $form->field($model, 'sales_order_discount_amt') ?>

    <?php // echo $form->field($model, 'sales_order_net_total') ?>

    <?php // echo $form->field($model, 'sales_order_net_balance') ?>

    <?php // echo $form->field($model, 'sales_order_updated_by') ?>

    <?php // echo $form->field($model, 'sales_order_updated_on') ?>

    <?php // echo $form->field($model, 'sales_order_update_ops') ?>

    <?php // echo $form->field($model, 'sales_order_remarks') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
