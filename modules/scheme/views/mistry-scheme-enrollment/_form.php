<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\scheme\models\MistrySchemeEnrollment */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mistry-scheme-enrollment-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'mistry_scheme_id')->hiddenInput() ?>

    <!-- <?//= $form->field($model, 'mistry_id')->dropDownList() ?> -->

    <?php foreach ($mistry_point_arr as $key => $value) { ?>

        <?= $form->field($model, "mistry_id")->checkbox(['value' => "02256"]); ?>
        <p><?= $value['mistry_id'] ?></p>
        <p><?= $value['point'] ?></p>
        
    <?php }?>


    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
