<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesitem */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salesitem-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'sales_item_id')->textInput() ?>

    <?= $form->field($model, 'sales_order_id')->textInput() ?>

    <?= $form->field($model, 'item_id')->textInput() ?>

    <?= $form->field($model, 'sales_item_uom')->textInput() ?>

    <?= $form->field($model, 'sales_item_qty')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'sales_item_price')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'discount_type')->textInput() ?>

    <?= $form->field($model, 'sales_item_discount_value')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'sales_item_updated_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'sales_item_updated_on')->textInput() ?>

    <?= $form->field($model, 'sales_item_update_ops')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'sales_item_tax')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
