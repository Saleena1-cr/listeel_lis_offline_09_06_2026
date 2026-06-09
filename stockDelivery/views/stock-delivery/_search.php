<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\stockDelivery\models\StockDeliverySearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="stock-delivery-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'financial_year_id') ?>
    
    <?= $form->field($model, 'stock_delivery_status') ?>

    <?= $form->field($model, 'sales_order_id') ?>

    <?= $form->field($model, 'delivery_truck_no') ?>

    <?= $form->field($model, 'branch_id') ?>

    <?php // echo $form->field($model, 'stock_delivery_updated_by') ?>

    <?php // echo $form->field($model, 'stock_delivery_updated_on') ?>

    <?php // echo $form->field($model, 'stock_delivery_update_ops') ?>

    <?php // echo $form->field($model, 'stock_delivery_remarks') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
