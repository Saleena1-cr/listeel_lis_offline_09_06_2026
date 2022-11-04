<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\MistryType */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mistry-type-form">

    <div class="row">
        <div class="col-md-12">
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

            <!-- <?//= $form->field($model, 'can_enroll_scheme')->dropDownList(['1' => 'Yes', '0' => 'No']); ?> -->

            <?= $form->field($model, 'status')->dropDownList(['1' => 'Active', '0' => 'Inactive']); ?>

            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Save', ['class' => 'btn btn-success']) ?>
            </div>
        </div>
    </div>
    

    <?php ActiveForm::end(); ?>

</div>
