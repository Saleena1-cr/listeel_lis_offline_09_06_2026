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
use app\modules\purchase\models\PurchasePayment;
use app\modules\setup\models\Itemtax;
use app\modules\purchase\models\SupIteView;


/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\Purchaseorder */
/* @var $form yii\widgets\ActiveForm */
?>

<?php
// geting the valu after refresh
if(isset($_GET['no'])){
	$model->purchase_order_no = $_GET['no'];
	if(isset($_SESSION['k']))
	$model->supplier_id = $_SESSION['k'];
}
if(isset($_GET['date']))
	$model->purchase_order_expected_date = $_GET['date'];

?>




<div class="purchaseorder-form">

    <?php $form = ActiveForm::begin(['id' => 'dynamic-form',
                       'options' => [
	                   'class' => 'form',
	                   //'enctype' => 'multipart/form-data'
	                   ],
	                ]); ?>

<!--	<?= $form->errorSummary($model); ?> -->

    <div class = "row">
    	<div class="row col-sm-5" style="float:right">
     <?= $form->field($model, 'id')->hiddenInput()->label(false); ?>

    <!--   <?= $form->field($model, 'financial_year_id')->textInput() ?> -->

    <div class = "row">
    <?= $form->field($model, 'purchase_order_no')->textInput(['maxlength' => true,'placeholder'=>'keep blank for autogeneration']) ?>
     </div>

    <!-- <div class = "row">
    <?= $form->field($model, 'purchase_order_date')->textInput() ?>
	 </div> -->

   <div class = "row">
    <?= $form->field($model, 'purchase_order_expected_date')->widget(
									    DatePicker::className(), [
									        // inline too, not bad
									         'inline' => FALSE,
									         // modify template for custom rendering
									        //'template' => '<div class="well well-sm" style="background-color: #fff; width:250px">{input}</div>',
									        'clientOptions' => [
									            'autoclose' => true,
									            'format' => 'yyyy-mm-dd'
									        ]
									]);?>
 	 </div>
	 
	
  <!-- <?= $form->field($model, 'purchase_order_amount')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'purchase_order_balance_amt')->textInput(['maxlength' => true]) ?> -->
    <div class = "row">
     <?php
	   if($model->purchase_order_update_ops == "ADD"){
					echo $form->field($model, 'supplier_id')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Supplier::findAll(['supplier_active_status' => 'y']),'id','supplier_name'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'supplier',
    			    			  'onchange'=>'
				     			        $.post("index.php?r=purchase/purchase-order/itemlist&id="+$(this).val(),function(data) {
				     			            no = $("#purchaseorder-purchase_order_no").val();
				     			            date = $("#purchaseorder-purchase_order_expected_date").val();
				     			            window.location.assign("index.php?r=purchase/purchase-order/create&no="+no+"&date="+date);
				     			        });
											  '
											  	],
				    'pluginOptions' => [
				        'allowClear' => true
				    ],

					]);}
					else{
						echo $form->field($model, 'supplier_id')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Supplier::find()->all(),'id','supplier_name'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'supplier',
    			    			  'onchange'=>'
				     			              $.post("index.php?r=purchase/purchase-order/itemlist&id="+$(this).val(),function(data) {
				     			              	no = $("#purchaseorder-purchase_order_no").val();
												id = $("#purchaseorder-id").val();
				     			              	date = $("#purchaseorder-purchase_order_expected_date").val();
				     			              	window.location.assign("index.php?r=purchase/purchase-order/update&id="+id+"&no="+no+"&date="+date);
				     			              });
											  '
											  	],
				    'pluginOptions' => [
				        'allowClear' => true
				    ],

					]);

					}?>
   	 </div>
	 <div class = "row">
		<div class='col-md-6'>
		<?= $form->field($model, 'purchase_order_status')->textInput(['maxlength' => true, 'readonly'=>true]) ?>
		</div>
		
		<div class='col-md-6'>
		<?= $form->field($model, 'tax_type')->dropDownList(['' => '--Select--', '1' => 'IGST', '2' => 'CGST/SGST',],[
			'onchange' => ' 
				var type = $(this).val();
				var i = 0;
				var foo = true;
				var item, factoryPrice;
				/* <!-- while ( foo ) {
					if ( item = $("#purchaseorderitem-"+i+"-item_id").val() ) {
						/* factoryPrice = $("#purchaseorderitem-"+i+"-purchase_order_item_factory_rate").val(); */
						$.post("index.php?r=purchase/purchase-order/tax-rates&id="+item+"&type="+type, function (data) {
							alert(data);
							$("#purchaseorderitem-"+i+"-tax_rate").val(data);
						});
						i++;
					} else {
						foo = false;
					}
				} --> */
			'
		]) ?>
		</div>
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


