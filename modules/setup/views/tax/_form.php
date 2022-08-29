<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Tax */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tax-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'tax_code')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'tax_active_status')->dropDownList(['y' => 'Yes', 'n' => 'No']); ?>

    <?= $form->field($model, 'tax_desc')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'tax_updated_by')->hiddenInput()->label(false); ?>

    <?= $form->field($model, 'tax_updated_on')->hiddenInput()->label(false); ?>

    <?= $form->field($model, 'tax_update_ops')->hiddenInput()->label(false); ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	<p>
        <?= Html::a('Go Back', ['index'], ['class' => 'btn btn-info']) ?>
    </p>

    <?php ActiveForm::end(); ?>
	
</div>
