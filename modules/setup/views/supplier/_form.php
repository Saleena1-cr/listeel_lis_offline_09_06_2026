<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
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
    			    'data' => ArrayHelper :: map(Suppliertype::find()->where(['supplier_type_active_status' => "y"])->all(),'id','supplier_type'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'Supplier Code'],
				    'pluginOptions' => [
				        'allowClear' => true
		    ],
     ]);?>

    <?= $form->field($model, 'supplier_address')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'supplier_contact')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'supplier_updated_by')->hiddenInput()->label(false); ?>

    <?= $form->field($model, 'supplier_updated_on')->hiddenInput()->label(false); ?>

    <?= $form->field($model, 'supplier_update_ops')->hiddenInput()->label(false); ?>

    <?= $form->field($model, 'supplier_remarks')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	<p>
        <?= Html::a('Go Back', ['index'], ['class' => 'btn btn-info']) ?>
    </p>

    <?php ActiveForm::end(); ?>

</div>
