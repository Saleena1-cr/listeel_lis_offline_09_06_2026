<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\modules\setup\models\Suppliertype;


/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Supplier */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="supplier-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'supplier_active_status')->dropDownList(['y' => 'Yes', 'n' => 'No']); ?>

    <?= $form->field($model, 'supplier_code')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'supplier_name')->textInput(['maxlength' => true]) ?>
    
    <?= $form->field($model, 'supplier_type_id')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Suppliertype::find()->all(),'id','supplier_type'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'Supplier Type'],
				    'pluginOptions' => [
				        'allowClear' => true
		    ],
		]);?>


    <?= $form->field($model, 'supplier_address')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'supplier_contact')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'supplier_updated_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'supplier_updated_on')->textInput() ?>

    <?= $form->field($model, 'supplier_update_ops')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'supplier_remarks')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
