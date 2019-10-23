<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;

use kartik\select2\Select2;
use wbraganca\dynamicform\DynamicFormWidget;
use dosamigos\datepicker\DatePicker;

use app\modules\setup\models\Item;
use app\modules\setup\models\TruckAssign;
use app\modules\setup\models\Truck;
use app\modules\setup\models\Driver;
use app\modules\distribution\models\Warehouse;
use app\modules\distribution\models\Branch;
use app\modules\setup\models\Itemuom;
use app\modules\setup\models\Uom;
use app\modules\sales\models\SalesOrderOnline;

use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $model app\modules\stockDelivery\models\StockDelivery */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="stock-delivery-form">

    <?php $form = ActiveForm::begin(['id' => 'dynamic-form',
                       'options' => [
	                   'class' => 'form',
	                   //'enctype' => 'multipart/form-data'
	                   ],
					   ]); ?>

	<?php
		$online = $modelSalesOrder->online;
		$modelOnline = SalesOrderOnline::findOne(['sales_order_no' => $modelSalesOrder->sales_order_no]);
		if ( $online == 'Y' ) {
			//echo 'boom';
		}
	?>
	
	<div class="row">
       <?= $form->field($modelsStockDelivery, 'k')->hiddenInput()->label(false); ?>
    </div>
	<div class = "row">
	<!--    <?php echo $form->errorSummary($modelsStockDelivery); ?>
      <?php echo $form->errorSummary($modelsDeliveredItem); ?> -->

	<div class="col-sm-2">
       <?= $form->field($modelsStockDelivery, 'display_status')->textInput(['maxlength' => true, 'readonly'=>true]) ?>
    </div>

	<div class="col-sm-2">
        <?= $form->field($modelSalesOrder, 'sales_order_no')->textInput(['readonly'=>true]) ?>
    </div>
    <div class="col-sm-2">
       <?php //if(Yii::$app->user->can('admin')){
                $modelsStockDelivery->branch_id = null;
                echo $form->field($modelsStockDelivery, 'branch_id')->widget(Select2::classname(), [
                    'data' => ArrayHelper :: map(Branch::find()->all(),'id','branch_name'),
                    'language' => 'en',
                    'options' => ['placeholder' => 'Select Branch',
                                  'onchange'=>'
										var count = $("#stockdelivery-k").val();
										$.post("index.php?r=stockDelivery/stock-delivery/itemlist&id="+$(this).val(),function(data) {
												for(var i=0;i<count;i++){
												$("select#delivereditem-"+i+"-warehouse_id").html(data);
												}
										});
                                    '
                                 ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],

                ])->label("Branch");
                /* }else{
                    echo $form->field($modelsStockDelivery, 'display_branch')->textInput(['readonly'=>true])->label("Branch");
                    echo $form->field($modelsStockDelivery, 'branch_id')->hiddenInput()->label(false);
                } */
                ?>
		</div>
	
	
    <div class="col-sm-3">
    	<?= $form->field($modelsStockDelivery, 'stock_delivery_remarks')->textInput(['maxlength' => true]) ?>
    </div>
</div>


<div class='row'>
	<div class='col-md-2'>
	<?php echo $form->field($modelsStockDelivery, 'delivery_truck_no')->dropDownList(['Y' => 'Yes', 'N' => 'No'])->label('Delivery Truck?'); ?>
		<?php  /* $form->field($modelsStockDelivery, 'delivery_truck_no')->widget(Select2::classname(), [
                'data' => ArrayHelper :: map(TruckAssign::find()->all(),'truck_id','truck_id'),
				'options' => ['placeholder' => 'Select Truck',
                                'onchange'=>'
									var truckId = $(this).val();
									$.post("index.php?r=sales/sales-order-online/truck&id="+truckId, function(data) {
										alert(data);
									});
								',
				]
			]) */ ?>
			<?php  /* $form->field($modelsStockDelivery, 'delivery_truck_no')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(TruckAssign::findAll(['status' => 1]),'registration','registration'),
				'options' => ['placeholder' => 'Select Truck',
					'onchange'=>'
						var truckId = $(this).val();
						$.post("index.php?r=sales/sales-order-online/truck-driver&id="+truckId, function(data) {
							//alert(data);
							$("select#stockdelivery-driver_id").html(data);
						});
					',
				],
				'pluginOptions' => [
                        'allowClear' => true
                    ],
			]) */ ?>
	</div>
	
	<div class='col-md-3'>
		<?php // $form->field($modelsStockDelivery, 'driver_id')->dropDownList(ArrayHelper::map(Driver::find()->all(), 'id', 'driver_name'), ['prompt' => 'Select Driver']) ?>
	</div>
	
