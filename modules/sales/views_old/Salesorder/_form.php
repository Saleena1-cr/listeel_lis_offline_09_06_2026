<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use wbraganca\dynamicform\DynamicFormWidget;
use app\modules\sales\models\Item;
use yii\helpers\Json;
use app\modules\sales\models\Uom;


/* @var $this yii\web\View */
/* @var $salesorder app\modules\sales\models\Salesorder */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salesorder-form">

    <?php $form = ActiveForm::begin([
    	'id' => 'dynamic-form',
	    'options' => [
	                'class' => 'form',
	                //'enctype' => 'multipart/form-data'
	                ],
	    ]); ?>
	<div class="row">
    	<div class="col-sm-4">
			<?= $form->field($salesorder, 'id')->textInput() ?>
		</div>
		<div class="col-sm-4">
			<?= $form->field($salesorder, 'financial_year_id')->textInput() ?>
		</div>
			<div class="col-sm-4">
			<?= $form->field($salesorder, 'branch_id')->textInput() ?>
		</div>
	</div>
	<div class="row">
    	<div class="col-sm-6">
    		<?= $form->field($salesorder, 'sales_order_no')->textInput(['maxlength' => true]) ?></div>
    		<div class="col-sm-6">
    		<?= $form->field($salesorder, 'sales_order_status')->textInput(['maxlength' => true]) ?>
    		
		</div>
	</div>
	<div class="row">
    	<div class="col-sm-12">
			<?= $form->field($salesorder, 'customer_id')->textInput(['maxlength' => true]) ?>
    		<?= $form->field($salesorder, 'sales_order_show_tax')->textInput(['maxlength' => true]) ?>
		</div>
	</div>
	<div class="row">
    	<div class="col-sm-12">

			<?= $form->field($salesorder, 'sales_order_updated_by')->textInput(['maxlength' => true]) ?>
			<?= $form->field($salesorder, 'sales_order_updated_on')->textInput() ?>
			<?= $form->field($salesorder, 'sales_order_update_ops')->textInput(['maxlength' => true]) ?>
			<?= $form->field($salesorder, 'sales_order_remarks')->textInput(['maxlength' => true]) ?>
    	</div>
	</div>


