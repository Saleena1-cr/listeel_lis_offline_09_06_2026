<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\ExtraTimeRequest */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="extra-time-request-form">

    <?php $form = ActiveForm::begin(); ?>

    <!-- <?//= $form->field($model, 'user_id')->textInput() ?> -->

    <?= $form->field($model, 'remark')->textarea(['rows' => 2, 'maxlength' => 255, 'placeholder' => 'Enter Reason here...']) ?>

    <!-- <?//= $form->field($model, 'status')->textInput(['maxlength' => true]) ?> -->

    <?= $form->field($model, 'extra_time')->dropdownList( ['1' => '1 hour','2' => '2 hours','3' => '3 hours','4' => '4 hours','5' => '5 hours','6' => '6 hours','7' => '7 hours','8' => '8 hours','9' => '9 hours','10' => '10 hours'],
    ['prompt'=>'Select'])->label('Extra Time (in Hours)') ?>

    <!-- <?= $form->field($model, 'created_on')->textInput() ?> -->

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
