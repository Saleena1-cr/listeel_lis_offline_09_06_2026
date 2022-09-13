<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>

<div class="mistry-point-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'approval')->dropDownList(['Pending' => 'Pending', 'Approved' => 'Approve', 'Cancelled' => 'Cancel', ], ['class' => 'form-control']) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
