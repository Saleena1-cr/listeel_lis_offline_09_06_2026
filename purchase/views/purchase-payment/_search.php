<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\PurchasePaymentSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="purchase-payment-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'purchase_invoice_id') ?>

    <?= $form->field($model, 'financial_year_id') ?>

    <?= $form->field($model, 'purchase_payment_mode') ?>

    <?= $form->field($model, 'purchase_payment_date') ?>

    <?php // echo $form->field($model, 'purchase_payment_amt') ?>

    <?php // echo $form->field($model, 'purchase_payment_balance') ?>

    <?php // echo $form->field($model, 'purchase_payment_updated_by') ?>

    <?php // echo $form->field($model, 'purchase_payment_updated_on') ?>

    <?php // echo $form->field($model, 'purchase_payment_update_ops') ?>

    <?php // echo $form->field($model, 'purchase_payment_remarks') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
