<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;


use kartik\select2\Select2;
use wbraganca\dynamicform\DynamicFormWidget;
use dosamigos\datepicker\DatePicker;

use app\modules\purchase\models\PurchaseOrder;
use app\modules\purchase\models\PurchaseOrderItem;
use app\modules\purchase\models\Model;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;
use app\modules\setup\models\Supplier;
use app\modules\setup\models\Itemuom;

/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\Purchaseorder */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="purchaseorder-form">

    <?php $form = ActiveForm::begin(['id' => 'dynamic-form',
                       'options' => [
	                   'class' => 'form',
	                   //'enctype' => 'multipart/form-data'
	                   ],
	                ]); ?>
 
    <div class = "row">
    	<div class="row col-sm-5" style="float:right"> 
   <!-- <?= $form->field($model, 'id')->textInput() ?>

    <?= $form->field($model, 'financial_year_id')->textInput() ?> -->
    
    <div class = "row">
    <?= $form->field($model, 'purchase_order_no')->textInput(['maxlength' => true]) ?>
     </div>
     
    <!-- <div class = "row">
    <?= $form->field($model, 'purchase_order_date')->textInput() ?>
	 </div> -->
	 
    <div class = "row">
    <?= $form->field($model, 'purchase_order_status')->textInput(['maxlength' => true]) ?>
	 </div>
	 
   <div class = "row">
    <?= $form->field($model, 'purchase_order_expected_date')->widget(
									    DatePicker::className(), [
									        // inline too, not bad
									         'inline' => FALSE, 
									         // modify template for custom rendering
									        //'template' => '<div class="well well-sm" style="background-color: #fff; width:250px">{input}</div>',
									        'clientOptions' => [
									            'autoclose' => true,
									            'format' => 'dd-M-yyyy'
									        ]
									]);?>
 	 </div>
  <!-- <?= $form->field($model, 'purchase_order_amount')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'purchase_order_balance_amt')->textInput(['maxlength' => true]) ?> -->
    <div class = "row">
    <?= $form->field($model, 'supplier_id')->widget(Select2::classname(), [
					    			    'data' => ArrayHelper :: map(Supplier::find()->all(),'id','supplier_name'),
					   				    'language' => 'en',
					    			    'options' => ['placeholder' => 'Supplier Name',
					    			    			  'onchange'=>'
										     			              $.post("index.php?r=purchase/purchase-order/itemlist&id="+$(this).val(),function(data) {
										     			              $("select#purchaseorderitem-"+0+"-item_id").html(data);})'
											  	],
									    'pluginOptions' => [
									        'allowClear' => true
									    ],
									]);?>
   	 </div>
   <!--
    <?= $form->field($model, 'purchase_order_updated_by')->textInput(['maxlength' => true]) ?>

   
    <?= $form->field($model, 'purchase_order_updated_on')->textInput() ?>

    <?= $form->field($model, 'purchase_order_update_ops')->textInput(['maxlength' => true]) ?> -->
   <div class="row">
    <?= $form->field($model, 'purchase_order_remarks')->textInput(['maxlength' => true]) ?>
    </div>
   </div>
   </div>
    <!--- dynamic form start from here ------------------->
    
    
 <div class = "row">
     <div class="panel panel-default">
        <div class="panel-heading"><h4><i class="glyphicon glyphicon-envelope"></i> purchase </h4></div>
             <?php DynamicFormWidget::begin([
                'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                'widgetBody' => '.container-items', // required: css class selector
                'widgetItem' => '.item', // required: css class
                'limit' => 100, // the maximum times, an element can be cloned (default 999)
                'min' => 1, // 0 or 1 (default 1)
                'insertButton' => '.add-item', // css class
                'deleteButton' => '.remove-item', // css class
                'model' => $modelsPurchaseOrderItem[0],
                'formId' => 'dynamic-form',
                'formFields' => [
            'id',
            'purchase_order_id',
            'item_id',
            'purchase_order_item_uom',
            'purchase_order_item_qty',
            'purchase_order_item_rate',
            'sub_total',
                ],
            ]); ?>

            <div class="container-items"><!-- widgetContainer -->
            	<div class="row">
                        	<div class="col-sm-2"><label class="control-label">Item name</label></div>
                        	<div class="col-sm-2"><label class="control-label">Uom</label></div>
                        	<div class="col-sm-2"><label class="control-label">Item Price</label></div>
                        	<div class="col-sm-2"><label class="control-label">Quantity</label></div>
                        	<div class="col-sm-2"><label class="control-label">Sub-Total</label></div>
                        </div>
            <?php foreach ($modelsPurchaseOrderItem as $i => $modelsPurchaseOrderItem): ?>
                                     
                  <div class="item panel panel-default"><!-- widgetBody -->
               
                        <?php
                            // necessary for update action.
                            if (! $model->isNewRecord) {
                                echo Html::activeHiddenInput($modelsPurchaseOrderItem, "[{$i}]id");
                            }
                        ?>
                        
                       <div class="row">                     
                            <div class="col-sm-2">
                                <?= $form->field($modelsPurchaseOrderItem, "[{$i}]item_id")->dropDownList(
								ArrayHelper :: map(Item::find()->all(),'id','item_code'),
								
								['prompt' => 'Select Item',
								 'onchange'=>'
											 	$.post("index.php?r=purchase/purchase-order/getitemdetail&item_id="+$(this).val(), function(data) {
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
																$("#purchaseorderitem-"+c+"-purchase_order_item_rate").attr("placeholder",sale_price);
																
																var quantity=$("#purchaseorderitem-"+c+"-purchase_order_item_qty").val();
																if(isNaN(quantity))
																	quantity=0;
																if(quantity=="" || quantity==null)
																	quantity=0;
									                                                                                                 
																var sub_total=sale_price*quantity;
																$("#purchaseorderitem-"+c+"-sub_total").attr("placeholder",sub_total);

															 });
															$.post("index.php?r=purchase/purchase-order/uomlist&id="+$(this).val(), function(data) {
																var j=id.split("-");
																var c=j[1];
																$("select#purchaseorderitem-"+c+"-purchase_order_item_uom").html(data);

															 });
											 															 
															 
															function calculate_total(){
																var i=0;
																var f=0;
																var total=0;
																var temp=0;
																while(f==0)
																	{
																	if(temp= $("#purchaseorderitem-"+i+"-sub_total").attr("placeholder"))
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
						
																$("#purchaseorder-purchase_order_amount").attr("value",total);
															}
															calculate_total();														 
															 '
															 
													])->label(false);
								                   ?>
							    
							    
							    
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($modelsPurchaseOrderItem, "[{$i}]purchase_order_item_uom")->dropDownList(
													ArrayHelper::map(Uom::find()->all(),'id','uom_code'),
													[
														'prompt'=>'Select Item',
														'title'=>'purchaseorderitem-0-item_id',
														'onchange'=>'
															var j=id.split("-");
															var c=j[1];
															var itemid=$("#purchaseorderitem-"+c+"-item_id").val();
															$.post("index.php?r=purchase/purchase-order/getitemdetail&item_id="+itemid, function(data) {
																var j=id.split("-");
																var c=j[1];
																var itemid=$("#purchaseorderitem-"+c+"-item_id").val();
																var data = $.parseJSON(data);
																if($(id).val()==data.item_def_uom)
																	{
																	alert("Default");
																	var cost_price=data.item_def_cost_price;
																	if(cost_price=="" || cost_price==null)
																		cost_price=0;
																	var mark_up=data.item_def_mark_up;
																	if(mark_up=="" || mark_up==null)
																		mark_up=0;
																	var sale_price=parseInt(cost_price)+parseInt(mark_up);
																	$("#purchaseorderitem-"+c+"-purchase_order_item_rate").attr("placeholder",sale_price);
																
																	var quantity=$("#purchaseorderitem-"+c+"-purchase_order_item_qty").val();
																	if(isNaN(quantity))
																		quantity=0;
																	if(quantity=="" || quantity==null)
																		quantity=0;
																
																	var sub_total=sale_price*quantity;
																	$("#purchaseorderitem-"+c+"-sub_total").attr("placeholder",sub_total);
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
																	$("#purchaseorderitem-"+c+"-purchase_order_item_rate").attr("placeholder",sale_price);
																
																	var quantity=$("#purchaseorderitem-"+c+"-purchase_order_item_qty").val();
																	if(isNaN(quantity))
																		quantity=0;
																	if(quantity=="" || quantity==null)
																		quantity=0;
																
																	var sub_total=sale_price*quantity;
																	$("#purchaseorderitem-"+c+"-sub_total").attr("placeholder",sub_total);
																	}
															 });															 
function calculate_total(){
	var i=0;
	var f=0;
	var total=0;
	var temp=0;
	while(f==0)
		{
		if(temp= $("#purchaseorderitem-"+i+"-sub_total").attr("placeholder"))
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
	$("#purchaseorder-purchase_order_amount").attr("value",total);
}
calculate_total();'
															 
													])->label(false);


								 ?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($modelsPurchaseOrderItem, "[{$i}]purchase_order_item_rate")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'item rate'])->label(false) ?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($modelsPurchaseOrderItem, "[{$i}]purchase_order_item_qty")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Quantity'])->label(false) ?>
                            </div>
                            <div class="col-sm-2">
                            <!--
                            	<label class="control-label">Sub-Total</label>
                                <span id="<?php echo "purchaseorderitem-".$i."-sub_total";?>" class="form-control">0</span>
                            -->
                            	<?= $form->field($modelsPurchaseOrderItem, "[{$i}]sub_total")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Sub-Total','readonly'=>true])->label(false) ?>
                            </div>
                            
                            <div class="col-1" style="margin-top:5px">
                        	    <button type="button" class="remove-item btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
                        	</div>
                        </div><!-- .row -->
                        </div><!-- widgetbody -->
                         </div><!-- widgetContainer -->
                        <div class="col-1" style="margin-top:5px">
                         <button type="button" class="add-item btn btn-success btn-xs" id = "yo"><i class="glyphicon glyphicon-plus"></i></button>
                        </div>
                       
                <!-- </div> -->
            <?php endforeach; ?>
            </div>
            <?php DynamicFormWidget::end(); ?>
        </div>
      </div>
    </div>
    
    <div class = "row">
    <div class="row col-sm-5" style="float:right"> 	
    <?= $form->field($model, 'purchase_order_amount')->textInput(['maxlength' => true,'readonly'=>true,]) ?>
    </div>
    </div>
    <div class = "row">
   <div class="row col-sm-5" style="float:right">
    <?= $form->field($model, 'purchase_order_balance_amt')->textInput(['maxlength' => true,'readonly'=>true,]) ?>
    </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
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

