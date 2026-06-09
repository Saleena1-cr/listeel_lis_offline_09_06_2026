<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\setup\models\CustomerType;

$model->include_ledger = $model->include_ledger == '1' ? '1' : '0';

?>

<div class="customer-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'include_ledger')->radioList(['0' => 'No Ledger', '1' => 'Include Ledger']) ?>

    <?= $form->field($model, 'customer_no')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'customer_active_status')->dropDownList(['y' => 'Yes', 'n' => 'No']); ?>

    <?= $form->field($model, 'customer_type_id')->widget(Select2::classname(), [
                    'data' => ArrayHelper :: map(Customertype::find()->where(['customer_type_active_status' => "y"])->all(),'id','customer_type_code'),
                    'language' => 'en',
                    'options' => ['placeholder' => 'Customer Type'],
                    'pluginOptions' => [
                        'allowClear' => true
            ],
     ]);?>


    <?= $form->field($model, 'customer_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'customer_address')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'customer_phone')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'customer_updated_by')->hiddenInput()->label(false);  ?>

    <?= $form->field($model, 'customer_updated_on')->hiddenInput()->label(false);  ?>

    <?= $form->field($model, 'customer_update_ops')->hiddenInput()->label(false);  ?>

    <?= $form->field($model, 'customer_remarks')->textInput(['maxlength' => true]) ?>
    
    <?= $form->field($model, 'gstin')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'hide_phone_no')->checkBox() ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
