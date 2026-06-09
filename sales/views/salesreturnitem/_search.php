<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesreturnitemSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salesreturnitem-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'sales_return_id') ?>

    <?= $form->field($model, 'uom_id') ?>

    <?= $form->field($model, 'item_id') ?>

    <?= $form->field($model, 'sales_return_qty') ?>

    <?php // echo $form->field($model, 'sales_return_price') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
