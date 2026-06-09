<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesreturnSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salesreturn-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'sales_order_id') ?>

    <?= $form->field($model, 'sales_return_amount') ?>

    <?= $form->field($model, 'sales_return_updated_on') ?>

    <?= $form->field($model, 'sales_return_updated_by') ?>

    <?php // echo $form->field($model, 'sales_return_update_ops') ?>

    <?php // echo $form->field($model, 'sales_return_remarks') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
