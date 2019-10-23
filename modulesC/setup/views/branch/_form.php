<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Branch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class = "row">
<div class="branch-form">

    
    <div class="col-sm-3" style="float:left">

    <?php $form = ActiveForm::begin(); ?>
   
    <?= $form->field($model, 'branch_code')->textInput(['maxlength' => true]) ?>
   
    <?= $form->field($model, 'branch_active_status')->dropDownList(['y' => 'Yes', 'n' => 'No']); ?>

    <?= $form->field($model, 'branch_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'branch_address')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'branch_contact')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'branch_remarks')->textInput(['maxlength' => true]) ?>
    
    <?=  $form->field($model, 'branch_updated_by')->hiddenInput()->label(false);  ?>
     
    <?=  $form->field($model, 'branch_updated_on')->hiddenInput()->label(false);  ?>
     
    <?=  $form->field($model, 'branch_update_ops')->hiddenInput()->label(false);  ?>
    
    
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	
	<p>
        <?= Html::a('Go Back', ['index'], ['class' => 'btn btn-info']) ?>
    </p>
    
    </div>
    </div>

    
    

    <?php ActiveForm::end(); ?>

</div>
