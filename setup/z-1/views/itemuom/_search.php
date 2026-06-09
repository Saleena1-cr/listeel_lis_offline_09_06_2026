<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\ItemuomSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="itemuom-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'item_id') ?>

    <?= $form->field($model, 'uom_id') ?>

    <?= $form->field($model, 'item_reorder_qty') ?>

    <?= $form->field($model, 'item_sales_price') ?>

    <?php // echo $form->field($model, 'item_show_price') ?>

    <?php // echo $form->field($model, 'item_cost_price') ?>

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
