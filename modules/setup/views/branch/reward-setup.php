<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>

<div class="reward-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class = "row">
        <div class="col-sm-3">
   
        <?= $form->field($model, 'percentage') ?>
       
        <?= $form->field($model, 'validity') ?>

        <div class="form-group">
            <?= Html::submitButton('Update', ['class' => 'btn btn-success']) ?>
        </div>
    	
    	<p>
            <?= Html::a('Go Back', ['index'], ['class' => 'btn btn-info']) ?>
        </p>
    
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
