<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\setup\models\Supplier;
use app\modules\setup\models\Item;


/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Supplieritem */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="supplieritem-form">

    <?php $form = ActiveForm::begin(); ?>


    <?= $form->field($model, 'supplier_id')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Supplier::find()->where(['supplier_active_status' => "y"])->all(),'id','supplier_code'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'Supplier Code'],
				    'pluginOptions' => [
				        'allowClear' => true
		    ],
     ]);?>

    <?= $form->field($model, 'item_id')->widget(Select2::classname(), [
    			    'data' => ArrayHelper :: map(Item::find()->where(['item_active_status' => "y"])->all(),'id','item_code'),
   				    'language' => 'en',
    			    'options' => ['placeholder' => 'Item code'],
				    'pluginOptions' => [
				        'allowClear' => true
		    ],
     ]);?>


    <?= $form->field($model, 'cost')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	<p>
        <?= Html::a('Go Back', ['index'], ['class' => 'btn btn-info']) ?>
    </p>

    <?php ActiveForm::end(); ?>

</div>
