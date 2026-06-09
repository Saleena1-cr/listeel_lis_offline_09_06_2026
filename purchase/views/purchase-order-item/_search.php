<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\PurchaseOrderItemSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="purchase-order-item-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'purchase_order_id') ?>

    <?= $form->field($model, 'item_id') ?>

    <?= $form->field($model, 'purchase_order_item_uom') ?>

    <?= $form->field($model, 'purchase_order_item_qty') ?>

    <?php // echo $form->field($model, 'purchase_order_item_rate') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
