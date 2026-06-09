<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\SupplierSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="supplier-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'supplier_active_status') ?>

    <?= $form->field($model, 'supplier_code') ?>

    <?= $form->field($model, 'supplier_name') ?>

    <?= $form->field($model, 'supplier_type_id') ?>

    <?php // echo $form->field($model, 'supplier_address') ?>

    <?php // echo $form->field($model, 'supplier_contact') ?>

    <?php // echo $form->field($model, 'supplier_updated_by') ?>

    <?php // echo $form->field($model, 'supplier_updated_on') ?>

    <?php // echo $form->field($model, 'supplier_update_ops') ?>

    <?php // echo $form->field($model, 'supplier_remarks') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
