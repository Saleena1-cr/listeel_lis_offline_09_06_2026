<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\modules\mistry\models\MistryGrade;
use app\modules\mistry\models\ProductType;

$mistryGrede_arr = ArrayHelper::map(MistryGrade::find()->asArray()->where(['status' => 1])->andWhere(['<>', 'id', 1 ])->all(), 'id', 'name');
$productType_arr = ArrayHelper::map(ProductType::find()->asArray()->where(['status' => 'Y'])->all(), 'id', 'name');
?>

<div class="mistry-grade-setting-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'mistry_grade_id')->dropDownList($mistryGrede_arr, ['disabled' => 'true']) ?>
        </div>
        <!-- <div class="col-md-6">
            <?//php if(!$model->isNewRecord){ ?>
                <?//= $form->field($model, 'status')->dropDownList(['1' => 'Active', '0' => 'Inactive']) ?>
            <?//php } ?>
        </div> -->
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'product_type_id')->dropDownList($productType_arr, ['disabled' => 'true']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'no_of_unit')->textInput() ?>
        </div>
    </div>
    
    <div class="form-group text-center" >
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['id' => 'submit_btn', 'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

