<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salespayment */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salespayment-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'sales_payment_id')->textInput() ?>

    <?= $form->field($model, 'sales_order_id')->textInput() ?>

    <?= $form->field($model, 'sales_payment_mode')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'sales_payment_date')->textInput() ?>

    <?= $form->field($model, 'sales_payment_amt')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'sales_payment_balance')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'sales_payment_updated_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'sales_payment_updated_on')->textInput() ?>

    <?= $form->field($model, 'sales_payment_update_ops')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'sales_payment_remarks')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
