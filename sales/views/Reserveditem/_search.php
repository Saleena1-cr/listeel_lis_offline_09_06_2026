<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\ReserveditemSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="reserveditem-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'reserved_id') ?>

    <?= $form->field($model, 'item_id') ?>

    <?= $form->field($model, 'uom_id') ?>

    <?= $form->field($model, 'quantity') ?>

    <?php // echo $form->field($model, 'reserved_item_updated_by') ?>

    <?php // echo $form->field($model, 'reserved_item_updated_on') ?>

    <?php // echo $form->field($model, 'reserved_item_update_ops') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
