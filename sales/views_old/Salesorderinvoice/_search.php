<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesorderinvoiceSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salesorderinvoice-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'sales_order_invoice_id') ?>

    <?= $form->field($model, 'sales_order_id') ?>

    <?= $form->field($model, 'account_no') ?>

    <?= $form->field($model, 'sales_order_invoice_amount') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
