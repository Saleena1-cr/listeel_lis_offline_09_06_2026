<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>

<div class="mistry-point-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'approval')->radioList(['Pending' => 'Pending', 'Approved' => 'Approve', 'Cancelled' => 'Cancel', ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
