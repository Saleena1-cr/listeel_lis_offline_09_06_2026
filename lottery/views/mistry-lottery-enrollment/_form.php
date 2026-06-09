<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\lottery\models\MistryLotteryEnrollment */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mistry-lottery-enrollment-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'mistry_id')->textInput() ?>

    <?= $form->field($model, 'mistry_lottery_id')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
