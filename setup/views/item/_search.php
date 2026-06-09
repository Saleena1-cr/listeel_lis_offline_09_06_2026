<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\ItemSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="item-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'item_code') ?>

    <?= $form->field($model, 'item_active_status') ?>

    <?= $form->field($model, 'item_desc') ?>

    <?= $form->field($model, 'item_manufacturer') ?>

    <?php // echo $form->field($model, 'supplier_id') ?>

    <?php // echo $form->field($model, 'item_brand') ?>

    <?php // echo $form->field($model, 'item_type_id') ?>

    <?php // echo $form->field($model, 'item_def_uom') ?>

    <?php // echo $form->field($model, 'item_is_packed') ?>

    <?php // echo $form->field($model, 'item_pcs_per_pack') ?>

    <?php // echo $form->field($model, 'item_taxable_ind') ?>

    <?php // echo $form->field($model, 'item_updated_by') ?>

    <?php // echo $form->field($model, 'item_updated_on') ?>

    <?php // echo $form->field($model, 'item_update_ops') ?>

    <?php // echo $form->field($model, 'item_remarks') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
