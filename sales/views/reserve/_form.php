<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use wbraganca\dynamicform\DynamicFormWidget;
use kartik\select2\Select2;
use yii\helpers\Json;
use app\modules\sales\models\Uom;
use app\modules\sales\models\Branch;
use app\modules\sales\models\Customer;
use app\modules\sales\models\Item;
use app\modules\sales\models\Itemuom;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Reserve */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="reserve-form">

    <?php $form = ActiveForm::begin([
    	'id' => 'dynamic-form',
	    'options' => [
	                'class' => 'form',
	                //'enctype' => 'multipart/form-data'
	                ],
	    ]); ?>
	    
	<?php echo $form->errorSummary($reserved_item);?>

	<div class="row">
<!--	
    	<div class="col-sm-2">
	    	<?= $form->field($reserve, 'id')->textInput() ?>
		</div>
-->

    	<div class="col-sm-2">
    		<?=
			$form->field($reserve, 'branch_id')->widget(Select2::classname(), [
			    'data' => ArrayHelper::map(Branch::find()->all(),'id','branch_code'),
			    'language' => 'en',
			    'options' => ['placeholder' => 'Branch'],
			    'pluginOptions' => [
			        'allowClear' => true
			    ],
			]);
			?>
    	</div>
    	
    	<div class="col-sm-2">
  			<?= $form->field($reserve, 'reserve_status')->textInput(['maxlength' => true]) ?>
    	</div>
    	
    	<div class="col-sm-2">
  			<?= $form->field($reserve, 'reserve_date')->textInput(['maxlength' => true]) ?>
    	</div>
      	<div class="col-sm-2">
  			<?= $form->field($reserve, 'reserve_till_date')->textInput(['maxlength' => true]) ?>
    	</div>
    	<div class="col-sm-2">
  			<?= $form->field($reserve, 'reserve_by')->textInput(['maxlength' => true]) ?>
    	</div>

   	</div>

<div class="row">
    <div class="panel panel-default">
        <div class="panel-heading"><h4><i class="glyphicon glyphicon-envelope"></i> Reserve Items</h4></div>
        <div class="panel-body">
             <?php DynamicFormWidget::begin([
                'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                'widgetBody' => '.container-items', // required: css class selector
                'widgetItem' => '.item', // required: css class
                'limit' => 20, // the maximum times, an element can be cloned (default 999)
                'min' => 1, // 0 or 1 (default 1)
                'insertButton' => '.add-item', // css class
                'deleteButton' => '.remove-item', // css class
                'model' => $reserved_item[0],
                'formId' => 'dynamic-form',
                'formFields' => [
                    'item_id',
                    'uom_id',
                    'quantity',
                    'price',
                    'sub_total',
                ],
            ]); ?>

            <div class="container-items"><!-- widgetContainer -->
                        <div class="row">
	                        	<div class="col-sm-2"><label class="control-label">Item Name</label></div>
	                        	<div class="col-sm-2"><label class="control-label">Uom</label></div>
	                        	<div class="col-sm-1"><label class="control-label">Stock</label></div>
	                        	<div class="col-sm-1"><label class="control-label">Reserve</label></div>
	                        	<div class="col-sm-1"><label class="control-label">Qty</label></div>
	                        	<div class="col-sm-1"><label class="control-label">Price</label></div>
	                        	<div class="col-sm-2"><label class="control-label">Sub-Total</label></div>
                        </div>

            <?php foreach ($reserved_item as $i => $item): ?>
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
										ArrayHelper::map(Item::find()->all(),'id','item_code'),
										[
											'prompt'=>'Select Item',
											'onchange'=>'
												$.post("index.php?r=sales/salesorder/getitemdetail&item_id="+$(this).val()+"&uom_id=0", function(data) {
													var j=id.split("-");
													var c=j[1];
													
													var data = $.parseJSON(data);
													var sales_price=parseFloat(data[0]);
													
													//total_tax = parseFloat((data[0]*data[1])/100);
													//var sales_price_with_tax = sales_price + total_tax;

													$("#reserveditem-"+c+"-stock").attr("placeholder",data[2]);
													$("#reserveditem-"+c+"-reserve").attr("placeholder",data[3]);

													$("#reserveditem-"+c+"-price").attr("placeholder",sales_price);

													var quantity=$("#reserveditem-"+c+"-quantity").val();
													if(isNaN(quantity))
														quantity=0;
													if(quantity=="" || quantity==null)
														quantity=0;
													var sub_total=sales_price*quantity;
													$("#reserveditem-"+c+"-sub_total").attr("placeholder",sub_total);
												 });

												$.post("index.php?r=sales/reserve/uomlist&id="+$(this).val(), function(data) {
													var j=id.split("-");
													var c=j[1];
													$("select#reserveditem-"+c+"-uom_id").html(data);
												 });
												'
										])->label(false);
					 		?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($item, "[{$i}]uom_id")->dropDownList(
										ArrayHelper::map(Itemuom::findAll(['item_id'=>$item->item_id]),'uom_id','uom.uom_code'),
										[
											'title'=>'reserveditem-0-item_id',
										])->label(false);

								 ?>
                            </div>
                            <div class="col-sm-1">
                                <?= $form->field($item, "[{$i}]stock")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Stock','readonly'=>true])->label(false) ?>
                            </div>
                            <div class="col-sm-1">
                                <?= $form->field($item, "[{$i}]reserve")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Reserve','readonly'=>true])->label(false) ?>
                            </div>
                            <div class="col-sm-1">
                                <?= $form->field($item, "[{$i}]quantity")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Qty'])->label(false) ?>
                            </div>
                            <div class="col-sm-1">
                            	<?= $form->field($item, "[{$i}]price")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Unit Price','readonly'=>true])->label(false) ?>
                            </div>

                            <div class="col-sm-2">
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
	

	<div class="row col-sm-5" style="float:left">
    	<?= $form->field($reserve, 'reserve_remarks')->textArea(['rows' => '6','maxlength' => true]) ?>
	</div>