<div class="row">
    <div class="panel panel-default">
        <div class="panel-heading"><h4><i class="glyphicon glyphicon-envelope"></i> Sale Items</h4></div>
        <div class="panel-body">
             <?php DynamicFormWidget::begin([
                'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                'widgetBody' => '.container-items', // required: css class selector
                'widgetItem' => '.item', // required: css class
                'limit' => 20, // the maximum times, an element can be cloned (default 999)
                'min' => 1, // 0 or 1 (default 1)
                'insertButton' => '.add-item', // css class
                'deleteButton' => '.remove-item', // css class
                'model' => $salesitem[0],
                'formId' => 'dynamic-form',
                'formFields' => [
                    'item_id',
                    'sales_item_uom',
                    'sales_item_qty',
                    'sales_item_discount_value',
                    'sub_total',
                ],
            ]); ?>

            <div class="container-items"><!-- widgetContainer -->
                        <div class="row">
                        	<div class="col-sm-2"><label class="control-label">Item Name</label></div>
                        	<div class="col-sm-2"><label class="control-label">Uom</label></div>
                        	<div class="col-sm-2"><label class="control-label">Qty</label></div>
                        	<div class="col-sm-2"><label class="control-label">Unit Price</label></div>
                        	<div class="col-sm-2"><label class="control-label">Sub-Total</label></div>
                        </div>

            <?php foreach ($salesitem as $i => $item): ?>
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
													ArrayHelper::map(Item::find()->all(),'item_id','item_code'),
													[
														'prompt'=>'Select Item',
														'onchange'=>'
															$.post("index.php?r=sales/salesorder/getitemdetail&item_id="+$(this).val(), function(data) {
																var j=id.split("-");
																var c=j[1];
																var data = $.parseJSON(data);
																var cost_price=data.item_def_cost_price;
																if(cost_price=="" || cost_price==null)
																	cost_price=0;
																var mark_up=data.item_def_mark_up;
																if(mark_up=="" || mark_up==null)
																	mark_up=0;
																var sale_price=parseInt(cost_price)+parseInt(mark_up);
																$("#salesitem-"+c+"-sales_item_discount_value").attr("placeholder",sale_price);
																
																var quantity=$("#salesitem-"+c+"-sales_item_qty").val();
																if(isNaN(quantity))
																	quantity=0;
																if(quantity=="" || quantity==null)
																	quantity=0;
																
																var sub_total=sale_price*quantity;
																$("#salesitem-"+c+"-sub_total").attr("placeholder",sub_total);

															 });
															$.post("index.php?r=sales/salesorder/uomlist&id="+$(this).val(), function(data) {
																var j=id.split("-");
																var c=j[1];
																$("select#salesitem-"+c+"-sales_item_uom").html(data);

															 });
															 
															 
function calculate_total(){
	var i=0;
	var f=0;
	var total=0;
	var temp=0;
	while(f==0)
		{
		if(temp= $("#salesitem-"+i+"-sub_total").attr("placeholder"))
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
	transport = $("#salesorder-sales_order_transport_charge").val();
	if(transport=="")
		transport=0;
	discount = $("#salesorder-sales_order_discount_amt").val();
	if(discount=="")
		discount=0;
	total = parseInt(transport)+total;
	total = total - parseInt(discount);
	$("#salesorder-sales_order_net_total").attr("value",total);
}
calculate_total();														 
															 '
															 
													])->label(false);
								 ?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($item, "[{$i}]sales_item_uom")->dropDownList(
													ArrayHelper::map(Uom::find()->all(),'uom_id','uom_code'),
													[
														'prompt'=>'Select Item',
														'title'=>'salesitem-0-item_id',
														'onchange'=>'
															var j=id.split("-");
															var c=j[1];
															var itemid=$("#salesitem-"+c+"-item_id").val();
															$.post("index.php?r=sales/salesorder/getitemdetail&item_id="+itemid, function(data) {
																var j=id.split("-");
																var c=j[1];
																var itemid=$("#salesitem-"+c+"-item_id").val();
																var data = $.parseJSON(data);
																var idvalue=parseInt($("#"+id).val());
																var datavalue=parseInt(data.item_def_uom);
																if(idvalue===datavalue)
																	{
																	var cost_price=data.item_def_cost_price;
																	if(cost_price=="" || cost_price==null)
																		cost_price=0;
																	var mark_up=data.item_def_mark_up;
																	if(mark_up=="" || mark_up==null)
																		mark_up=0;
																	var sale_price=parseInt(cost_price)+parseInt(mark_up);
																	$("#salesitem-"+c+"-sales_item_discount_value").attr("placeholder",sale_price);
																
																	var quantity=$("#salesitem-"+c+"-sales_item_qty").val();
																	if(isNaN(quantity))
																		quantity=0;
																	if(quantity=="" || quantity==null)
																		quantity=0;
																
																	var sub_total=sale_price*quantity;
																	$("#salesitem-"+c+"-sub_total").attr("placeholder",sub_total);
																	}
																else
																	{
																	var cost_price=data.item_alt_cost_price;
																	if(cost_price=="" || cost_price==null)
																		cost_price=0;
																	var mark_up=data.item_alt_mark_up;
																	if(mark_up=="" || mark_up==null)
																		mark_up=0;
																	var sale_price=parseInt(cost_price)+parseInt(mark_up);
																	$("#salesitem-"+c+"-sales_item_discount_value").attr("placeholder",sale_price);
																
																	var quantity=$("#salesitem-"+c+"-sales_item_qty").val();
																	if(isNaN(quantity))
																		quantity=0;
																	if(quantity=="" || quantity==null)
																		quantity=0;
																
																	var sub_total=sale_price*quantity;
																	$("#salesitem-"+c+"-sub_total").attr("placeholder",sub_total);
																	}
															 });															 
function calculate_total(){
	var i=0;
	var f=0;
	var total=0;
	var temp=0;
	while(f==0)
		{
		if(temp= $("#salesitem-"+i+"-sub_total").attr("placeholder"))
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
	transport = $("#salesorder-sales_order_transport_charge").val();
	if(transport=="")
		transport=0;
	discount = $("#salesorder-sales_order_discount_amt").val();
	if(discount=="")
		discount=0;
	total = parseInt(transport)+total;
	total = total - parseInt(discount);
	$("#salesorder-sales_order_net_total").attr("value",total);
}
calculate_total();'
															 
													])->label(false);


								 ?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($item, "[{$i}]sales_item_qty")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Quantity'])->label(false) ?>
                            </div>
                            <div class="col-sm-2">
                            <!--
                            	<label class="control-label">Item Price</label>
                                <span id="<?php echo "salesitem-".$i."-sales_item_price";?>" class="form-control">0</span>
                            -->
                            	<?= $form->field($item, "[{$i}]sales_item_discount_value")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Unit Price',])->label(false) ?>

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
	
	</div>


<!--
	<div class="row">
    	<div class="col-sm-4" style="float:right">
			<?= $form->field($salesorder, 'total')->textInput(['maxlength' => true,'value'=>0]) ?>
		</div>

	</div>
-->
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

	<div class="row col-sm-7" style="float:right">
		<div class="col-sm-3" style="float:right">
			<?= $form->field($salesorder, 'sales_order_net_balance')->textInput(['maxlength' => true,'readonly'=>true,])->label(false) ?>
		</div>
		<div class="col-sm-3" style="float:right">
			<label class="control-label">Net-Balance</label>
		</div>
	</div>

    <div class="form-group">
        <?= Html::submitButton($salesorder->isNewRecord ? 'Create' : 'Update', ['class' => $salesorder->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>









<?php
$script = <<< JS
//below is the fuction
//$('.update_data').on("keyup", function(){calculate_total();});
//$(':input').on('input propertychange',function(){calculate_total();});
//$(':text').on('input', function(){ calculate_total(); });
$(document).on('input', 'input:text', function() {calculate_sub_total(); calculate_total();});

//$("#salesitem-0-sales_item_qty").keyup(function(){
  //  alert("OK");
    //;
//});

function calculate_total(){
	var i=0;
	var f=0;
	var total=0;
	var temp=0;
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
				var quantity = $('#salesitem-'+i+'-sales_item_qty').val();
			
			if(isNaN(quantity))
				quantity=0;

			if($('#salesitem-'+i+'-sales_item_discount_value').val()=="" || $('#salesitem-'+i+'-sales_item_discount_value').val()==null)
				var price = $('#salesitem-'+i+'-sales_item_discount_value').attr("placeholder");
			else
				var price = $('#salesitem-'+i+'-sales_item_discount_value').val();
				if(isNaN(price))
					price=0;

			var sub_total = parseInt(price)*parseInt(quantity);
			
			$('#salesitem-'+i+'-sub_total').attr("placeholder",sub_total);
			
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


//Script to get item details on select an item
/*
$('#salesitem-0-item_id').change(function(){
	
	var id=this.id;
	var j=id.split("-");
	var c=j[1];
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
});

*/
JS;
$this->registerJs($script);
?>


