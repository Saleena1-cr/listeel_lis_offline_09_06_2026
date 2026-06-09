<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\TaxSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tax-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'tax_code') ?>

    <?= $form->field($model, 'tax_active_status') ?>

    <?= $form->field($model, 'tax_desc') ?>

    <?= $form->field($model, 'tax_updated_by') ?>

    <?php // echo $form->field($model, 'tax_updated_on') ?>

    <?php // echo $form->field($model, 'tax_update_ops') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
