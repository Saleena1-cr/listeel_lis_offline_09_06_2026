<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\stock\models\PurchaseOrder */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="purchase-order-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'financial_year_id')->textInput() ?>

    <?= $form->field($model, 'purchase_order_no')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'purchase_order_date')->textInput() ?>

    <?= $form->field($model, 'purchase_order_status')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'purchase_order_expected_date')->textInput() ?>

    <?= $form->field($model, 'purchase_order_amount')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'purchase_order_balance_amt')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'supplier_id')->textInput() ?>

    <?= $form->field($model, 'purchase_order_updated_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'purchase_order_updated_on')->textInput() ?>

    <?= $form->field($model, 'purchase_order_update_ops')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'purchase_order_remarks')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
