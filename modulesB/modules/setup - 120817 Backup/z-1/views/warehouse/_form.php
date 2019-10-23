<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\setup\models\Branch;


/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Warehouse */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="warehouse-form">

    <?php $form = ActiveForm::begin(); ?>
    
    <?= $form->field($model, 'warehouse_active_status')->dropDownList(['y' => 'Yes', 'n' => 'No']); ?>

    <?= $form->field($model, 'warehouse_code')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'warehouse_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'warehouse_location')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'branch_id')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Branch::find()->all(),'id','branch_code'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'Branch Code'],
				    'pluginOptions' => [
				        'allowClear' => true
		    ],
     ]);?>

    
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
