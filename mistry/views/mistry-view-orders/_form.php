<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\MistryViewOrders */
/* @var $form yii\widgets\ActiveForm */
$model->view_approved = '1';
?>

<div class="mistry-view-orders-form">

    <?php $form = ActiveForm::begin(); ?>

    <!-- <?//= $form->field($model, 'mistry_id')->textInput() ?> -->

    <!-- <?//= $form->field($model, 'sales_order_id')->textInput() ?> -->

    <?= $form->field($model, 'view_approved')->hiddenInput()->label(false) ?>

    <div class="form-group text-center">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'APPROVE', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
