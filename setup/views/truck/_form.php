<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\setup\models\TruckType;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Truck */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="truck-form col-md-12">
	<div class='' style='padding-top:15px; padding-bottom:15px;'>
			
		<h3 class="modal-title" id="exampleModalLabel">Create New Truck Detail<small><button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		</button></small></h3>
		
		
	</div>

    <?php $form = ActiveForm::begin(); ?>

    <?php // $form->field($model, 'truck_id')->textInput(['maxlength' => true]) ?>
	<div class='col-md-12'>
	<?= $form->field($model, 'owner')->textInput(['maxlength' => true]) ?>
	</div>
	
	<div class='col-md-6'>
	<?= $form->field($model, 'registration_no')->textInput(['maxlength' => true]) ?>
	</div>
	
	<div class='col-md-6'>
	<?= $form->field($model, 'body_type')->dropDownList(ArrayHelper::map(TruckType::find()->where(['status' => '1'])->all(),'id','type'), ['prompt'=>'Select Item'])?>
	</div>
	
	<div class='col-md-6'>
	<?= $form->field($model, 'engine_no')->textInput(['maxlength' => true]) ?>
	</div>
	
	<div class='col-md-6'>
	<?= $form->field($model, 'chassis_no')->textInput(['maxlength' => true]) ?>
    </div>

    <div class='col-md-6'>
	<?= $form->field($model, 'fuel_type')->dropDownList([ '' => '--Select--', 'petrol' => 'Petrol', 'diesel' => 'Diesel']) ?>
    </div>
    
	<div class='col-md-6'>
	<?= $form->field($model, 'status')->dropDownList([ '' => '--Select--', '1' => 'Active', '0' => 'Inactive']) ?>
	</div>
	
	<div class='col-md-2 pull-right' style='margin-top:25px;'>
		<div class="form-group">
			<?= Html::submitButton($model->isNewRecord ? 'Submit' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
		</div>
	</div>

    <?php // $form->field($model, 'created_by')->textInput() ?>

    <?php // $form->field($model, 'created_date')->textInput() ?>

    

    <?php ActiveForm::end(); ?>

</div>
<div class='clearfix'></div>