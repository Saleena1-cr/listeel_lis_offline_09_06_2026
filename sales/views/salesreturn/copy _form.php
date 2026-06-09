<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use wbraganca\dynamicform\DynamicFormWidget;
use app\modules\sales\models\Item;
use app\modules\sales\models\Itemuom;
use app\modules\sales\models\Financialyear;
use kartik\select2\Select2;
use yii\helpers\Json;
use app\modules\sales\models\Uom;
use app\modules\sales\models\Branch;
use app\modules\sales\models\Customer;
use app\modules\sales\models\Customertype;
use app\modules\sales\models\Salespayment;
use app\modules\sales\models\Salesitem;
use app\modules\sales\models\Salesreturnitem;
/* @var $this yii\web\View */
/* @var $salesreturn app\modules\sales\models\Salesreturn */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salesreturn-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($salesreturn, 'id')->textInput() ?>

    <?= $form->field($salesreturn, 'sales_order_id')->textInput() ?>

    <?= $form->field($salesreturn, 'sales_return_amount')->textInput(['maxlength' => true]) ?>

    <?= $form->field($salesreturn, 'sales_return_updated_on')->textInput() ?>

    <?= $form->field($salesreturn, 'sales_return_updated_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($salesreturn, 'sales_return_update_ops')->textInput(['maxlength' => true]) ?>

    <?= $form->field($salesreturn, 'sales_return_remarks')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($salesreturn->isNewRecord ? 'Create' : 'Update', ['class' => $salesreturn->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>




















<div class="salesreturn-form">

    <?php $form = ActiveForm::begin([
    	'id' => 'dynamic-form',
	    'options' => [
	                'class' => 'form',
	                //'enctype' => 'multipart/form-data'
	                ],
	    ]); ?>
	<div class="row">

    	<div class="col-sm-2">
  			<?= $form->field($salesorder, 'sales_order_no')->textInput(['maxlength' => true, 'readonly'=> true]) ?>
    	</div>
		<?php
		$customer=Customer::findOne($salesorder->customer_id);
		$customer_type=Customertype::findOne($customer->customer_type_id);
		?>
    	<div class="col-sm-3">
    		<?= $form->field($customer, 'customer_name')->textInput(['maxlength' => true, 'readonly'=> true,]) ?>
    	</div>
     	<div class="col-sm-3">
    		<?= $form->field($customer_type, 'customer_type_code')->textInput(['maxlength' => true, 'readonly'=> true,]) ?>
    	</div>
    	<div class="col-sm-1">
		    <?= $form->field($salesorder, 'sales_order_status')->textInput(['maxlength' => true]) ?>
    	</div>
    	<div class="col-sm-1">
    		<?= $form->field($salesorder, 'sales_order_show_tax')->dropDownList(['N' => 'No', 'Y' => 'Yes',]) ?>
    	</div>
    	<div class="col-sm-0">
    		<?= $form->field($salesorder, 'id')->hiddenInput(['maxlength' => true, 'readonly'=> true])->label(false) ?>
    	</div>
   	</div>





<div class="container-items"><!-- widgetContainer -->
	<div class="row">
	    	<div class="col-sm-2"><label class="control-label">Item Name</label></div>
	    	<div class="col-sm-2"><label class="control-label">Uom</label></div>
	    	<div class="col-sm-1"><label class="control-label">Qty</label></div>
	    	<div class="col-sm-1"><label class="control-label">Price</label></div>
	    	<div class="col-sm-1"><label class="control-label">Return Qty</label></div>
	    	<div class="col-sm-1"><label class="control-label">Return Price</label></div>
	    	<div class="col-sm-2"><label class="control-label">Sub-Total</label></div>
	</div>
	<?php
	$i=0;
	//$sales_item=Salesitem::findAll(['sales_order_id'=>'4']);
	foreach($salesitem as $item)
	{
		//$salesreturnitem.$i = new Salesreturnitem;
		$i=$i+1;
	?>
    <div class="row">
    	<div class="col-sm-2">
    		<?= $form->field($salesreturnitem, 'item_id')->textInput(['maxlength' => true, 'readonly'=>true, 'value'=>'123'])->label(false) ?>
        </div>

        <div class="col-sm-2">
        	<?= $form->field($salesreturnitem, 'uom_id')->textInput(['maxlength' => true, 'readonly'=>true])->label(false) ?>
        </div>
        
        <div class="col-sm-1">
        	<?= $form->field($salesreturnitem, 'sales_qty')->textInput(['maxlength' => true, 'readonly'=>true])->label(false) ?>
        </div>
        
        <div class="col-sm-1">
        	<?= $form->field($salesreturnitem, 'sales_price')->textInput(['maxlength' => true, 'readonly'=>true])->label(false) ?>
        </div>
        
        <div class="col-sm-1">
        	<?= $form->field($salesreturnitem, 'sales_return_qty')->textInput(['maxlength' => true, 'readonly'=>true])->label(false) ?>
        </div>
        <div class="col-sm-1">
        	<?= $form->field($salesreturnitem, 'sales_return_price')->textInput(['maxlength' => true, 'readonly'=>true])->label(false) ?>
        </div>

        <div class="col-sm-2">
        	<?= $form->field($salesreturnitem, 'sub_total')->textInput(['maxlength' => true, 'readonly'=>true])->label(false) ?>
        </div>
    </div>
    <?php
    }
	?>
</div>
	



<!--
    <?= $form->field($salesorder, 'sales_order_transport_charge')->textInput(['maxlength' => true]) ?>

    <?= $form->field($salesorder, 'sales_order_discount_amt')->textInput(['maxlength' => true]) ?>

    <?= $form->field($salesorder, 'sales_order_net_total')->textInput(['maxlength' => true]) ?>

    <?= $form->field($salesorder, 'sales_order_net_balance')->textInput(['maxlength' => true]) ?>
    <?= $form->field($salesorder, 'sales_order_updated_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($salesorder, 'sales_order_updated_on')->textInput() ?>

    <?= $form->field($salesorder, 'sales_order_update_ops')->textInput(['maxlength' => true]) ?>
-->
	<div class="row col-sm-5" style="float:left">
    	<?= $form->field($salesorder, 'sales_order_remarks')->textArea(['rows' => '6','maxlength' => true]) ?>
	</div>

	<div class="row col-sm-7" style="float:right">
		<div class="col-sm-3" style="float:right">
			<?= $form->field($salesorder, 'sales_order_transport_charge')->textInput(['maxlength' => true])->label(false) ?>
		</div>
		<div class="col-sm-3" style="float:right">
			<label class="control-label">Transport Charge</label>
		</div>
	</div>
	
	<div class="row col-sm-7" style="float:right">
		<div class="col-sm-3" style="float:right">
    		<?= $form->field($salesorder, 'sales_order_discount_amt')->textInput(['maxlength' => true])->label(false) ?>
		</div>
		<div class="col-sm-3" style="float:right">
			<label class="control-label">Discount Amount</label>
		</div>
	</div>
	
	<div class="row col-sm-7" style="float:right">
		<div class="col-sm-3" style="float:right">
			<?= $form->field($salesorder, 'sales_order_net_total')->textInput(['maxlength' => true, 'readonly'=>true,])->label(false) ?>
		</div>
		<div class="col-sm-3" style="float:right">
			<label class="control-label">Net-Total</label>
		</div>
	</div>
	<!--
<?php
if(isset($salesorder->id))
{
?>
	<div class="row col-sm-7" style="float:right">
		<div class="col-sm-3" style="float:right">
			<?php 
				$paid=Salespayment::find()->where(['sales_order_invoice_id'=>$salesorder->id])->sum('sales_payment_amt');
				echo $form->field($salesorder, 'total_paid')->textInput(['readonly'=>true,'value'=>$paid])->label(false) ?>
		</div>
		<div class="col-sm-3" style="float:right">
			<label class="control-label">Total Paid</label>
		</div>
	</div>
<?php
}
?>
-->
	<div class="row col-sm-7" style="float:right">
		<div class="col-sm-3" style="float:right">
			<?php // $form->field($salespayment, 'sales_payment_amt')->textInput(['maxlength' => true,])->label(false) ?>
		</div>
		<div class="col-sm-3" style="float:right">
			<label class="control-label">Payment Amount</label>
		</div>
	</div>

	<div class="row col-sm-7" style="float:right">
		<div class="col-sm-3" style="float:right">
			<?= $form->field($salesorder, 'sales_order_net_balance')->textInput(['maxlength' => true,'readonly'=>true,])->label(false) ?>
		</div>
		<div class="col-sm-3" style="float:right">
			<label class="control-label">Net-Balance</label>
		</div>
	</div>

	<div class="row col-sm-12">
    	<div class="form-group">
        	<?= Html::submitButton($salesorder->isNewRecord ? 'Create' : 'Update', ['class' => $salesorder->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    	</div>
    </div>
    <?php ActiveForm::end(); ?>
</div>


<?php
$script = <<< JS
//below is the fuction
$(document).on('input', 'input:text', function() {calculate_sub_total(); calculate_total();});

function defaulvalue()
{
	var i=0;
	var f=0;
	while(f==0)
		{
		if(itemvalue=$('#salesitem-'+i+'-item_id').val())
			{
			price=$('#salesitem-'+i+'-sales_item_price').val();
			if(price!=="" || price!==null)
				{
				$('#salesitem-'+i+'-sales_item_price').attr("placeholder",price);
				}
			dis_price=$('#salesitem-'+i+'-sales_item_discount_price').val();
			if(dis_price!=="" || dis_price!==null)
				{
				$('#salesitem-'+i+'-sales_item_discount_price').attr("placeholder",dis_price);
				}

			$('#salesitem-'+i+'-sales_item_price').attr("value","");
			//$('#salesitem-'+i+'-sales_item_discount_price').attr("value","");
			$('#salesitem-'+i+'-sub_total').attr("value","");

			i=i+1;
			}
		else
			{
			f=1;
			}
		}
}

function calculate_total(){
	var i=0;
	var f=0;
	var total=0;
	var temp=0;
	var net=0;
	while(f==0)
		{
		if(temp= $('#salesitem-'+i+'-sub_total').attr("placeholder"))
			{
			if(isNaN(temp))
				temp=0;
			
			if(temp=="" || temp==null)
				temp=0;
			total = parseInt(total)+parseInt(temp);
			i=i+1;
			}
		else
			{
			f=1;
			}
		}
	transport = $('#salesorder-sales_order_transport_charge').val();
	if(transport=="")
		transport=0;
	discount = $('#salesorder-sales_order_discount_amt').val();
	if(discount=="")
		discount=0;
	total = parseInt(transport)+total;
	total = total - parseInt(discount);
	$('#salesorder-sales_order_net_total').attr('value',total);


	payment_amount = $('#salespayment-sales_payment_amt').val();
	if(payment_amount=="")
		payment_amount=0;
	net_balance = total-parseInt(payment_amount);
	
	if(paid=$('#salesorder-total_paid').val())
		{
		net_balance=net_balance-paid;
		}
	$('#salesorder-sales_order_net_balance').attr('value',net_balance);

}

function calculate_sub_total()
{
	var i=0;
	var f=0;
	while(f==0)
		{
		if($('#salesitem-'+i+'-item_id').val())
			{
			if($('#salesitem-'+i+'-sales_item_qty').val()=="" || $('#salesitem-'+i+'-sales_item_qty').val()==null)
				var quantity = $('#salesitem-'+i+'-sales_item_qty').attr("placeholder");
			else
				{
				var quantity = $('#salesitem-'+i+'-sales_item_qty').val();
				}
			if(isNaN(quantity))
				quantity=0;
			if($('#salesitem-'+i+'-sales_item_discount_price').val()=="" && $('#salesitem-'+i+'-sales_item_discount_price').val()==null)
				var price = $('#salesitem-'+i+'-sales_item_price').attr("placeholder");
			else if($('#salesitem-'+i+'-sales_item_discount_price').val())
				var price = $('#salesitem-'+i+'-sales_item_discount_price').val();
			else
				var price = $('#salesitem-'+i+'-sales_item_discount_price').attr("placeholder");

				
			if(isNaN(price))
				price=0;
			var sub_total = parseInt(price)*parseInt(quantity);
			//$('#salesitem-'+i+'-sub_total').attr("value",sub_total);
			$('#salesitem-'+i+'-sub_total').attr("placeholder",sub_total);

			// discount price placeholder value changes to default price value						
			var dis_price = $('#salesitem-'+i+'-sales_item_price').attr("placeholder");
			if(dis_price!=="")
				$('#salesitem-'+i+'-sales_item_discount_price').attr("placeholder",dis_price);
			//else
				//$('#salesitem-'+i+'-sales_item_discount_price').attr("placeholder",dis_price);
			i=i+1;
			}
		else
			{
			f=1;
			}
		}
}

function item_detail(c)
{
	//var id=this.id;
	//alert(id);
	//var j=id.split("-");
	//var c=j[1];
	alert(c);
	var itemid='#salesitem-'+c+'-item_id';
	var showprice='#salesitem-'+c+'-sales_item_price';
	//var item_value = $(itemid).val();
	var item_value = this.value;
	if(item_value=="")
		{
		$(showprice).attr('value',0);
		exit();
		}
	//alert(showprice);
	$.get('index.php?r=sales/salesorder/get-item-detail',{ item_id : item_value }, function(data){
		var data = $.parseJSON(data);
		//alert(data.item_def_show_price);
		$(showprice).attr('value',data.item_def_show_price);
		});
calculate_total();
}
window.onload=calculate_sub_total();
window.onload=defaulvalue();
window.onload=calculate_total();

JS;
$this->registerJs($script);
?>

