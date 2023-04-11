<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Settings';

?>

<h2>Update Company Settings</h2>
<br>
<?php $form = ActiveForm::begin(); ?>

<div class="row">
    <div class="col-md-4">
        <?= $form->field($model, 'closing_time')->textInput(['maxlength' => true])->label('Closing Time (hh:mm:ss 24 hr format)') ?>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <?= Html::submitButton('Update', ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<?php ActiveForm::end(); ?>
