<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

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

    <?= $form->field($model, 'truck_no')->textInput(['maxlength' => true]) ?>

    <?php if ( $model->isNewRecord ) $model->status ?>

	<?= $form->field($model, 'status')->dropDownList(['' => 'Select','1'=>'Active','0'=>'Inactive'])->label('Active?') ?>
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<div class='clearfix'></div>