<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\stockDelivery\models\DeliveredItem */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="delivered-item-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'id')->textInput() ?>

    <?= $form->field($model, 'stock_delivery_id')->textInput() ?>

    <?= $form->field($model, 'item_id')->textInput() ?>

    <?= $form->field($model, 'warehouse_id')->textInput() ?>

    <?= $form->field($model, 'item_uom')->textInput() ?>

    <?= $form->field($model, 'item_qty')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'delivered_item_updated_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'delivered_item_updated_on')->textInput() ?>

    <?= $form->field($model, 'delivered_item_update_ops')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'alt_item_uom')->textInput() ?>

    <?= $form->field($model, 'alt_item_qty')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
