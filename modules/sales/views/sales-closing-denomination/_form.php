<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use wbraganca\dynamicform\DynamicFormWidget;
use yii\helpers\ArrayHelper;
use app\modules\sales\models\SalesClosingTypeDenomination;
use dosamigos\datepicker\DatePicker;
use app\models\User;
use app\modules\sales\models\Branch;

$statusList = ['1'=>'Active', '0'=>'Inactive'];
$sales_closing_types = ArrayHelper::map(SalesClosingTypeDenomination::find()->where(['record_status'=>'1'])->all(), 'id', 'name');
$userList = ArrayHelper::map(User::find()->where(['!=', 'id', Yii::$app->user->id])->andWhere(['!=', 'id', 1])->andWhere(['status' => 10])->orderBy('id DESC')->all(), 'username', 'username');
if ($is_admin) {
    $branches = ArrayHelper::map(Branch::find()->all(), 'id', 'branch_name');
} else {
    $branches = ArrayHelper::map(Branch::find()->where(['id' => $model->branch_id])->all(), 'id', 'branch_name');
}

if($model->isNewRecord) {
    $model->record_status = '1';
    $model->closing_date = date('d-m-Y');
} else {
    $model->closing_date = date('d-m-Y', strtotime($model->closing_date));
}
$model->amount = floor($model->amount);
?>

<div class="sales-closing-form">

    <?php $form = ActiveForm::begin(['id'=>'sales-closing-form']); ?>

    <div class="row">
        <div class="col-md-6">
            <div class="row">
                <div class="col-md-6">
                    <?php if ($is_admin) { ?>
                        <?= $form->field($model, 'closing_date')->widget(
                            DatePicker::className(), [
                                'clientOptions' => [
                                    'autoclose' => true,
                                    'format' => 'dd-mm-yyyy',
                                    'orientation' => 'top'
                                ]
                        ]) ?>
                    <?php } else { ?>
                        <?= $form->field($model, 'closing_date')->textInput(['readonly' => true]) ?>
                    <?php } ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'amount')->textInput(['maxlength' => true, 'readonly' => true]) ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'branch_id')->dropDownList($branches) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'handover_to')->dropDownList($userList, ['prompt'=>'-- Handover To --']) ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <?= $form->field($model, 'remark')->textArea(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'record_status')->radioList($statusList) ?>
                </div>
            </div>
        </div>
        <div class="col-md-6 sidecol">
            <?php DynamicFormWidget::begin([
                'widgetContainer' => 'dynamicform_wrapper',
                'widgetBody' => '.container-items', // required: css class selector
                'widgetItem' => '.item', // required: css class
                'limit' => 20, // the maximum times, an element can be cloned (default 999)
                'min' => 1, // 0 or 1 (default 1)
                'insertButton' => '.add-item', // css class
                'deleteButton' => '.remove-item', // css class
                'model' => $modelitems[0],
                'formId' => 'sales-closing-form',
                'formFields' => [
                    'sales_closing_type_id',
                    'amount'
                ],
            ]); ?>

            <div class="row">
                <div class="col-md-9">
                    <b>Denomination Total: <span class="text-primary">Rs. </span><span class="text-primary" id="total_amount">0</span></b>
                </div>
                <div class="col-md-3 text-right">
                    <button type="button" class="add-item btn btn-success btn-sm">Add <i class="glyphicon glyphicon-plus"></i></button>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-5">
                    <label>Denomination</label>
                </div>
                <div class="col-sm-5">
                    <label>Qty</label>
                </div>
            </div>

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
                            <div class="col-sm-5">
                                <?= $form->field($item, "[{$i}]sales_closing_type_denomination_id")->dropDownList($sales_closing_types, ['prompt'=>'-- Select --', 'class' => 'form-control denomination_type'])->label(false) ?>
                            </div>
                            <div class="col-sm-5">
                                <?= $form->field($item, "[{$i}]amount")->textInput(['placeholder'=>'Qty', 'class' => 'form-control denomination_qty'])->label(false) ?>
                            </div>
                            <div class="col-sm-2">
                                <button type="button" class="remove-item btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <?php DynamicFormWidget::end(); ?>

        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success', 'id'=>'submit-btn']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<style type="text/css">
.sidecol {
    border-left: 2px solid #a8a8a8;
}
</style>

<?php
$total_js_value = $model->isNewRecord ? 0 : $model->amount;

$this->registerJs(<<<JS
var total_denomination = $total_js_value;

$("#sales-closing-form").on("beforeSubmit", function() {
    if (total_denomination != $model->amount) {
        alert('Denomination Total should be equal to the Amount!');
        return false;
    }
    $("#submit-btn").prop("disabled", true);
    $("#submit-btn").text("Saving...");
});

$(".select2").select2({
    dropdownParent: $('#cash-closing-modal')
});

$(".dynamicform_wrapper").on("beforeDelete", function(e, item) {
    if(!confirm('Confirm Delete?'))
        return false;
});

$("body").on("keyup", ".denomination_qty", function() {
    calc_total();
});
$("body").on("change", ".denomination_type", function() {
    calc_total();
});

function calc_total() {
    total_denomination = 0;
    $(".denomination_qty").each(function() {
        const rupees = $(this).parent().parent().prev().find(".denomination_type option:selected").text().replace(/\D/g, '');
        total_denomination += rupees * $(this).val();
    });

    $("#total_amount").text(total_denomination);

    if (total_denomination == $model->amount) $("#submit-btn").prop("disabled", false);
    else $("#submit-btn").prop("disabled", true);
}
JS
);
