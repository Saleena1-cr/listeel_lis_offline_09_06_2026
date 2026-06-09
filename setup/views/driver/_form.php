<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Driver */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="driver-form col-md-12">
	<div class='' style='padding-top:15px; padding-bottom:15px;'>
			
		<h3 class="modal-title" id="exampleModalLabel"><?= $model->isNewRecord ? 'Create New' : 'Update' ?> Driver Detail<small><button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		</button></small></h3>
		
		
	</div>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'driver_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'driver_address')->textInput(['maxlength' => true]) ?>

	<div class='col-md-6'>
    <?= $form->field($model, 'mobile_no')->textInput(['maxlength' => true]) ?>
	</div>

	
	<?php 
	if ( $model->isNewRecord ) {
		echo "<div class='col-md-6'>";
		echo $form->field($model, 'password')->textInput(['maxlength' => true]);
		echo "</div>";
	} else {
		echo $form->field($model, 'password')->hiddenInput(['maxlength' => true])->label(false);
	}
	?>
	

	<div class='col-md-6'>
    <?= $form->field($model, 'status')->dropDownList(['1' => 'Active', '0' => 'Inactive']) ?>
	</div>

    <div class="form-group pull-right" style='margin-top:25px;'>
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<div class='clearfix'></div>