<!--
	<div class="row col-sm-7" style="float:right">
		<div class="col-sm-3" style="float:right">
			<?= $form->field($reserve, 'total')->textInput(['maxlength' => true, 'readonly'=>true,])->label(false) ?>
		</div>
		<div class="col-sm-3" style="float:right">
			<label class="control-label">Net-Total</label>
		</div>
	</div>
-->
			
	<div class="row col-sm-12">
    	<div class="form-group">
        	<?= Html::submitButton($reserve->isNewRecord ? 'Create' : 'Update', ['class' => $reserve->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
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
		if(itemvalue=$('#reserveditem-'+i+'-item_id').val())
			{
			show_value(i,itemvalue);
			i=i+1;
			}
		else
			{
			f=1;
			}
		}
}

function show_value(i,item_id)
{
			$.post("index.php?r=sales/salesorder/getitemdetail&item_id="+item_id+"&uom_id=0", function(data) {
				var data = $.parseJSON(data);
				var sales_price=parseFloat(data[0]);
				
				//total_tax = parseFloat((data[0]*data[1])/100);
				//var sales_price_with_tax = sales_price + total_tax;

				$("#reserveditem-"+i+"-stock").attr("placeholder",data[2]);
				$("#reserveditem-"+i+"-reserve").attr("placeholder",data[3]);
				$("#reserveditem-"+i+"-price").attr("placeholder",sales_price);

				var quantity=$("#reserveditem-"+i+"-quantity").val();
				if(isNaN(quantity))
					quantity=0;
				if(quantity=="" || quantity==null)
					quantity=0;
				var sub_total=sales_price*quantity;
				$("#reserveditem-"+i+"-sub_total").attr("placeholder",sub_total);
			 });

			$.post("index.php?r=sales/reserve/uomlist&id="+item_id, function(data) {
				$("select#reserveditem-"+i+"-uom_id").html(data);
			 });	
}

function calculate_total(){
	var i=0;
	var f=0;
	var total=0;
	var temp=0;
	var net=0;
	while(f==0)
		{
		if(temp= $('#reserveditem-'+i+'-sub_total').attr("placeholder"))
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
	if(net_balance==0)
		{
		$('#salesorder-sales_order_due').attr('value',0);
		$('#salesorder-sales_order_advance').attr('value',0);
		}
	else if(net_balance>0)
		{
		$('#salesorder-sales_order_due').attr('value',net_balance);
		$('#salesorder-sales_order_advance').attr('value',0);
		}
	else {
		$('#salesorder-sales_order_due').attr('value',0);
		$('#salesorder-sales_order_advance').attr('value',net_balance*(-1));
		}
	if(net_balance<0)
		net_balance=0;
	$("#salesorder-sales_order_net_balance").attr("value",net_balance);
}

function show_stock(i,itemid,uomid)
	{
	$.get('index.php?r=sales/salesorder/getitemdetail',{ item_id : itemid, uom_id : uomid }, function(data){
		var data = $.parseJSON(data);
		$('#reserveditem-'+i+'-stock').attr('value',data[2]);
		});
	}


function calculate_sub_total()
{
	var i=0;
	var f=0;
	while(f==0)
		{
		if($('#reserveditem-'+i+'-item_id').val())
			{
			//calculating current stock
			itemid = $('#reserveditem-'+i+'-item_id').val();
			uomid = $('#reserveditem-'+i+'-uom_id').val();
			
			//alert("Before :"+i);
			show_stock(i,itemid,uomid);
			//alert("After :"+i);
			//calculating sub total
			if($('#reserveditem-'+i+'-quantity').val()=="" || $('#reserveditem-'+i+'-quantity').val()==null)
				var quantity = $('#reserveditem-'+i+'-quantity').attr("placeholder");
			else
				{
				var quantity = $('#reserveditem-'+i+'-quantity').val();
				}
			if(isNaN(quantity))
				quantity=0;
			if($('#reserveditem-'+i+'-price').val()=="" && $('#reserveditem-'+i+'-price').val()==null)
				var price = $('#reserveditem-'+i+'-price').attr("placeholder");
			else if($('#reserveditem-'+i+'-price').val())
				var price = $('#reserveditem-'+i+'-price').val();
			else
				var price = $('#reserveditem-'+i+'-price').attr("placeholder");

				
			if(isNaN(price))
				price=0;
			var sub_total = parseFloat(price)*parseFloat(quantity);
			//$('#salesitem-'+i+'-sub_total').attr("value",sub_total);
			$('#reserveditem-'+i+'-sub_total').attr("placeholder",sub_total);

			// discount price placeholder value changes to default price value						
			var dis_price = $('#reserveditem-'+i+'-price').attr("placeholder");
			if(dis_price!=="")
				$('#reserveditem-'+i+'-price').attr("placeholder",dis_price);
			//else
				//$('#salesitem-'+i+'-sales_item_discount_price_with_tax').attr("placeholder",dis_price);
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
	var showprice='#salesitem-'+c+'-sales_item_price_with_tax';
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
//window.onload=calculate_total();

JS;
$this->registerJs($script);
?>