//$("#purchaseorderitem-0-purchase_order_item_qty").keyup(function(){
  //  alert("OK");
    //;
//});


$("#yo").click(function() {
	k=0;
	i=0;
	while(k==0)
		{
		if(temp=$("#purchaseorderitem-"+i+"-item_id").val())
			{
			i=i+1;
			}
		else
			{
			k=1;
			}
		}
	$.post("index.php?r=purchase/purchase-order/itemlist&id="+$("#purchaseorder-supplier_id").val(),function(data) {
	$("select#purchaseorderitem-"+i+"-item_id").html(data)})
});



function calculate_total(){
	var i=0;
	var f=0;
	var total=0;
	var temp=0;
	while(f==0)
		{
		if(temp= $('#purchaseorderitem-'+i+'-sub_total').attr("placeholder"))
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
	$('#purchaseorder-purchase_order_amount').attr('value',total);
}

function calculate_sub_total()
{
	var i=0;
	var f=0;
	while(f==0)
		{
		if($('#purchaseorderitem-'+i+'-item_id').val())
			{
			if($('#purchaseorderitem-'+i+'-purchase_order_item_qty').val()=="" || $('#purchaseorderitem-'+i+'-purchase_order_item_qty').val()==null)
				var quantity = $('#purchaseorderitem-'+i+'-purchase_order_item_qty').attr("placeholder");
			else
				var quantity = $('#purchaseorderitem-'+i+'-purchase_order_item_qty').val();
			
			if(isNaN(quantity))
				quantity=0;

			if($('#purchaseorderitem-'+i+'-purchase_order_item_rate').val()=="" || $('#purchaseorderitem-'+i+'-purchase_order_item_rate').val()==null)
				var price = $('#purchaseorderitem-'+i+'-purchase_order_item_rate').attr("placeholder");
			else
				var price = $('#purchaseorderitem-'+i+'-purchase_order_item_rate').val();
				if(isNaN(price))
					price=0;

			var sub_total = parseInt(price)*parseInt(quantity);
			
			$('#purchaseorderitem-'+i+'-sub_total').attr("placeholder",sub_total);
			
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
	var itemid='#purchaseorderitem-'+c+'-item_id';
	var showprice='#purchaseorderitem-'+c+'-purchase_order_item_price';
	//var item_value = $(itemid).val();
	var item_value = this.value;

	if(item_value=="")
		{
		$(showprice).attr('value',0);
		exit();
		}
	
	//alert(showprice);
	$.get('index.php?r=purchase/purchase-order/get-item-detail',{ item_id : item_value }, function(data){
		var data = $.parseJSON(data);
		//alert(data.item_def_show_price);
		
		$(showprice).attr('value',data.item_def_show_price);
		
		});
	
calculate_total();
}

window.onload=calculate_sub_total();


//Script to get item details on select an item
/*
$('#purchaseorderitem-0-item_id').change(function(){
	
	var id=this.id;
	var j=id.split("-");
	var c=j[1];
	var itemid='#purchaseorderitem-'+c+'-item_id';
	var showprice='#purchaseorderitem-'+c+'-purchase_order_item_price';
	//var item_value = $(itemid).val();
	var item_value = this.value;

	if(item_value=="")
		{
		$(showprice).attr('value',0);
		exit();
		}
	
	//alert(showprice);
	$.get('index.php?r=purchase/purchase-order/get-item-detail',{ item_id : item_value }, function(data){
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
>
