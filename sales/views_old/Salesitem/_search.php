<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesitemSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salesitem-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'sales_item_id') ?>

    <?= $form->field($model, 'sales_order_id') ?>

    <?= $form->field($model, 'item_id') ?>

    <?= $form->field($model, 'sales_item_uom') ?>

    <?= $form->field($model, 'sales_item_qty') ?>

    <?php // echo $form->field($model, 'sales_item_price') ?>

    <?php // echo $form->field($model, 'discount_type') ?>

    <?php // echo $form->field($model, 'sales_item_discount_value') ?>

    <?php // echo $form->field($model, 'sales_item_updated_by') ?>

    <?php // echo $form->field($model, 'sales_item_updated_on') ?>

    <?php // echo $form->field($model, 'sales_item_update_ops') ?>

    <?php // echo $form->field($model, 'sales_item_tax') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