<!--------------------------------------------- dynamic form start from here------------------------------------------------------>


 <div class = "row" style='width: 1300px; margin-left: -80px;'>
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
            'purchase_order_item_factory_rate',
            'purchase_order_item_rate',
            'sub_total',
                ],
            ]); ?>

            <div class="container-items"><!-- widgetContainer -->
            	<div class="row" >
                        	<div class="col-sm-2"><label class="control-label">Item name</label></div>
                        	<div class="col-sm-1" style='width: 160px;'><label class="control-label">Uom</label></div>
                        	<div class="col-sm-1" style='width: 160px;'><label class="control-label">Factory Price</label></div>
                        	
							<div class="col-sm-1" style='width: 160px;'><label class="control-label">Tax Rate</label></div>
                        	<div class="col-sm-1" style='width: 160px;'><label class="control-label">Quantity</label></div>
							
                        	<div class="col-sm-1" style='width: 160px;'><label class="control-label">Sub-Total</label></div>
							<div class="col-sm-1" style='width: 160px;'><label class="control-label">Cost Price</label></div>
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
                            <?php
                                if(isset($_SESSION['k']))
								{
									$k = $_SESSION['k'];
								}else
									{
										$k = $model->supplier_id;
									}
                                echo $form->field($modelsPurchaseOrderItem, "[{$i}]item_id")->dropDownList(
								ArrayHelper :: map(SupIteView::findAll(['supplier_id'=>$k]),'id','item_code'),

								['prompt' => 'Select Item',
								 'onchange'=>'  var j=id.split("-");
												var c=j[1];
												
												var taxType = $("#purchaseorder-tax_type").val();
												
												taxType = parseInt(taxType);
												
												if ( isNaN(taxType) ) {
													alert("Choose Tax Type");
												}
												
												if ( !(isNaN(taxType)) ) {
													$.post("index.php?r=purchase/purchase-order/tax-rates&id="+$(this).val()+"&type="+taxType+"&fprice="+0, function(data) {
														if ( data ) {
															$("#purchaseorderitem-"+c+"-tax_rate").val(data);
														} else {
															
														}
													});
												}
												$("#purchaseorderitem-"+c+"-purchase_order_item_rate").attr("placeholder",0);
											 	$.post("index.php?r=purchase/purchase-order/getitemdetail&item_id="+$(this).val()+"&uom_id=0", function(data) {
													var j=id.split("-");
													var c=j[1];
													var data = $.parseJSON(data);
													var cost_price=data.item_factory_price;
													if(cost_price=="" || cost_price==null)
													cost_price=0;
													var item_price = parseFloat(cost_price);
													$("#purchaseorderitem-"+c+"-purchase_order_item_factory_rate").attr("placeholder",cost_price);

													$("#purchaseorderitem-"+c+"-purchase_order_item_rate").attr("placeholder",data.item_cost_price);

													var quantity=$("#purchaseorderitem-"+c+"-purchase_order_item_qty").val();
																
													if(isNaN(quantity))
														quantity=0;
													if(quantity=="" || quantity==null)
														quantity=0;

													var sub_total=cost_price*quantity;
													$("#purchaseorderitem-"+c+"-sub_total").attr("placeholder",sub_total);

												});
												$.post("index.php?r=purchase/purchase-order/uomlist&id="+$(this).val(), function(data) {
													var j=id.split("-");
													var c=j[1];
													$("select#purchaseorderitem-"+c+"-purchase_order_item_uom").html(data);

													calculate_total();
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
															total = parseFloat(total)+parseFloat(temp);
															i=i+1;
															}
														else
															{
															f=1;
															}
													}
													$("#purchaseorder-purchase_order_amount").attr("value",total);
												}

											 '
							])->label(false); ?>

                            </div>
                            <div class="col-sm-1" style='width: 160px;'>
                                <?= $form->field($modelsPurchaseOrderItem, "[{$i}]purchase_order_item_uom")->dropDownList(
									ArrayHelper::map(Uom::findAll(['id'=>$modelsPurchaseOrderItem->purchase_order_item_uom]),'id','uom_code'), [
										'prompt'=>'Select Item',
										'title'=>'purchaseorderitem-0-item_id',
										'onchange'=>'
											var j=id.split("-");
											var c=j[1];
											var itemid=$("#purchaseorderitem-"+c+"-item_id").val();
											$.post("index.php?r=purchase/purchase-order/getitemdetail&item_id="+itemid+"&uom_id="+$(this).val(), function(data) {
												var j=id.split("-");
												var c=j[1];
												var itemid=$("#purchaseorderitem-"+c+"-item_id").val();
												var data = $.parseJSON(data);
												var idvalue=parseFloat($("#"+id).val());
												var datavalue=parseFloat(data.item_def_uom);
												var cost_price=data.item_factory_price;
												if(cost_price=="" || cost_price==null)
													cost_price=0;
												var item_price = parseFloat(cost_price);
												$("#purchaseorderitem-"+c+"-purchase_order_item_rate").attr("placeholder",data.item_cost_price);

												var quantity=$("#purchaseorderitem-"+c+"-purchase_order_item_qty").val();
												if(isNaN(quantity))
													quantity=0;
												if(quantity=="" || quantity==null)
													quantity=0;

												var sub_total=cost_price*quantity;
												$("#purchaseorderitem-"+c+"-sub_total").attr("placeholder",sub_total);
												calculate_total();
											});
											function calculate_total(){
												var i=0;
												var f=0;
												var total=0;
												var temp=0;
												while(f==0)
												{
													if(temp= $("#purchaseorderitem-"+i+"-sub_total").attr("placeholder")) {
														if(isNaN(temp))
															temp=0;
														total = parseFloat(total)+parseFloat(temp);
														i=i+1;
													} else {
														f=1;
													}
												}
												$("#purchaseorder-purchase_order_amount").attr("value",total);
											}
											calculate_total();'

																													])->label(false);


																								 ?>
                            </div>
                            <div class="col-sm-1" style='width: 160px;'>
                                <?= $form->field($modelsPurchaseOrderItem, "[{$i}]purchase_order_item_factory_rate")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'item  Factory rate',

                                	'onchange'=>'  
                                				var temp=$(this).attr("id");
                                				var j=temp.split("-");
												var c=j[1];
												
												var taxType = $("#purchaseorder-tax_type").val();
												/*alert(taxType);
												die();*/
												var id = $("#purchaseorderitem-"+c+"-item_id").val();
												
												taxType = parseInt(taxType);
												
												if ( isNaN(taxType) ) {
													alert("Choose Tax Type");
												}
												
												if ( !(isNaN(taxType)) ) {
													$.post("index.php?r=purchase/purchase-order/tax-rates&id="+id+"&type="+taxType+"&fprice="+$(this).val(), function(data) {
														if ( data ) {
															$("#purchaseorderitem-"+c+"-tax_rate").val(data);
														} else {
															
														}
													});
												}

												'])->label(false) ?>
                            </div>
							
							<div class="col-sm-1" style='width: 160px;'>
                                <?= $form->field($modelsPurchaseOrderItem, "[{$i}]tax_rate")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Tax Rate', 'readonly' => 'true'])->label(false) ?>
                            </div>
							
                            <div class="col-sm-1" style='width: 160px;'>
                                <?= $form->field($modelsPurchaseOrderItem, "[{$i}]purchase_order_item_qty")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Quantity'])->label(false) ?>
                            </div>
                            <div class="col-sm-1" style='width: 160px;'>
                            <!--
                            	<label class="control-label">Sub-Total</label>
                                <span id="<?php echo "purchaseorderitem-".$i."-sub_total";?>" class="form-control">0</span>
                            -->
                            	<?= $form->field($modelsPurchaseOrderItem, "[{$i}]sub_total")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Sub-Total','readonly'=>true])->label(false) ?>	
								
                            </div>

							<div class="col-sm-1" style='width: 160px;'>
                                <?= $form->field($modelsPurchaseOrderItem, "[{$i}]purchase_order_item_rate")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'item Cost'])->label(false) ?>
                            </div>

                            <div class="col-1" style="margin-top:5px">
                            	<button type="button" class="add-item btn btn-success btn-xs" ><i class="glyphicon glyphicon-plus"></i></button>
                        	    <button type="button" class="remove-item btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
                        	</div>

                        </div><!-- .row -->
                        </div><!-- widgetbody -->
                <!-- </div> -->
            <?php endforeach; ?>
            </div><!-- .widgetcontent -->
            <?php DynamicFormWidget::end(); ?>
        </div>
        </div>



