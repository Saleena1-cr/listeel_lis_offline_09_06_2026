<?php
use app\widgets\Alert;
use yii\helpers\Html;
//use yii\widgets\ActiveForm;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $form yii\widgets\ActiveForm */
?>

<?= Alert::widget() ?>

<div class="change-password">

    <?php $form = ActiveForm::begin(['id' => 'changepw-form']); ?>

    <?= $form->field($model, 'currentPassword')->passwordInput() ?>

    <?= $form->field($model, 'newPassword')->textarea()->hiddenInput()->label(false) ?>

    <?= $form->field($model, 'newPasswordConfirm')->textarea()->hiddenInput()->label(false) ?>
        <?php ActiveForm::end(); ?>
    <div class=" col-lg-2 pull-left">
    	                <img id="imgFinger" width="120px" height="150px" alt="" />
    </div>
	<div class="col-lg-5 pull-left" style="min-height:150px">
        <input type="text" value="" name="status" disabled="disabled" id="txtStatus" class="form-control" /> <br>
       Quality <input type="text" value="" disabled="true" name="quality" id="txtQuality" class="form-control" />

        </div>

    <div class="form-group">
       <div class="col-lg-offset-2 col-lg-10">
	                <?= Html::button('Get Biometric', ['class' => 'btn btn-primary', 'name' => 'biometric', 'onclick' => 'return Capture_pwChange()', 'id' => 'biometric']) ?>
       </div>
    </div>


</div>

