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
/* @var $this yii\web\View */
/* @var $salesreturn app\modules\sales\models\Salesreturn */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salesreturn-form">

    <?php $form = ActiveForm::begin([
    	'id' => 'dynamic-form',
	    'options' => [
	                'class' => 'form',
	                //'enctype' => 'multipart/form-data'
	                ],
	    ]); ?>
	
	<?php echo $form->errorSummary($salesreturn);?>
	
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
    	<div class="col-sm-0">
    		<?= $form->field($salesreturn, 'sales_order_id')->hiddenInput(['maxlength' => true, 'readonly'=> true, 'value'=>$salesorder->id,])->label(false) ?>
    	</div>
   	</div>





<div class="row">
    <div class="panel panel-default">
        <div class="panel-heading"><h4><i class="glyphicon glyphicon-envelope"></i> Return Items</h4></div>
        <div class="panel-body">
             <?php DynamicFormWidget::begin([
                'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                'widgetBody' => '.container-items', // required: css class selector
                'widgetItem' => '.item', // required: css class
                'limit' => 20, // the maximum times, an element can be cloned (default 999)
                'min' => 1, // 0 or 1 (default 1)
                'insertButton' => '.add-item', // css class
                'deleteButton' => '.remove-item', // css class
                'model' => $salesreturnitem[0],
                'formId' => 'dynamic-form',
                'formFields' => [
                    'item_id',
                    'uom_id',
                    'sales_return_qty',
                    'sales_return_price',
                    'sub_total',
                ],
            ]); ?>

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

            <?php foreach ($salesreturnitem as $i => $item): ?>
                <div class="item panel panel-default"><!-- widgetBody -->
                        <?php
                            // necessary for update action.
                            if (! $item->isNewRecord) {
                                echo Html::activeHiddenInput($item, "[{$i}]id");
                            }
                        ?>
                        <div class="row">
                            <div class="col-sm-2">
                                <?= $form->field($item, "[{$i}]item_id")->dropDownList(
										ArrayHelper::map(Salesitem::findAll(['sales_order_id'=>$salesorder->id]),'item.id','item.item_code'),
										[
											'prompt'=>'Select Item',
											'onchange'=>'
											order_id = $("#salesreturn-sales_order_id").val();
												$.post("index.php?r=sales/salesreturn/getitemdetail&sales_item_id="+$(this).val()+"&uom_id=0&order_id="+order_id, function(data) {

													var j=id.split("-");
													var c=j[1];
													var data = $.parseJSON(data);
													
													var discount_price=data.sales_item_discount_price_with_tax;
													if(discount_price=="" || discount_price==null)
														discount_price=0;

													$("#salesreturnitem-"+c+"-sales_price").attr("placeholder",discount_price);
													$("#salesreturnitem-"+c+"-sales_qty").attr("placeholder",data.sales_item_qty);

													var quantity=$("#salesreturnitem-"+c+"-sales_return_qty").val();
													if(isNaN(quantity))
														quantity=0;
													if(quantity=="" || quantity==null)
														quantity=0;
													var return_price = $("#salesreturnitem-"+c+"-sales_return_price").val();
													if(isNaN(return_price))
														return_price=0;
													if(return_price=="" || return_price==null)
														return_price=0;
													var sub_total=return_price*quantity;
													$("#salesreturnitem-"+c+"-sub_total").attr("placeholder",sub_total);
													calculate_total();
												 });

												$.post("index.php?r=sales/salesreturn/uomlist&sales_item_id="+$(this).val()+"&order_id="+order_id, function(data) {
													var j=id.split("-");
													var c=j[1];
													$("select#salesreturnitem-"+c+"-uom_id").html(data);
												 });													 

												function calculate_total(){
													var i=0;
													var f=0;
													var total=0;
													var temp=0;
													while(f==0)
														{
														if(temp= $("#salesreturnitem-"+i+"-sub_total").attr("placeholder"))
															{
															if(isNaN(temp))
																temp=0;
															total = parseInt(total)+parseInt(temp);
															i=i+1;
															}
														else
															{
															f=1;
															}
														}
													//transport = $("#salesorder-sales_order_transport_charge").val();
													//if(transport=="")
														//transport=0;
													//total = parseInt(transport)+total;
													$("#salesreturn-net_total").attr("value",total);
													//payment_amount = $("#salespayment-sales_payment_amt").val();
													//if(payment_amount=="")
														//payment_amount=0;
													//net_balance = total-parseInt(payment_amount);
													//$("#salesorder-sales_order_net_balance").attr("value",net_balance);
												}
												'
										])->label(false);
					 		?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($item, "[{$i}]uom_id")->dropDownList(
										ArrayHelper::map(Itemuom::findAll(['item_id'=>$item->item_id]),'uom_id','uom.uom_code'),
										[
											'placeholder'=>'Select Uom',

										])->label(false);

								 ?>
                            </div>
                            <div class="col-sm-1">
                                <?= $form->field($item, "[{$i}]sales_qty")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Qty','readonly'=>true])->label(false) ?>
                            </div>
                            
                            <div class="col-sm-1">
                            	<?= $form->field($item, "[{$i}]sales_price")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Unit Price','readonly'=>true])->label(false) ?>
                            </div>
                            
                            <div class="col-sm-1">
                                <?= $form->field($item, "[{$i}]sales_return_qty")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Return Qty',])->label(false) ?>
                            </div>
                            
                            <div class="col-sm-1">
                            	<?= $form->field($item, "[{$i}]sales_return_price")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Return Price',])->label(false) ?>
                            </div>

                            <div class="col-sm-2">
                            <!--
                            	<label class="control-label">Sub-Total</label>
                                <span id="<?php echo "salesitem-".$i."-sub_total";?>" class="form-control">0</span>
                            -->
                            	<?= $form->field($item, "[{$i}]sub_total")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Sub-Total','readonly'=>true])->label(false) ?>
                            </div>
                            
                        	<div class="col-1" style="margin-top:5px">
                        	    <button type="button" class="add-item btn btn-success btn-xs"><i class="glyphicon glyphicon-plus"></i></button>
                        	    <button type="button" class="remove-item btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
                        	</div>
                        </div><!-- .row -->
                    <!--
                    </div>
                    -->
                </div>
            <?php endforeach; ?>
            </div>
            <?php DynamicFormWidget::end(); ?>
        </div>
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
    	<?= $form->field($salesreturn, 'sales_return_remarks')->textArea(['rows' => '6','maxlength' => true]) ?>
	</div>
