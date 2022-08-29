<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\setup\models\Customertype;
use app\modules\setup\models\Customer;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Customer */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="customer-form">
	<div class='col-md-12'>
	
	<div class='' style='padding-top:15px; padding-bottom:15px;'>
			
			<h3 class="modal-title" id="exampleModalLabel">Create New Customer<small><button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button></small></h3>
			
			
		</div>
	

    <?php $form = ActiveForm::begin(); ?>

	
	
	<div class='col-md-6'>
    <?= $form->field($model, 'customer_no')->textInput(['maxlength' => true]) ?>
	</div>
	<div class='clearfix'></div>
	
	<div class='col-md-6'>
	<?= $form->field($model, 'customer_active_status')->dropDownList(['y' => 'Yes', 'n' => 'No'], ['disabled' => true]); ?>
	</div>
	
	<div class='col-md-6'>
	 <?php // $form->field($model, 'customer_type_id')->textInput(['readonly' => true]) ?>
	 <?= $form->field($model, 'customer_type_id')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Customertype::find()->where(['customer_type_active_status' => "y"])->all(),'id','customer_type_desc'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'Customer Type'],
				    'pluginOptions' => [
				        'allowClear' => true
		    ],
     ]);?>
	</div>

	<div class='col-md-12'>
    <?= $form->field($model, 'customer_name')->textInput(['maxlength' => true, 'readonly' => true]) ?>
	</div>
	
	<div class='col-md-12'>
    <?= $form->field($model, 'customer_address')->textInput(['maxlength' => true, 'readonly' => true]) ?>
	</div>

	<div class='col-md-6'>
	<?= $form->field($model, 'customer_phone')->textInput(['maxlength' => true, 'readonly' => true]) ?>
	</div>
    
	<div class='col-md-6'>
	<?= $form->field($model, 'customer_email')->textInput(['maxlength' => true, 'readonly' => true]) ?>
	</div>
	
	<div class='col-md-12'>
	<?= $form->field($model, 'geo_location')->textInput(['maxlength' => true, 'readonly' => true]) ?>
	</div>

    <?= $form->field($model, 'customer_updated_by')->hiddenInput()->label(false);  ?>

    <?= $form->field($model, 'customer_updated_on')->hiddenInput()->label(false);  ?>

    <?= $form->field($model, 'customer_update_ops')->hiddenInput()->label(false);  ?>

    <?= $form->field($model, 'customer_remarks')->hiddenInput()->label(false); ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
	</div>
	<div class='clearfix'></div>
</div>
