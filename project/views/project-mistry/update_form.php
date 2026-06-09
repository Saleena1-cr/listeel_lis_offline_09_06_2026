<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use dosamigos\datepicker\DatePicker;

use app\modules\mistry\models\Mistry;

$mistry_arr = ArrayHelper::map(Mistry::find()->where(['status' => 1])->all(), 'id', 'name');

?>

<div class="project-mistry-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'mistry_id')->dropDownList($mistry_arr, ['class' => 'form-control', 'disabled'=> true])->label('Mistry Name') ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'start_date')->widget(
                DatePicker::className(), [
                    'template' => '{addon}{input}',
                    'clientOptions' => [
                        'autoclose' => true,
                        'format' => 'dd-mm-yyyy'
                    ]
            ]);?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'end_date')->widget(
                DatePicker::className(), [
                    'template' => '{addon}{input}',
                    'clientOptions' => [
                        'autoclose' => true,
                        'format' => 'dd-mm-yyyy'
                    ]
            ]);?>
        </div>

    </div>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
