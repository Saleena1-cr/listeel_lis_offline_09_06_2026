<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$statusList = ['1'=>'Active', '0'=>'Inactive'];

$model->record_status = $model->isNewRecord ? '1' : $model->record_status;

?>

<div class="sales-closing-type-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'record_status')->radioList($statusList) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
