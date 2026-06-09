<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\MistryPointSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mistry-point-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'mistry_id') ?>

    <?= $form->field($model, 'client_details_project_id') ?>

    <?= $form->field($model, 'sales_order_id') ?>

    <?= $form->field($model, 'point') ?>

    <?php // echo $form->field($model, 'original_point') ?>

    <?php // echo $form->field($model, 'approval') ?>

    <?php // echo $form->field($model, 'approval_taken_by') ?>

    <?php // echo $form->field($model, 'approval_taken_date') ?>

    <?php // echo $form->field($model, 'redeemed') ?>

    <?php // echo $form->field($model, 'redeemed_date') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
