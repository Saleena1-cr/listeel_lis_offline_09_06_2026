<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\ItemTaxSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="item-tax-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'item_tax_active_status') ?>

    <?= $form->field($model, 'item_type_id') ?>

    <?= $form->field($model, 'item_tax_id') ?>

    <?= $form->field($model, 'item_tax_value') ?>

    <?php // echo $form->field($model, 'item_tax_updated_by') ?>

    <?php // echo $form->field($model, 'item_tax_updated_on') ?>

    <?php // echo $form->field($model, 'item_tax_update_ops') ?>

    <?php // echo $form->field($model, 'item_tax_remarks') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
