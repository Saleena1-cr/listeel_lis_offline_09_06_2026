<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<?php $form = ActiveForm::begin(['id'=>'sales-closing-form']); ?>

<?= $form->field($model, 'status')->dropDownList(['1' => 'Penalty', '0' => 'Excused']) ?>

<div class="form-group">
    <?= Html::submitButton('Update', ['class' => 'btn btn-primary', 'id'=>'submit-btn']) ?>
</div>

<?php ActiveForm::end(); ?>
