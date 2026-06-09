<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\ItemTax */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="item-tax-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'id')->textInput() ?>

    <?= $form->field($model, 'item_tax_active_status')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'item_type_id')->textInput() ?>

    <?= $form->field($model, 'item_tax_id')->textInput() ?>

    <?= $form->field($model, 'item_tax_value')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'item_tax_updated_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'item_tax_updated_on')->textInput() ?>

    <?= $form->field($model, 'item_tax_update_ops')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'item_tax_remarks')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
