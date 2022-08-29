<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\setup\models\Itemtype;
use app\modules\setup\models\Supplier;
use app\modules\setup\models\Uom;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Item */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="item-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'item_code')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'item_active_status')->dropDownList(['y' => 'Yes', 'n' => 'No']); ?>

    <?= $form->field($model, 'item_desc')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'item_manufacturer')->textInput(['maxlength' => true]) ?>

    <!--<?= $form->field($model, 'supplier_id')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Supplier::find()->where(['supplier_active_status' => "y"])->all(),'id','supplier_code'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'Supplier Code'],
				    'pluginOptions' => [
				        'allowClear' => true
		    ],
     ]);?> -->

    <?= $form->field($model, 'item_brand')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'item_type_id')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Itemtype::find()->where(['item_type_active_status' => "y"])->all(),'id','item_type'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'Item Type'],
				    'pluginOptions' => [
				        'allowClear' => true
		    ],
     ]);?>

    <?= $form->field($model, 'item_def_uom')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Uom::find()->where(['uom_active_status' => "y"])->all(),'id','uom_code'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'Uom Type'],
				    'pluginOptions' => [
				        'allowClear' => true
		    ],
     ]);?>

    <?= $form->field($model, 'item_is_packed')->dropDownList(['y' => 'Yes', 'n' => 'No']); ?>

    <?= $form->field($model, 'item_pcs_per_pack')->textInput() ?>

    <?= $form->field($model, 'item_taxable_ind')->textInput(['maxlength' => true]) ?>

    <?=  $form->field($model, 'item_updated_by')->hiddenInput()->label(false);  ?>

    <?=  $form->field($model, 'item_updated_on')->hiddenInput()->label(false);  ?>

    <?=  $form->field($model, 'item_update_ops')->hiddenInput()->label(false);  ?>

    <?= $form->field($model, 'item_remarks')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	<p>
        <?= Html::a('Go Back', ['index'], ['class' => 'btn btn-info']) ?>
    </p>

    <?php ActiveForm::end(); ?>

</div>
