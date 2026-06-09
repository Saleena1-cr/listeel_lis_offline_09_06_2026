<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'closing_time')->textInput(['maxlength' => true])->label('Closing Time (hh:mm:ss 24 hr format)') ?>

<?= Html::submitButton('Update', ['class' => 'btn btn-primary']) ?>

<?php ActiveForm::end(); ?>
