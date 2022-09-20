<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\modules\mistry\models\MistryType;
use app\modules\mistry\models\MistryGrade;

$mistryType_arr = ArrayHelper::map(MistryType::find()->where(['status' => 1])->all(), 'id', 'name');
$mistryGrede_arr = ArrayHelper::map(MistryGrade::find()->where(['status' => 1])->all(), 'id', 'name');

?>

<div class="mistry-form">

    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-md-6">
           <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div> 
        <div class="col-md-6">
           <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>
        </div>       
    </div> 
    <div class="row">
        <div class="col-md-6">
           <?= $form->field($model, 'mistry_type_id')->dropDownList($mistryType_arr, ['class' => 'form-control', 'prompt' =>  '- Select Type -']) ?>
        </div> 
        <div class="col-md-6 d-none">
           <?= $form->field($model, 'mistry_grade_id')->dropDownList($mistryGrede_arr, ['class' => 'form-control']) ?>
        </div>       
    <!-- </div>
    
    <div class="row"> -->
        <div class="col-md-6">
           <?= $form->field($model, 'status')->dropDownList(['1' => 'Active', '0' => 'Inactive'], ['class' => 'form-control', 'disabled' => 'disabled']) ?>
        </div>       
    </div>

    <div class="form-group text-center">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Save', ['class' => 'btn btn-success']) ?>
    </div>    
    <?php ActiveForm::end(); ?>
</div>

