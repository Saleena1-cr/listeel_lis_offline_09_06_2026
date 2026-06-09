<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalespaymentSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salespayment-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'sales_payment_id') ?>

    <?= $form->field($model, 'sales_order_id') ?>

    <?= $form->field($model, 'sales_payment_mode') ?>

    <?= $form->field($model, 'sales_payment_date') ?>

    <?= $form->field($model, 'sales_payment_amt') ?>

    <?php // echo $form->field($model, 'sales_payment_balance') ?>

    <?php // echo $form->field($model, 'sales_payment_updated_by') ?>

    <?php // echo $form->field($model, 'sales_payment_updated_on') ?>

    <?php // echo $form->field($model, 'sales_payment_update_ops') ?>

    <?php // echo $form->field($model, 'sales_payment_remarks') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
