<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\setup\models\Truck;
use app\modules\setup\models\Driver;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\TruckAssign */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="truck-assign-form col-md-12">

	<div class='' style='padding-top:15px; padding-bottom:15px;'>
			
		<h3 class="modal-title" id="exampleModalLabel"><?= $model->isNewRecord ? 'Assign New Driver' : 'Update Driver' ?> To Truck<small><button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		</button></small></h3>
		
		
	</div>
    <?php $form = ActiveForm::begin(); ?>

    <?php // $form->field($model, 'truck_id')->textInput() ?>
	<?= $form->field($model, 'truck_id')->dropDownList(ArrayHelper::map(Truck::find()->where(['status' => '1'])->all(),'id','registration_no'), ['prompt'=>'Select Item'])?>

    <?php // $form->field($model, 'driver_id')->textInput() ?>
	<?php
	if ( $model->isNewRecord ) {
		echo $form->field($model, 'driver_id')->dropDownList(ArrayHelper::map(Driver::find()->where(['status' => '1'])->andWhere(['<>', 'assign_status', 'yes'])->orWhere(['assign_status' => null])->all(),'id','driver_name'), ['prompt'=>'Select Item']);
	} else {
		echo $form->field($model, 'driver_id')->dropDownList(ArrayHelper::map(Driver::find()->where(['status' => '1', 'assign_id' => $model->id])->orWhere(['<>', 'assign_status', 'yes'])->orWhere(['assign_status' => null])->all(),'id','driver_name'), ['prompt'=>'Select Item']);
	}
	
	?>

    <?= $form->field($model, 'status')->dropDownList([ '1' => 'Active', '0' => 'Inactive']) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<div class='clearfix'></div>