<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesClosingDenominationSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="sales-closing-denomination-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'amount') ?>

    <?= $form->field($model, 'closed_by') ?>

    <?= $form->field($model, 'closing_date') ?>

    <?= $form->field($model, 'handover_to') ?>

    <?php // echo $form->field($model, 'remark') ?>

    <?php // echo $form->field($model, 'status') ?>

    <?php // echo $form->field($model, 'accepted_by') ?>

    <?php // echo $form->field($model, 'accepted_time') ?>

    <?php // echo $form->field($model, 'escalated_to_accounts_time') ?>

    <?php // echo $form->field($model, 'accounts_approved_by') ?>

    <?php // echo $form->field($model, 'accounts_approved_time') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'created_date') ?>

    <?php // echo $form->field($model, 'record_status') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
