<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Itemuom */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="itemuom-form">

    <?php $form = ActiveForm::begin(); ?>
    
    <?= $form->field($model, 'item_id')->widget(Select2::classname(), [
                    'data' => ArrayHelper :: map(Item::find()->all(),'id','item_code'),
                    'language' => 'en',
                    'options' => ['placeholder' => 'Item Code'],
                    'pluginOptions' => [
                        'allowClear' => true
            ],
     ]);?>
    
    <?= $form->field($model, 'uom_id')->widget(Select2::classname(), [
                    'data' => ArrayHelper :: map(Uom::find()->all(),'id','uom_code'),
                    'language' => 'en',
                    'options' => ['placeholder' => 'Uom code'],
                    'pluginOptions' => [
                        'allowClear' => true
            ],
     ]);?>


    <?= $form->field($model, 'item_reorder_qty')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'item_sales_price')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'item_show_price')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'item_factory_price')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'item_cost_price')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'real_sales_price') ?>

    <?= $form->field($model, 'item_updated_by')->hiddenInput()->label(false); ?>

    <?= $form->field($model, 'item_updated_on')->hiddenInput()->label(false); ?>

    <?= $form->field($model, 'item_update_ops')->hiddenInput()->label(false); ?>

    <?= $form->field($model, 'item_remarks')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