<!-----------------------------------------------dynamic form end here-------------------------------------------------------------->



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
        <?= Html::submitButton($model->isNewRecord ? ' Save ' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'onclick' => ' return confirm("are you sure");' ])?>
    </div>

    <?php ActiveForm::end(); ?>

</div>


<?php
$script = <<< JS

$(document).on('input', 'input:text', function() {calculate_sub_total(); calculate_total();});

function defaulvalue()
{
	var i=0;
	var f=0;
	while(f==0)
		{
		if(itemvalue=$('#purchaseorderitem-'+i+'-item_id').val())
			{
			price=$('#purchaseorderitem-'+i+'-purchase_order_item_rate').val();
			if(price!=="" || price!==null){
			    $('#purchaseorderitem-'+i+'-purchase_order_item_rate').attr("placeholder",price);
			}
			$('#purchaseorderitem-'+i+'-item_id').attr("value","");
			$('#purchaseorderitem-'+i+'-purchase_order_item_rate').attr("value","");
			$('#purchaseorderitem-'+i+'-sub_total').attr("value","");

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
	while(f==0) {
		if(temp= $('#purchaseorderitem-'+i+'-sub_total').attr("placeholder")) {
			if(isNaN(temp))
				temp=0;

			if(temp=="" || temp==null)
				temp=0;
			total = parseFloat(total)+parseFloat(temp);
			i=i+1;
		} else {
			f=1;
		}
	}
	$('#purchaseorder-purchase_order_amount').attr('value',total);

	var amount=$("#purchaseorder-purchase_order_amount").val();

	$('#purchaseorder-purchase_order_balance_amt').attr('value',amount);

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

			if($('#purchaseorderitem-'+i+'-purchase_order_item_factory_rate').val()=="" || $('#purchaseorderitem-'+i+'-purchase_order_item_factory_rate').val()==null)
				var price = $('#purchaseorderitem-'+i+'-purchase_order_item_factory_rate').attr("placeholder");
			else
				var price = $('#purchaseorderitem-'+i+'-purchase_order_item_factory_rate').val();
			if(isNaN(price))
				price=0;

			if($('#purchaseorderitem-'+i+'-tax_rate').val()=="" || $('#purchaseorderitem-'+i+'-tax_rate').val()==null)
				var tax = $('#purchaseorderitem-'+i+'-tax_rate').attr("placeholder");
			else
				var tax = $('#purchaseorderitem-'+i+'-tax_rate').val();
			if(isNaN(price))
				price=0;
				
			//var sub_total = (parseFloat(price) + parseFloat(tax)) * parseFloat(quantity);
			var sub_total = parseFloat(price) * parseFloat(quantity);
			$('#purchaseorderitem-'+i+'-sub_total').attr("placeholder",sub_total.toFixed(2));

			i=i+1;
			}
		else
			{
			f=1;
			}
		}


}


window.onload=calculate_sub_total();
//window.onload=defaulvalue();
window.onload=calculate_total();


JS;
$this->registerJs($script);
?>

