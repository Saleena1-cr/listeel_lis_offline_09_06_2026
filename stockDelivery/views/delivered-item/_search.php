<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\stockDelivery\models\DeliveredItemSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="delivered-item-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'stock_delivery_id') ?>

    <?= $form->field($model, 'item_id') ?>

    <?= $form->field($model, 'warehouse_id') ?>

    <?= $form->field($model, 'item_uom') ?>

    <?php // echo $form->field($model, 'item_qty') ?>

    <?php // echo $form->field($model, 'delivered_item_updated_by') ?>

    <?php // echo $form->field($model, 'delivered_item_updated_on') ?>

    <?php // echo $form->field($model, 'delivered_item_update_ops') ?>

    <?php // echo $form->field($model, 'alt_item_uom') ?>

    <?php // echo $form->field($model, 'alt_item_qty') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
