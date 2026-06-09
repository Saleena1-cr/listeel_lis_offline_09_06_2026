<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\MistryPoint */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mistry-point-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'mistry_id')->textInput() ?>

    <?= $form->field($model, 'client_details_project_id')->textInput() ?>

    <?= $form->field($model, 'sales_order_id')->textInput() ?>

    <?= $form->field($model, 'point')->textInput() ?>

    <?= $form->field($model, 'original_point')->textInput() ?>

    <?= $form->field($model, 'approval')->dropDownList([ 'Pending' => 'Pending', 'Approved' => 'Approved', 'Cancelled' => 'Cancelled', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'approval_taken_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'approval_taken_date')->textInput() ?>

    <?= $form->field($model, 'redeemed')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'redeemed_date')->textInput() ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'updated_at')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
