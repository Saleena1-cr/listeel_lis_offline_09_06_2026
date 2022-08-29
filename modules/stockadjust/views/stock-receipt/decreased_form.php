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
/* @var $modelDecreased app\modules\stockadjust\models\StockReceipt */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="stock-receipt-form">

    <?php $form = ActiveForm::begin(); ?>


    <?= $form->field($modelDecreased, 'branch_id')->widget(Select2::classname(), [
                    'data' => ArrayHelper :: map(Branch::find()->all(),'id','branch_name'),
                    'language' => 'en',
                    'options' => ['placeholder' => 'Select Branch',
                                  'onchange'=>'
                                               
                                              $.post("index.php?r=stockadjust/stock-receipt/warehouseselect&id="+$(this).val(),function(data) {
                                                        $("select#delivereditem-warehouse_id").html(data);
                                                        //to set the item in default when branch change
                                                        $("#delivereditem-item_price").val("");
                                                        $("select#delivereditem-item_id").html(" ");
                                                        $("select#delivereditem-item_uom").html(" ");     
                                              });
                                              '
                                 ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],

                ])->label("Branch"); ?>

    <?= $form->field($modelDecreased, 'stock_delivery_remarks')->textInput() ?>

    <?= $form->field($modelDecreasedItem, 'warehouse_id')->dropDownList(
                                ArrayHelper :: map(Warehouse::find()->all(),'id','warehouse_name'),
                                [
                                'prompt' => 'Select Warehouse',
                                'onchange'=>'
                                               
                                              $.post("index.php?r=stockadjust/stock-receipt/itemlist&id="+$(this).val(),function(data) {
                                                        $("select#delivereditem-item_id").html(data);
                                                  //to set the item in default when branch change
                                                        $("#delivereditem-item_price").val("");
                                                        $("select#delivereditem-item_uom").html(" ");      
                                              });
                                              '
                                ])->label("Warehouse"); ?>

    <?= $form->field($modelDecreasedItem, 'item_id')->dropDownList(
                     ArrayHelper :: map(Item::find()->where(['item_active_status' => 'y'])->all(),'id','item_code'),
                     [
                                'prompt' => 'Select item',
                                'onchange'=>'
                                              $.post("index.php?r=stockadjust/stock-receipt/itemuom&id="+$(this).val(),function(data) {
                                                        $("select#delivereditem-item_uom").html(data); 
                                              })

                                              $.post("index.php?r=stockadjust/stock-receipt/itemcost&id="+$(this).val(),function(data) {
                                                        var data = $.parseJSON(data);
                                                        $("#delivereditem-item_price").val(data.item_cost_price);
                                                        
                                                          }) 
                                              
                                              '

                     ])->label("Item"); ?>

    <?= $form->field($modelDecreasedItem, 'item_uom')->dropDownList(
                                ArrayHelper :: map(Itemuom::find()->all(),'uom.id','uom.uom_code'),
                                [
                                'prompt' => 'Select UOM',
                                ])->label("UOM"); ?>

    <?php echo $form->field($modelDecreasedItem, 'item_price')->textInput(['maxlength' => true, 'readOnly' => true])->label("item cost Price");
          echo "<span style = 'color:red'>total price will be calculatd as COST * QUANTITY</span>";
     ?>

    <?= $form->field($modelDecreasedItem, 'item_qty')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Submit', ['class' =>  'btn btn-success' ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>