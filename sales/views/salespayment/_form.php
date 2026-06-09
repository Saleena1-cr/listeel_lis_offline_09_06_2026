<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\modules\sales\models\Salesorder;
use app\modules\sales\models\Salesorderinvoice;
use kartik\select2\Select2;

use app\modules\sales\models\Paymentoption;
/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salespayment */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salespayment-form">

    <?php $form = ActiveForm::begin(['options'=>['class'=>'form']]); ?>

	<div class="row">
		<div class="col-sm-2">Sales Order No.</div>
		<div class="col-sm-3"><span class="form-control" style="min-width: 100px;margin-bottom: 10px"><?php $inv = Salesorderinvoice::findOne($model->sales_order_invoice_id); $ord=Salesorder::findOne($inv->sales_order_id); echo $ord->sales_order_no;?></span></div>
	</div>


	<div class="row">
		<div class="col-sm-2">Payment Mode</div>
		<div class="col-sm-3">
    		<?=
			 $form->field($model, 'sales_payment_mode')->label(false)->widget(Select2::classname(), [
			    'data' => ArrayHelper::map(Paymentoption::find()->all(),'id','payment_option'),
			    'language' => 'en',
			    'options' => ['placeholder' => 'Payment Mode'],
			    'pluginOptions' => [
			        'allowClear' => true
			    ],
			]);
			?>
		</div>
	</div>
	
	<?php
	$balance=$ord->netBalanceInt;
	if($balance<0)
		$model->remaining_amount = 0;
	else {
		$model->remaining_amount = $balance;
	}
	?>
	<!--
	<div class="row">
    	<?= $form->field($model, 'sales_payment_date')->textInput() ?>
	</div>
	-->
	
	<div class="row">
		<div class="col-sm-2">Remaining Amount</div>
    	<div class="col-sm-3"><?= $form->field($model, 'remaining_amount')->textInput(['maxlength' => true,'readonly'=>true])->label(false) ?></div>
	</div>
	
<?php
$check = $ord->netBalanceInt;
if($check > 0)
{
?>
	<div class="row">
		<div class="col-sm-2">Payment Amount</div>
		<div class="col-sm-3"><?= $form->field($model, 'sales_payment_amt')->textInput(['maxlength' => true])->label(false) ?></div>
	</div>
	<div class="row">
		<div class="col-sm-2">Due Amount</div>
    	<div class="col-sm-3"><?= $form->field($model, 'due_amount')->textInput(['maxlength' => true,'readonly'=>true])->label(false) ?></div>
	</div>
	<div class="row">
		<div class="col-sm-2">Advance Amount</div>
    	<div class="col-sm-3"><?= $form->field($model, 'advance_amount')->textInput(['maxlength' => true,'readonly'=>true])->label(false) ?></div>
	</div>
	<!--
	<div class="row">
    	<?= $form->field($model, 'sales_payment_updated_by')->textInput(['maxlength' => true]) ?>
	</div>
	<div class="row">
    	<?= $form->field($model, 'sales_payment_updated_on')->textInput() ?>
	</div>
	<div class="row">
    	<?= $form->field($model, 'sales_payment_update_ops')->textInput(['maxlength' => true]) ?>
	</div>
	-->
	<div class="row">
		<div class="col-sm-2">Payment Remark</div>
		<div class="col-sm-3"><?= $form->field($model, 'sales_payment_remarks')->textArea(['rows' => '3','maxlength' => true])->label(false) ?></div>
	</div>
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
<?php
}
?>

    <?php ActiveForm::end(); ?>

</div>



<?php
$script = <<< JS
//below is the fuction
$(document).on('input', 'input:text', function() {calculate_total();});

function calculate_total(){
	payment_amount = $('#salespayment-sales_payment_amt').val();
	if(payment_amount=="")
		payment_amount=0;
	remaining_amount = $('#salespayment-remaining_amount').val();
	if(remaining_amount=="")
		remaining_amount=0;
	balance = remaining_amount - payment_amount;
	if(balance>0)
		{
		due_amount = balance;
		advance_amount = 0;
		$('#salespayment-due_amount').attr('value',due_amount);
		$('#salesorder-advance_amount').attr('value',advance_amount);	
		}
	else
		{
		due_amount = 0;
		advance_amount = balance * (-1);
		$('#salespayment-due_amount').attr('value',due_amount);
		$('#salespayment-advance_amount').attr('value',advance_amount);
		}
}


JS;
$this->registerJs($script);
?>

