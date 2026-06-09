<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use dosamigos\datepicker\DatePicker;
?>

<div class="mistry-lottery-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'placeholder' => 'Eg... Gold Lottery']) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'ticket_cost_point')->textInput(['placeholder' => 'Eg... 100 '])->label('Ticket Cost in Point') ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'amount')->textInput(['maxlength' => true, 'placeholder' => 'Eg... 1000']) ?>
        </div>
        
    </div>
    <div class="row">
        <div class="col-md-3">
            <?= $form->field($model, 'start_date')->widget(
                DatePicker::className(), [
                    'template' => '{addon}{input}',
                    'clientOptions' => [
                        'autoclose' => true,
                        'format' => 'dd-mm-yyyy'
                    ]
            ]);?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'end_date')->widget(
                DatePicker::className(), [
                    'template' => '{addon}{input}',
                    'clientOptions' => [
                        'autoclose' => true,
                        'format' => 'dd-mm-yyyy'
                    ]
            ]);?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'next_lottery_date')->widget(
                DatePicker::className(), [
                    'template' => '{addon}{input}',
                    'clientOptions' => [
                        'autoclose' => true,
                        'format' => 'dd-mm-yyyy'
                    ]
            ]);?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-9">
            <?= $form->field($model, 'description')->textarea(['rows' => 2]) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'status')->dropDownList(['1' => 'Active', '0' => 'Inactive']) ?>
        </div>
    </div>

    <div class="form-group text-center">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
