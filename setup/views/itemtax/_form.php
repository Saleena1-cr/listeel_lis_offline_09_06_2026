<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\setup\models\Itemtype;
use app\modules\setup\models\Tax;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Itemtax */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="itemtax-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'item_tax_active_status')->dropDownList(['y' => 'Yes', 'n' => 'No']); ?>

    <?= $form->field($model, 'item_type_id')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Itemtype::find()->where(['item_type_active_status' => "y"])->all(),'id','item_type'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'Item Type'],
				    'pluginOptions' => [
				        'allowClear' => true
		    ],
     ]);?>

    <?= $form->field($model, 'item_tax_id')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Tax::find()->where(['tax_active_status' => "y"])->all(),'id','tax_code'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'Tax Type'],
				    'pluginOptions' => [
				        'allowClear' => true
		    ],
     ]);?>

    <?= $form->field($model, 'item_tax_value')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'item_tax_updated_by')->hiddenInput()->label(false);  ?>

    <?= $form->field($model, 'item_tax_updated_on')->hiddenInput()->label(false);  ?>

    <?= $form->field($model, 'item_tax_update_ops')->hiddenInput()->label(false);  ?>

    <?= $form->field($model, 'item_tax_remarks')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	<p>
        <?= Html::a('Go Back', ['index'], ['class' => 'btn btn-info']) ?>
    </p>

    <?php ActiveForm::end(); ?>

</div>
