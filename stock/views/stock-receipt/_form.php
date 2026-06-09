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

use yii\widgets\Pjax;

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

 <div class="row">
       <?= $form->field($modelsStockReceipt, 'k')->hiddenInput()->label(false); ?>
    </div>
<div class = "row">
 <!--    <?php echo $form->errorSummary($modelsStockReceipt); ?> -->
     <?php echo $form->errorSummary($modelsReceivedItem); ?>


    <div class="col-sm-2">
       <?= $form->field($modelsStockReceipt, 'display_status')->textInput(['maxlength' => true, 'readonly'=>true]) ?>
    </div>
    <div class="col-sm-2">
       <?= $form->field($modelsStockReceipt, 'stock_receipt_no')->textInput(['maxlength' => true,'placeholder' => "keep it blank for auto assigning"]) ?>
    </div>
     <div class="col-sm-2">
        <?= $form->field($modelPurchaseOrder, 'purchase_order_no')->textInput(['readonly'=>true]) ?>
    </div>
    <div class="col-sm-2">
        <?php if(Yii::$app->user->can('admin')){
               echo $form->field($modelsStockReceipt, 'branch_id')->widget(Select2::classname(), [
                    'data' => ArrayHelper :: map(Branch::find()->all(),'id','branch_name'),
                    'language' => 'en',
                    'options' => ['placeholder' => 'Select Branch',
                                  'onchange'=>'
                                               var count = $("#stockreceipt-k").val();
                                              $.post("index.php?r=stock/stock-receipt/itemlist&id="+$(this).val(),function(data) {
                                                        for(var i=0;i<count;i++){
                                                        $("select#receiveditem-"+i+"-warehouse_id").html(data);
                                                        }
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
        <div class="panel-heading"><h4><i class="glyphicon glyphicon-envelope"></i> Receive </h4></div>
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
                  <?php foreach ($modelsReceivedItem as  $i=>$modelsReceivedItem): ?>
                  <?php
                    //$remaining = $modelsReceivedItem->getFormRemQty($modelsReceivedItem->item_id,$modelPurchaseOrder->id);
                    //if($remaining != 0) :?>
                  <div class="item panel panel-default"><!-- widgetBody -->

                        <?php
                            // necessary for update action.
                            if (! $modelsStockReceipt->isNewRecord) {
                                echo Html::activeHiddenInput($modelsReceivedItem, "[{$i}]id");
                            }
                        ?>
                     <div class="row">
                      <?php
                      echo $form->field($modelsReceivedItem, "[{$i}]item_id")->hiddenInput()->label(false); ?>
                      <?= $form->field($modelsReceivedItem, "[{$i}]def_item_uom")->hiddenInput()->label(false); ?>
                      <?= $form->field($modelsReceivedItem, "[{$i}]alt_item_uom")->hiddenInput()->label(false);?>
                     </div>
                     <div class="row">
                            <div class="col-sm-2">
                               <?= $form->field($modelsReceivedItem, "[{$i}]display_item_name")->textInput(['readonly'=>true])->label(false) ?>
                            </div>
                            <div class="col-sm-2">
                                <?php
                                if(!Yii::$app->user->can('admin')){
                                    echo $form->field($modelsReceivedItem, "[{$i}]warehouse_id")->dropDownList(
                                    ArrayHelper :: map(Warehouse::findAll(['branch_id' => Yii::$app->user->identity->branchs ]),'id','warehouse_name'),
                                    [
                                    'prompt' => 'Select Warehouse',
                                    ])->label(false);
                                }else{
                                 echo $form->field($modelsReceivedItem, "[{$i}]warehouse_id")->dropDownList(
                                ArrayHelper :: map(Warehouse::find()->all(),'id','warehouse_name'),
                                [
                                'prompt' => 'Select Warehouse',
                                ])->label(false);
                                }?>
                            </div>

                            <div class="col-sm-1">
                                <?php
                                echo $form->field($modelsReceivedItem, "[{$i}]ordered_uom")->textInput(['readonly'=>true])->label(false); ?>
                            </div>
                            <div class="col-sm-1">
                                <?= $form->field($modelsReceivedItem, "[{$i}]ordered_quantity")->textInput(['readonly'=>true])->label(false); ?>
                            </div>
                             <div class="col-sm-1">
                            </div>
                            <div class="col-sm-1">
                                <div class = "row">
                                <?php
                                  echo $form->field($modelsReceivedItem, "[{$i}]display_def_uom")->textInput(['readonly'=>true])->label(false)  ; ?>
                                </div>
                                <div class = "row">
                                <?= $form->field($modelsReceivedItem, "[{$i}]display_alt_uom")->textInput(['readonly'=>true])->label(false); ?>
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
                            </div><br \>
                        </div><!-- .row -->
                        <p style = "color: red; padding-left: 880px" ><?php
                        $remaining = $modelsReceivedItem->getFormRemQty($modelsReceivedItem->item_id,$modelPurchaseOrder->id);
                        echo "REMAINING QUANTITY  =  ".$remaining; ?></p>
                        </div><!-- widgetbody -->
                <!-- </div> -->
            <?php //endif ; ?>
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


