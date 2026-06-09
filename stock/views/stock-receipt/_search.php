<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\stock\models\PurchaseOrderSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="purchase-order-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>


    <?php //$form->field($model, 'purchase_order_no') ?>

    <?php //$form->field($model, 'purchase_order_date') ?>

    <?php  //$form->field($model, 'purchase_order_status') ?>

    <?php // echo $form->field($model, 'purchase_order_expected_date') ?>

    <?php // echo $form->field($model, 'purchase_order_amount') ?>

    <?php // echo $form->field($model, 'purchase_order_balance_amt') ?>

    <?php // echo $form->field($model, 'supplier_id') ?>

    <?php // echo $form->field($model, 'purchase_order_updated_by') ?>

    <?php // echo $form->field($model, 'purchase_order_updated_on') ?>

    <?php // echo $form->field($model, 'purchase_order_update_ops') ?>

    <?php // echo $form->field($model, 'purchase_order_remarks') ?>
	
	



    <?php ActiveForm::end(); ?>

</div>
