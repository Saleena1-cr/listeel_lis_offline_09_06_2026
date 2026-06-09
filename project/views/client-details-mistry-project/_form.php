<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use dosamigos\datepicker\DatePicker;

/* @var $this yii\web\View */
/* @var $model app\modules\project\models\ClientDetailsMistryProject */
/* @var $form yii\widgets\ActiveForm */

?>

<div class="client-details-mistry-project-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'start_date')->widget(
                DatePicker::className(), [
                    'template' => '{addon}{input}',
                    'clientOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-m-d'
                    ]
            ]);?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'end_date')->widget(
                DatePicker::className(), [
                    'template' => '{addon}{input}',
                    'clientOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-m-d'
                    ]
            ]);?>
        </div>
        <?php if(!$model->isNewRecord){ ?>
        <div class="col-md-12">
           <?= $form->field($model, 'project_status')->dropDownList([ 'In progress' => 'In progress', 'Completed' => 'Completed', 'Cancel' => 'Cancel' ]) ?>
        </div>
        <?php }?>
    </div>


    <div class="form-group text-center">
        <?= Html::submitButton($model->isNewRecord ? 'Save' : 'Save', ['class' =>  'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