<!--
	<div class="row col-sm-7" style="float:right">
		<div class="col-sm-3" style="float:right">
			<?= $form->field($salesorder, 'sales_order_transport_charge')->textInput(['maxlength' => true])->label(false) ?>
		</div>
		<div class="col-sm-3" style="float:right">
			<label class="control-label">Transport Charge</label>
		</div>
	</div>
-->
	
	<div class="row col-sm-7" style="float:right">
		<div class="col-sm-3" style="float:right">
			<?= $form->field($salesreturn, 'net_total')->textInput(['maxlength' => true, 'readonly'=>true,])->label(false) ?>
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
			<?= $form->field($salesreturn, 'sales_return_amount')->textInput(['maxlength' => true,])->label(false) ?>
		</div>
		<div class="col-sm-3" style="float:right">
			<label class="control-label">Return Amount</label>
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
				$('#salesitem-'+i+'-sales_return_price').attr("placeholder",dis_price);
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
	while(f==0)
		{
		if(temp= $("#salesreturnitem-"+i+"-sub_total").attr("placeholder"))
			{
			if(isNaN(temp))
				temp=0;
			total = parseInt(total)+parseInt(temp);
			i=i+1;
			}
		else
			{
			f=1;
			}
		}
	//transport = $("#salesorder-sales_order_transport_charge").val();
	//if(transport=="")
		//transport=0;
	//total = parseInt(transport)+total;
	$("#salesreturn-net_total").attr("value",total);
	//payment_amount = $("#salespayment-sales_payment_amt").val();
	//if(payment_amount=="")
		//payment_amount=0;
	//net_balance = total-parseInt(payment_amount);
	//$("#salesorder-sales_order_net_balance").attr("value",net_balance);
}

function calculate_sub_total()
{
	var i=0;
	var f=0;
	while(f==0)
		{
		if($('#salesreturnitem-'+i+'-item_id').val())
			{
			if($('#salesreturnitem-'+i+'-sales_return_qty').val()=="" || $('#salesreturnitem-'+i+'-sales_return_qty').val()==null)
				var quantity = $('#salesreturnitem-'+i+'-sales_return_qty').attr("placeholder");
			else
				{
				var quantity = $('#salesreturnitem-'+i+'-sales_return_qty').val();
				}
			if(isNaN(quantity))
				quantity=0;
			if($('#salesreturnitem-'+i+'-sales_return_price').val()=="" && $('#salesreturnitem-'+i+'-sales_return_price').val()==null)
				var price = $('#salesreturnitem-'+i+'-sales_item_price').attr("placeholder");
			else if($('#salesreturnitem-'+i+'-sales_return_price').val())
				var price = $('#salesreturnitem-'+i+'-sales_return_price').val();
			else
				var price = $('#salesreturnitem-'+i+'-sales_return_price').attr("placeholder");

				
			if(isNaN(price))
				price=0;
			var sub_total = parseInt(price)*parseInt(quantity);
			//$('#salesitem-'+i+'-sub_total').attr("value",sub_total);
			$('#salesreturnitem-'+i+'-sub_total').attr("placeholder",sub_total);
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

