<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesOrderOnline */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="sales-order-online-form">
	<div class='col-sm-12'>
	
		<div class='' style='padding-top:15px; padding-bottom:15px;'>
			
			<h3 class="modal-title" id="exampleModalLabel">Reason for Reject <span style='color:red'>&#42;</span><small><button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button></small></h3>
			
			
		</div>

    <?php $form = ActiveForm::begin(); ?>

	<?php if (!($model->isNewRecord)) {?> 
    <?= $form->field($model, 'remark')->textInput(['maxlength' => true])->label(false) ?>
	<?php } ?>
	
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Submit', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
	
	</div>
	<div class='clearfix'></div>
</div>
