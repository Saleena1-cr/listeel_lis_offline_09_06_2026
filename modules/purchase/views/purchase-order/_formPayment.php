<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;//bootstrap activeform is better when we use place holder, than widget/activeform
use yii\helpers\ArrayHelper;

use app\modules\purchase\models\PaymentOption;


/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\PurchasePayment */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="purchase-payment-form">

    <?php $form = ActiveForm::begin(['layout' => 'horizontal']); ?>
    <?php echo $form->errorSummary($model); ?>

    <?php echo $form->field($modelsPurchasePayment, 'purchase_payment_mode')->dropDownList(
    							ArrayHelper::map(PaymentOption::find()->all(),'id','payment_option'),
    							 [
								 'prompt' => 'Select payment mode',
								 ]); ?>
   
    <?= $form->field($modelsPurchasePayment, 'purchase_payment_date')->textInput(['readonly' => true]) ?>

    <?= $form->field($modelsPurchasePayment, 'purchase_payment_amt',[
			'inputOptions' => [
				'placeholder' => 0,
			],
		])->textInput(['maxlength' => true]) ?>

	<?php 
		if ( !$balance ) {
			$balancePayment = $model->purchase_order_amount;
		} else {
			$balancePayment = $balance;
		}
	?>
    <?= $form->field($modelsPurchasePayment, 'purchase_payment_balance',[
    'inputOptions' => [
        'placeholder' => $balancePayment,
		],])->textInput(['maxlength' => true,'readonly'=>true,]) ?>

  <!-- <?= $form->field($modelsPurchasePayment, 'purchase_payment_updated_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($modelsPurchasePayment, 'purchase_payment_updated_on')->textInput() ?>

    <?= $form->field($modelsPurchasePayment, 'purchase_payment_update_ops')->textInput(['maxlength' => true]) ?> -->

    <?= $form->field($modelsPurchasePayment, 'purchase_payment_remarks')->textArea(['rows' => '6']) ?>

    <div class="form-group">
        <?= Html::submitButton($modelsPurchasePayment->isNewRecord ? 'Payment' : 'Submit', ['class' => $modelsPurchasePayment->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	<div class="form-group">
	<?= Html::a('Go Without Payment', ['back', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>


<?php
$script = <<< JS

$(document).on('input', 'input:text', function() { calculate_total();});

var prviousBalance = 0;

function calculate_total(){

	var total=0;
	var temp=0;

		/*if(temp= $('#purchasepayment-purchase_payment_amt').attr("placeholder"))
			{
			if(isNaN(temp))
				temp=0;
			
			if(temp=="" || temp==null)
				temp=0;
			total = parseFloat(temp);
			
			}
	if(isNaN(total))
				total=0;*/

	if($("#purchasepayment-purchase_payment_amt").val()=="" || $("#purchasepayment-purchase_payment_amt").val() == null){
				var givenamount=$("#purchasepayment-purchase_payment_amt").attr("placeholder");			
			}else {
				       var givenamount=$("#purchasepayment-purchase_payment_amt").val();
			}
	if(isNaN(givenamount))
			var	givenamount=0;
	
	
	var balance = prviousBalance;
	
	
	var amount = parseInt(balance) - parseInt(givenamount);
	
	
	
	$('#purchasepayment-purchase_payment_balance').attr('value',amount);
}

function onloadBalance(){
	if($("#purchasepayment-purchase_payment_balance").val()=="" || $("#purchasepayment-purchase_payment_balance").val() ==  null)
			 prviousBalance  =$("#purchasepayment-purchase_payment_balance").attr("placeholder");
	else
			 prviousBalance   =$("#purchasepayment-purchase_payment_balance").val();
		 
		 
		 $('#purchasepayment-purchase_payment_balance').attr('value',prviousBalance);
		 
}


window.onload=onloadBalance();
//window.onload=calculate_total();

JS;
$this->registerJs($script);
?>