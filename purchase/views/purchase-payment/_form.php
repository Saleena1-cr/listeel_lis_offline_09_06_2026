<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\PurchasePayment */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="purchase-payment-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'purchase_invoice_id')->textInput() ?>

    <?= $form->field($model, 'financial_year_id')->textInput() ?>

    <?= $form->field($model, 'purchase_payment_mode')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'purchase_payment_date')->textInput() ?>

    <?= $form->field($model, 'purchase_payment_amt')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'purchase_payment_balance')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'purchase_payment_updated_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'purchase_payment_updated_on')->textInput() ?>

    <?= $form->field($model, 'purchase_payment_update_ops')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'purchase_payment_remarks')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
