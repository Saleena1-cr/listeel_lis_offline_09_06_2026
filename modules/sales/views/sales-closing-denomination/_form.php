<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use wbraganca\dynamicform\DynamicFormWidget;
use yii\helpers\ArrayHelper;
use app\modules\sales\models\SalesClosingTypeDenomination;
use dosamigos\datepicker\DatePicker;
use app\models\User;

$statusList = ['1'=>'Active', '0'=>'Inactive'];
$sales_closing_types = ArrayHelper::map(SalesClosingTypeDenomination::find()->where(['record_status'=>'1'])->all(), 'id', 'name');
$userList = ArrayHelper::map(User::find()->where(['!=', 'id', Yii::$app->user->id])->andWhere(['!=', 'id', 1])->all(), 'username', 'username');

if($model->isNewRecord) {
    $model->record_status = '1';
    $model->closing_date = date('d-m-Y');
} else {
    $model->closing_date = date('d-m-Y', strtotime($model->closing_date));
}
?>

<div class="sales-closing-form">

    <h4 class="text-center">Sales Closing Form</h4>
    <br>

    <?php $form = ActiveForm::begin(['id'=>'sales-closing-form']); ?>

    <div class="row">
        <div class="col-md-6">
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
                    <?= $form->field($model, 'amount')->textInput(['maxlength' => true]) ?>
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

            <p class="text-right">
                <button type="button" class="add-item btn btn-success btn-sm">Add <i class="glyphicon glyphicon-plus"></i></button>
            </p>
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
                                <?= $form->field($item, "[{$i}]sales_closing_type_denomination_id")->dropDownList($sales_closing_types, ['prompt'=>'-- Select --'])->label(false) ?>
                            </div>
                            <div class="col-sm-5">
                                <?= $form->field($item, "[{$i}]amount")->textInput(['placeholder'=>'Qty'])->label(false) ?>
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
.select2-container .select2-selection--single {
    height: 34px;
}
.select2-container {
    width: 100% !important;
}
.sidecol {
    border-left: 2px solid #a8a8a8;
}
</style>

<?php
$this->registerJs(<<<JS
$("#sales-closing-form").on("beforeSubmit", function() {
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
JS
);
