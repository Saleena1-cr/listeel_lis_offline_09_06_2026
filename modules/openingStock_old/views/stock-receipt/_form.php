<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

use kartik\select2\Select2;
use wbraganca\dynamicform\DynamicFormWidget;
use dosamigos\datepicker\DatePicker;

use app\modules\setup\models\Item;
use app\modules\distribution\models\Warehouse;
use app\modules\distribution\models\Branch;
use app\modules\setup\models\Itemuom;
use app\modules\setup\models\Uom;
use app\modules\setup\models\ItemType;
use app\modules\purchase\models\SupIteView;
/* @var $this yii\web\View */
/* @var $modelsStockReceipt app\modules\stock\models\StockReceipt */
/* @var $form yii\widgets\ActiveForm */
?>




<?php
// geting the valu after refresh
if(isset($_GET['no'])){
	$modelsStockReceipt->stock_receipt_no = $_GET['no'];
	if(isset($_SESSION['k']))
	$modelsStockReceipt->branch_id = $_SESSION['k'];
}
if(isset($_GET['truck']))
	$modelsStockReceipt->stock_receipt_truck_no = $_GET['truck'];

?>



<div class="stock-receipt-form">

    <?php $form = ActiveForm::begin(['id' => 'dynamic-form',
                       'options' => [
	                   'class' => 'form',
	                   //'enctype' => 'multipart/form-data'
	                   ],
					   ]); ?>


<div class = "row">
<!--	<div class="col-sm-2">
       <?= $form->field($modelsStockReceipt, 'stock_receipt_status')->textInput(['maxlength' => true]) ?>
</div>  -->
   <div class="col-sm-2">
       <?= $form->field($modelsStockReceipt, 'stock_receipt_no')->textInput(['maxlength' => true, 'placeholder' => "keep it blanck for auto assign"]) ?>
  </div>
  <!--  <div class="col-sm-2">
        <?= $form->field($modelsStockReceipt, 'purchase_order_id')->textInput() ?>
  </div> -->
  	 <div class="col-sm-2">
        <?php if(Yii::$app->user->can('admin')){
               echo $form->field($modelsStockReceipt, 'branch_id')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Branch::find()->all(),'id','branch_name'),
   				    'language' => 'en',
    			    'options' => [
    			    				'placeholder' => 'Select Branch',
    			    				'onchange' =>  '
								 					$.post("index.php?r=openingStock%2Fstock-receipt/selectbranch&id="+$(this).val(), function(data) {
												no = $("#stockreceipt-stock_receipt_no").val();

				     			              	truck= $("#stockreceipt-stock_receipt_truck_no").val();
				     			              	window.location.assign("index.php?r=openingStock%2Fstock-receipt/create&no="+no+"&truck="+truck);
				     			              });
											   '
    			    			 ],
				    'pluginOptions' => [
				        'allowClear' => true
				    ],

				])->label("Branch");


       }else{
                 $branch = Branch::findOne(['id' => Yii::$app->user->identity->branchs]);
                  echo $form->field($branch,'branch_name')->textInput(['readonly'=>true]);
                  $modelsStockReceipt->branch_id = $branch->id;
                  echo $form->field($modelsStockReceipt, 'branch_id')->hiddenInput()->label(false);

              }?>
                </div>
    <div class="col-sm-2">
    	<?= $form->field($modelsStockReceipt, 'stock_receipt_truck_no')->textInput(['maxlength' => true]) ?>
    </div>
    <div class="col-sm-2">
    	<?= $form->field($modelsStockReceipt, 'stock_receipt_remarks')->textInput(['maxlength' => true]) ?>
    </div>
