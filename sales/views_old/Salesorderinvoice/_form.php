<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesorderinvoice */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salesorderinvoice-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'sales_order_invoice_id')->textInput() ?>

    <?= $form->field($model, 'sales_order_id')->textInput() ?>

    <?= $form->field($model, 'account_no')->textInput() ?>

    <?= $form->field($model, 'sales_order_invoice_amount')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
