<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\openingStock\models\StockReceipt */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="stock-receipt-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'financial_year')->textInput() ?>

    <?= $form->field($model, 'stock_receipt_status')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'stock_receipt_no')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'purchase_order_id')->textInput() ?>

    <?= $form->field($model, 'stock_receipt_truck_no')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'branch_id')->textInput() ?>

    <?= $form->field($model, 'stock_receipt_updated_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'stock_receipt_updated_on')->textInput() ?>

    <?= $form->field($model, 'stock_receipt_update_ops')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'stock_receipt_remarks')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
