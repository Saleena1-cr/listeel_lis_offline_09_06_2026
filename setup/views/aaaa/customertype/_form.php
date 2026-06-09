<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\CustomerType */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="customer-type-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'id')->textInput() ?>

    <?= $form->field($model, 'customer_type_active_status')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'customer_type_code')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'customer_type_desc')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'customer_type_updated_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'customer_type_updated_on')->textInput() ?>

    <?= $form->field($model, 'customer_type_update_ops')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'customer_type_remarks')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
