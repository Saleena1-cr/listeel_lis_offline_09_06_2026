<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use wbraganca\dynamicform\DynamicFormWidget;
use yii\helpers\ArrayHelper;
use app\modules\sales\models\Item;
use app\modules\setup\models\Warehouse;
use app\modules\setup\models\Uom;
use dosamigos\datepicker\DatePicker;
use app\models\User;

$statusList = ['1'=>'Active', '0'=>'Inactive'];
$warehouseList = ArrayHelper::map(Warehouse::find()->where(['warehouse_active_status'=>'y'])->all(), 'id', 'warehouse_name');;
$itemList = ArrayHelper::map(Item::find()->where(['item_active_status'=>'y'])->all(), 'id', 'item_code');
$uomList = ArrayHelper::map(Uom::find()->all(), 'id', 'uom_code');
$userList = ArrayHelper::map(User::find()->where(['!=', 'id', Yii::$app->user->id])->andWhere(['!=', 'id', 1])->all(), 'username', 'username');

if($model->isNewRecord) {
    $model->record_status = '1';
    $model->closing_date = date('d-m-Y');
} else {
    $model->closing_date = date('d-m-Y', strtotime($model->closing_date));
}
?>

<div class="stock-closing-form">

    <h4 class="text-center">Stock Closing Form</h4>
    <br>

    <?php $form = ActiveForm::begin(['id'=>'stock-closing-form']); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'closing_date')->widget(
                DatePicker::className(), [
                    'clientOptions' => [
                        'autoclose' => true,
                        'format' => 'dd-mm-yyyy'
                    ]
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'handover_to')->dropDownList($userList, ['prompt'=>'-- Handover To --', 'class'=>'select2']) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-8">
            <?= $form->field($model, 'remark')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'record_status')->radioList($statusList) ?>
        </div>
    </div>
    <hr>
    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'dynamicform_wrapper',
        'widgetBody' => '.container-items', // required: css class selector
        'widgetItem' => '.item', // required: css class
        'limit' => 20, // the maximum times, an element can be cloned (default 999)
        'min' => 1, // 0 or 1 (default 1)
        'insertButton' => '.add-item', // css class
        'deleteButton' => '.remove-item', // css class
        'model' => $modelitems[0],
        'formId' => 'stock-closing-form',
        'formFields' => [
            'warehouse_id',
            'item_id',
            'qty',
            'item_uom_id'
        ],
    ]); ?>

    <p class="text-right">
        <button type="button" class="add-item btn btn-success btn-sm">Add Item <i class="glyphicon glyphicon-plus"></i></button>
    </p>

    <div class="container-items">
        <?php foreach ($modelitems as $i => $item) { ?>
            <div class="item">
                <?php
                    // necessary for update action.
                    if (! $item->isNewRecord) {
                        echo Html::activeHiddenInput($item, "[{$i}]id");
                    }
                ?>
                <div class="row">
                    <div class="col-sm-3">
                        <?= $form->field($item, "[{$i}]warehouse_id")->dropDownList($warehouseList, ['prompt'=>'-- Select Warehouse --']) ?>
                    </div>
                    <div class="col-sm-3">
                        <?= $form->field($item, "[{$i}]item_id")->dropDownList($itemList, ['prompt'=>'-- Select Item --', 'class'=>'form-control uom_change']) ?>
                    </div>
                    <div class="col-sm-2">
                        <?= $form->field($item, "[{$i}]item_uom_id")->dropDownList($uomList, ['prompt'=>'-- Select Uom --', 'class'=>'form-control']) ?>
                    </div>
                    <div class="col-sm-3">
                        <?= $form->field($item, "[{$i}]qty") ?>
                    </div>
                    <div class="col-sm-1">
                        <button type="button" class="remove-item btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

    <?php DynamicFormWidget::end(); ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success', 'id'=>'submit-btn']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<style type="text/css">
.select2-container .select2-selection--single {
    height: 34px;
}
.select2-container {
    width: 100% !important;
}
</style>

<?php
$this->registerJs(<<<JS
$("#stock-closing-form").on("beforeSubmit", function() {
    $("#submit-btn").prop("disabled", true);
    $("#submit-btn").text("Saving...");
});

$(".select2").select2({
    dropdownParent: $('#stock-closing-modal')
});

$(document).on("change", ".uom_change", function(data) {
    var id = $(this).attr("id");
    var j = id.split("-");
    var c = j[1];
    $("select#salesitem-"+c+"-sales_item_uom").html(data);
    $.post("index.php?r=sales/salesorder/uomlist&id="+$(this).val(), function(data) {
        $("#stockclosingitems-"+c+"-item_uom_id").html(data);
    });
});

$(".dynamicform_wrapper").on("beforeDelete", function(e, item) {
    if(!confirm('Confirm Delete?'))
        return false;
});
JS
);
