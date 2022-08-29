<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Financialyear */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="financialyear-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'financial_year_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'financial_year_start_date')->textInput() ?>

    <?= $form->field($model, 'financial_year_end_date')->textInput() ?>

    <?=  $form->field($model, 'financial_year_updated_by')->hiddenInput()->label(false);  ?>
     
    <?=  $form->field($model, 'financial_year_updated_on')->hiddenInput()->label(false);  ?>
     
    <?=  $form->field($model, 'financial_year_update_ops')->hiddenInput()->label(false);  ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
