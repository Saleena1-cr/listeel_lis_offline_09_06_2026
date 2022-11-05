<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\modules\mistry\models\ProductType;

$productType_arr = ArrayHelper::map(ProductType::find()->asArray()->where(['status' => 'Y'])->all(), 'id', 'name');
$model->product_type_ids = json_decode($model->product_type_ids);
?>

<div class="mistry-type-form">
    <div class="row">
        <div class="col-md-12">
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

            <!-- <?//= $form->field($model, 'can_enroll_scheme')->dropDownList(['1' => 'Yes', '0' => 'No']); ?> -->
            <label for="mistrytype-product_type_ids">Product Type <span class="text-primary small">(Use for mistry point calculation.)</span></label>
            <?=
            $form->field($model, 'product_type_ids')->widget(Select2::classname(), [
                'data' => $productType_arr,
                'language' => 'en',
                'options' => ['placeholder' => '--Select--',
                            ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'multiple' => true,
                ],
            ])->label(false);
            ?>

            <?= $form->field($model, 'status')->dropDownList(['1' => 'Active', '0' => 'Inactive']); ?>

            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Save', ['class' => 'btn btn-success']) ?>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