</div>
	<!-- dynamic form start form here---------------->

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
                'model' => $modelsReceivedItem[0],
                'formId' => 'dynamic-form',
                'formFields' => [
							'id',
							'stock_receipt_id',
							'item_id',
							'warehouse_id',
							'def_item_uom',
							'def_item_qty',
							'alt_item_uom',
							'alt_item_qty',
						],
            ]); ?>

            <div class="container-items"><!-- widgetContainer -->
            	<div class="row">
            		        <div class="col-sm-2"><label class="control-label">Item Type</label></div>
                        	<div class="col-sm-2"><label class="control-label">Item name</label></div>
                        	<div class="col-sm-2"><label class="control-label">warehouse</label></div>
                        	<div class="col-sm-1"><label class="control-label">uom</label></div>
                          <div class="col-sm-1"><label class="control-label">price</label></div>
                        	<div class="col-sm-2"><label class="control-label">Quantity</label></div>
                  </div>
                  <?php foreach ($modelsReceivedItem as $i => $modelsReceivedItem): ?>


                  <div class="item panel panel-default"><!-- widgetBody -->

                        <?php
                            // necessary for update action.
                            if (! $modelsStockReceipt->isNewRecord) {
                                echo Html::activeHiddenInput($modelsReceivedItem, "[{$i}]id");
                            }
                        ?>

                     <div class="row">
                     	    <div class="col-sm-2">
                                <?= $form->field($modelsReceivedItem, "[{$i}]itemtype")->dropDownList(
								ArrayHelper :: map(ItemType::find()->all(),'id','item_type'),

								['prompt' => 'Select Item',
								 'onchange' =>  '  var itemid;
								 					$.post("index.php?r=openingStock%2Fstock-receipt/itemselect&id="+$(this).val(), function(data) {
																var j=id.split("-");
																var c=j[1];

																$("select#receiveditem-"+c+"-item_id").html(data);
																itemid = $("#receiveditem-"+c+"-item_id").val();
								 					           $.post("index.php?r=openingStock%2Fstock-receipt/uomdef&id="+itemid, function(data) {
																var j=id.split("-");
																var c=j[1];
																$("select#receiveditem-"+c+"-def_item_uom").html(data);


																$.post("index.php?r=openingStock%2Fstock-receipt/uomalt&id="+itemid, function(data) {
																var j=id.split("-");
																var c=j[1];
																$("select#receiveditem-"+c+"-alt_item_uom").html(data);
															    });

                                  $.post("index.php?r=openingStock/stock-receipt/getitemdetail&item_id="+itemid, function(data) {
                                                    var j=id.split("-");
                                                    var c=j[1];

                                                    var data = $.parseJSON(data);
                                                    var cost_price=parseFloat(data[0]);
                                                    $("#receiveditem-"+c+"-def_item_price").val(cost_price);
                                  });

															   });


															 });


											 '
								])->label(false) ?>
                            </div>
                            <div class="col-sm-2">
                               <?= $form->field($modelsReceivedItem, "[{$i}]item_id")->dropDownList(
								ArrayHelper :: map(Item::find()->all(),'id','item_code'),
								[
								'prompt' => 'Select Item',
								'onchange' =>  '
								 					$.post("index.php?r=openingStock%2Fstock-receipt/uomdef&id="+$(this).val(), function(data) {
																var j=id.split("-");
																var c=j[1];
																$("select#receiveditem-"+c+"-def_item_uom").html(data);

															 });


													$.post("index.php?r=openingStock%2Fstock-receipt/uomalt&id="+$(this).val(), function(data) {
																		var j=id.split("-");
																		var c=j[1];
																		$("select#receiveditem-"+c+"-alt_item_uom").html(data);
																	    });


                          $.post("index.php?r=openingStock/stock-receipt/getitemdetail&item_id="+$(this).val(), function(data) {
                                                    var j=id.split("-");
                                                    var c=j[1];

                                                    var data = $.parseJSON(data);
                                                    var cost_price=parseFloat(data[0]);
                                                    $("#receiveditem-"+c+"-def_item_price").val(cost_price);
                                  });
											   '
								])->label(false) ?>
                            </div>
                            <div class="col-sm-2">
                                <?php
                                if(isset($_SESSION['k']))
								{
									$k = $_SESSION['k'];
								}else
									{
										$k = $modelsStockReceipt->branch_id;
									}
								 echo $form->field($modelsReceivedItem, "[{$i}]warehouse_id")->dropDownList(
								ArrayHelper :: map(Warehouse::findAll(['branch_id' => $k ]),'id','warehouse_name'),
								[
								'prompt' => 'Select Warehouse',
								])->label(false); ?>
                            </div>
                            <div class="col-sm-1">
                            	<div class = "row">
                                <?php
								                 echo $form->field($modelsReceivedItem, "[{$i}]def_item_uom")->dropDownList(
        													ArrayHelper::map(Uom::find()->all(),'id','uom_code'),
        													[
        														'prompt'=>'Select uom',
        													])->label(false)  ; ?>
                                </div>
                                <div class = "row">
                               <!-- <?= $form->field($modelsReceivedItem, "[{$i}]alt_item_uom")->dropDownList(
													ArrayHelper::map(Uom::find()->all(),'id','uom_code'),
													[
														'prompt'=>'Select uom',
													])->label(false); ?> -->
                            </div>
                            </div>
                            <div class="col-sm-1">
                              <?= $form->field($modelsReceivedItem, "[{$i}]def_item_price")->textInput(['maxlength' => true, 'readonly' => true, 'class' => 'form-control'])->label(false) ?>
                            </div>


                            <div class="col-sm-2">
                            	<div class = "row">
                                <?= $form->field($modelsReceivedItem, "[{$i}]def_item_qty")->textInput(['maxlength' => true, 'class' => 'form-control'])->label(false) ?>
                                </div>
                                <div>
								<?php echo $form->field($modelsReceivedItem, "[{$i}]sub_total")->textInput(['maxlength' => true, 'readonly' => true, 'class' => 'form-control']);  ?>
                                <!--<?= $form->field($modelsReceivedItem, "[{$i}]alt_item_qty")->textInput(['maxlength' => true, 'class' => 'form-control'])->label(false) ?> -->
                            </div>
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



    <div class="form-group">
        <?= Html::submitButton($modelsStockReceipt->isNewRecord ? 'Create' : 'Update', ['class' => $modelsStockReceipt->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>


<?php
$script = <<< JS
$(document).on('input', 'input:text', function() { calculate_total();});


function calculate_total(){
    var i=0;
    var f=0;
    var total=0;
    var temp=0;
    var net=0;
    while(f==0)
        {
        if(king = $('#receiveditem-'+i+'-def_item_price').val())
            {
				var qty = $('#receiveditem-'+i+'-def_item_qty').val();
				var price = $('#receiveditem-'+i+'-def_item_price').val();
             var temp =  parseFloat(qty) * parseFloat(price);

            if(isNaN(temp)){
                $('#receiveditem-'+i+'-sub_total').val("0");
            }else{
				$('#receiveditem-'+i+'-sub_total').val(temp);
			}
            i=i+1;
            }
        else
            {
            f=1;
            }
        }
 
}

JS;
$this->registerJs($script);
?>
