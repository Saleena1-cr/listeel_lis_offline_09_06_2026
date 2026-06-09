<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesClosingDenomination */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="sales-closing-denomination-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'amount')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'closed_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'closing_date')->textInput() ?>

    <?= $form->field($model, 'handover_to')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'remark')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'accepted_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'accepted_time')->textInput() ?>

    <?= $form->field($model, 'escalated_to_accounts_time')->textInput() ?>

    <?= $form->field($model, 'accounts_approved_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'accounts_approved_time')->textInput() ?>

    <?= $form->field($model, 'created_by')->textInput() ?>

    <?= $form->field($model, 'created_date')->textInput() ?>

    <?= $form->field($model, 'record_status')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