</div>


	<!-- dynamic form start form here---------------->

	<div class = "row">
     <div class="panel panel-default">
        <div class="panel-heading"><h4><i class="glyphicon glyphicon-envelope"></i> Deliver </h4></div>
             <?php DynamicFormWidget::begin([
                'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                'widgetBody' => '.container-items', // required: css class selector
                'widgetItem' => '.item', // required: css class
                'limit' => 100, // the maximum times, an element can be cloned (default 999)
                'min' => 1, // 0 or 1 (default 1)
                'insertButton' => '.add-item', // css class
                'deleteButton' => '.remove-item', // css class
                'model' => $modelsDeliveredItem[0],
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
                        	<div class="col-sm-2"><label class="control-label">Item name</label></div>
                        	<div class="col-sm-2"><label class="control-label">warehouse</label></div>
                        	<div class="col-sm-1"><label class="control-label">ord_uom</label></div>
                        	<div class="col-sm-1"><label class="control-label">ord_quantity</label></div>
                            <div class="col-sm-1"><label class="control-label"></label>quantity in store</div>
                        	<div class="col-sm-1"><label class="control-label">Uom</label></div>
                        	<div class="col-sm-1"><label class="control-label"></label></div>
                        	<div class="col-sm-2"><label class="control-label">Quantity</label></div>
                  </div>
				  <?php foreach ($modelsDeliveredItem as  $i=>$modelsDeliveredItem): ?>
                  <div class="item panel panel-default"><!-- widgetBody -->

                        <?php
                            // necessary for update action.
                            if (! $modelsStockDelivery->isNewRecord) {
                                echo Html::activeHiddenInput($modelsDeliveredItem, "[{$i}]id");
                            }
                        ?>
                     <div class="row">
					  <?php
					  echo $form->field($modelsDeliveredItem, "[{$i}]item_id")->hiddenInput()->label(false); ?>
					  <?= $form->field($modelsDeliveredItem, "[{$i}]item_uom")->hiddenInput()->label(false); ?>
					  <?= $form->field($modelsDeliveredItem, "[{$i}]alt_item_uom")->hiddenInput()->label(false);?>
					 </div>
                     <div class="row">
                            <div class="col-sm-2">
							   <?= $form->field($modelsDeliveredItem, "[{$i}]display_item_name")->textInput(['readonly'=>true])->label(false) ?>
							</div>
                            <div class="col-sm-2">
                                <?php

								 echo $form->field($modelsDeliveredItem, "[{$i}]warehouse_id")->dropDownList(
								ArrayHelper :: map(Warehouse::findAll(['branch_id' => Yii::$app->user->identity->branchs ]),'id','warehouse_name'),
								[
								'prompt' => 'Select Warehouse',
                                'onchange'=>'
                                                var j=id.split("-");
                                                var c=j[1];
                                                var t = $("#delivereditem-"+c+"-display_item_name").val();
                                                var u = $("#delivereditem-"+c+"-ordered_uom").val();
                                                $.post("index.php?r=stockDelivery/stock-delivery/storeqty&warehouseid="+$(this).val()+"&itemcode="+t+"&uomcode="+u ,function(data) {
                                                    var data = $.parseJSON(data);
                                                    $("#delivereditem-"+c+"-stock_qty").val(data.quantity);
                                                 });
                                            '
								])->label(false); ?>
                            </div>

                            <div class="col-sm-1">
                                <?php
								echo $form->field($modelsDeliveredItem, "[{$i}]ordered_uom")->textInput(['readonly'=>true])->label(false); ?>
                            </div>
                            <div class="col-sm-1">
                                <?= $form->field($modelsDeliveredItem, "[{$i}]ordered_quantity")->textInput(['readonly'=>true])->label(false); ?>
                            </div>
                             <div class="col-sm-1">
                                <?php echo $form->field($modelsDeliveredItem, "[{$i}]stock_qty")->textInput(['readonly'=>true])->label(false);
                                    //it will show item of the warehouse that was selected in sales order first and change according to change in warehouse
                                 ?>
                            </div>
                            <div class="col-sm-1">
                            	<div class = "row">
                                <?php
								  echo $form->field($modelsDeliveredItem, "[{$i}]display_def_uom")->textInput(['readonly'=>true])->label(false)  ; ?>
                                </div>
                                <div class = "row">
                                <?= $form->field($modelsDeliveredItem, "[{$i}]display_alt_uom")->textInput(['readonly'=>true])->label(false); ?>
                            </div>
                            </div>
                            <div class="col-sm-1">
                            </div>


                            <div class="col-sm-2">
                            	<div class = "row">
                                <?php 
									$remaining = $modelsDeliveredItem->getFormRemQty($modelsDeliveredItem->item_id,$modelSalesOrder->id);
						
									echo $form->field($modelsDeliveredItem, "[{$i}]item_qty")->textInput(['maxlength' => true, 'class' => 'form-control', 
                                        'oninput' => " var quntity = '$remaining';
														if($(this).val() > parseFloat(quntity))
														{														alert('THE GIVEN INPUT IS GREATER THAN THE REMAINING VALUE!!');
                                                            return $(this).val('');
														}

                                                        var j=id.split('-');
                                                        var c=j[1];
                                                        var stock = $('#delivereditem-'+c+'-stock_qty').val();
                                                        if($(this).val() > parseFloat(stock))
                                                        {                                                       alert('Insufficient stock!!');
                                                            return $(this).val('');
                                                        }

											"])->label(false) ?>
                                </div>
                                <div class = "row">
                                <?= $form->field($modelsDeliveredItem, "[{$i}]alt_item_qty")->textInput(['maxlength' => true, 'class' => 'form-control'])->label(false) ?>
                            </div>
                            </div><br \>
                        </div><!-- .row -->
						<p style = "color: red; padding-left: 880px" ><?php
						$remaining = $modelsDeliveredItem->getFormRemQty($modelsDeliveredItem->item_id,$modelSalesOrder->id);
						echo "REMAINING QUANTITY  =  ".$remaining; ?></p>
                        </div><!-- widgetbody -->
                <!-- </div> -->
            <?php endforeach; ?>

            </div><!-- .widgetcontent -->
            <?php DynamicFormWidget::end(); ?>
        </div>
        </div>



    <div class="form-group">
        <?= Html::submitButton($modelsStockDelivery->isNewRecord ? 'Create' : 'Update', ['class' => $modelsStockDelivery->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>


