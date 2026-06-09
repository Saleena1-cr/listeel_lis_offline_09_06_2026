<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\FinancialyearSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="financialyear-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'financial_year_name') ?>

    <?= $form->field($model, 'financial_year_start_date') ?>

    <?= $form->field($model, 'financial_year_end_date') ?>

    <?= $form->field($model, 'financial_year_updated_by') ?>

    <?php // echo $form->field($model, 'financial_year_updated_on') ?>

    <?php // echo $form->field($model, 'financial_year_update_ops') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
