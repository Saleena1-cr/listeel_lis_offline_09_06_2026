<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\OnlineStatus */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="online-status-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'status_name')->textInput(['maxlength' => true]) ?>
	
	<?= $form->field($model, 'status')->dropDownList(['' => 'Select','Y'=>'Active','N'=>'Inactive']) ?>
    <?php // $form->field($model, 'created_by')->textInput() ?>

    <?php // $form->field($model, 'created_date')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
