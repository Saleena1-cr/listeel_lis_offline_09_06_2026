<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\ItemTypeSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="item-type-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'item_type') ?>

    <?= $form->field($model, 'item_type_active_status') ?>

    <?= $form->field($model, 'item_type_desc') ?>

    <?= $form->field($model, 'item_type_updated_by') ?>

    <?php // echo $form->field($model, 'item_type_updated_on') ?>

    <?php // echo $form->field($model, 'item_type_update_ops') ?>

    <?php // echo $form->field($model, 'item_type_remarks') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
