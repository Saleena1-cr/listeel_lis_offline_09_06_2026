<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;

use kartik\select2\Select2;
use wbraganca\dynamicform\DynamicFormWidget;
use dosamigos\datepicker\DatePicker;

use app\modules\setup\models\Item;
use app\modules\distribution\models\Warehouse;
use app\modules\distribution\models\Branch;
use app\modules\setup\models\Itemuom;
use app\modules\setup\models\Uom;
/* @var $this yii\web\View */
/* @var $modelsStockReceipt app\modules\stock\models\StockReceipt */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="stock-receipt-form">

    <?php $form = ActiveForm::begin(['id' => 'dynamic-form',
                       'options' => [
	                   'class' => 'form',
	                   //'enctype' => 'multipart/form-data'
	                   ],
					   ]); ?>

   
<div class = "row">
	<div class="col-sm-2">
       <?= $form->field($modelsStockReceipt, 'stock_receipt_status')->textInput(['maxlength' => true]) ?>
    </div>
    <div class="col-sm-2">
       <?= $form->field($modelsStockReceipt, 'stock_receipt_no')->textInput(['maxlength' => true]) ?>
    </div>
    <div class="col-sm-2">
        <?= $form->field($modelPurchaseOrder, 'purchase_order_no')->textInput(['readonly'=>true]) ?>
    </div>
    <div class="col-sm-2">
       <?= $form->field($modelsStockReceipt, 'branch_id')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Branch::find()->all(),'branch_code','branch_name'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'Select Branch',
    			    			 ],
				    'pluginOptions' => [
				        'allowClear' => true
				    ],

				])->label("Branch"); ?>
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
                        	<div class="col-sm-2"><label class="control-label">Item name</label></div>
                        	<div class="col-sm-2"><label class="control-label">warehouse</label></div>
                        	<div class="col-sm-1"><label class="control-label">ord_uom</label></div>
                        	<div class="col-sm-2"><label class="control-label">ord_quantity</label></div>
                        	<div class="col-sm-2"><label class="control-label">Uom</label></div>
                        	<div class="col-sm-1"><label class="control-label"></label></div>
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
                               <?= $form->field($modelsReceivedItem, "[{$i}]item_id")->dropDownList(
								ArrayHelper :: map(Item::findAll(['id'=>$modelsPurchaseOrderItem[$i]->item_id]),'id','item_code'))->label(false); ?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($modelsReceivedItem, "[{$i}]warehouse_id")->dropDownList(
								ArrayHelper :: map(Warehouse::find()->all(),'id','warehouse_name'))->label(false); ?>
                            </div>
                            <div class="col-sm-1">
                                <?= $form->field($modelsReceivedItem, "[{$i}]ordered_uom",[
																    'inputOptions' => [
																        'placeholder' => $modelsPurchaseOrderItem[$i]->purchase_order_item_uom,
																    ],
																])->textInput(['readonly'=>true])->label(false); ?>
                            </div>
                            <div class="col-sm-1">
                                <?= $form->field($modelsReceivedItem, "[{$i}]ordered_quantity",[
																    'inputOptions' => [
																        'placeholder' => $modelsPurchaseOrderItem[$i]->purchase_order_item_qty,
																    ],
																])->textInput(['readonly'=>true])->label(false); ?>
                            </div>
                             <div class="col-sm-1">
                            </div>
                            <div class="col-sm-1">
                            	<div class = "row">
                                <?= $form->field($modelsReceivedItem, "[{$i}]def_item_uom")->dropDownList(
													ArrayHelper::map(Itemuom::findAll(['item_id'=>$modelsPurchaseOrderItem[$i]->item_id]),'uom_id','uom.uom_code'))->label(false); ?>
                                </div>
                                <div class = "row">
                                <?= $form->field($modelsReceivedItem, "[{$i}]alt_item_uom")->dropDownList(
													ArrayHelper::map(Itemuom::findAll(['item_id'=>$modelsPurchaseOrderItem[$i]->item_id]),'uom_id','uom.uom_code'))->label(false); ?>
                            </div>
                            </div>
                            <div class="col-sm-1">
                            </div>
                            
                            
                            <div class="col-sm-2">
                            	<div class = "row">
                                <?= $form->field($modelsReceivedItem, "[{$i}]def_item_qty")->textInput(['maxlength' => true, 'class' => 'form-control'])->label(false) ?>
                                </div>
                                <div class = "row">
                                <?= $form->field($modelsReceivedItem, "[{$i}]alt_item_qty")->textInput(['maxlength' => true, 'class' => 'form-control'])->label(false) ?>
                            </div>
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
