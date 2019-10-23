<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Itemtype */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="itemtype-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'item_type')->textInput(['maxlength' => true]) ?>
	
	<?= $form->field($model, 'hsn')->textInput(['maxlength' => true]) ?>
    
    <?= $form->field($model, 'item_type_active_status')->dropDownList(['y' => 'Yes', 'n' => 'No']); ?>

    <?= $form->field($model, 'item_type_desc')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'item_type_updated_by')->hiddenInput()->label(false); ?>
   
    <?= $form->field($model, 'item_type_updated_on')->hiddenInput()->label(false); ?>

    <?= $form->field($model, 'item_type_update_ops')->hiddenInput()->label(false); ?>
	
    <?= $form->field($model, 'item_type_remarks')->textInput(['maxlength' => true]) ?>
	
	<?= $form->field($model, 'item_igst_value')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	<p>
        <?= Html::a('Go Back', ['index'], ['class' => 'btn btn-info']) ?>
    </p>

    <?php ActiveForm::end(); ?>

</div>
