<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

use kartik\select2\Select2;
use app\modules\distribution\models\Branch;
use app\models\UserBranch;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="user-form pull-left col-lg-5">

    <?php $form = ActiveForm::begin(['id' => 'form-update']); ?>

    <?= $form->field($model, 'biometric_id')->textInput(['type' => 'number']) ?>
    <?= $form->field($model, 'first_name')->textInput() ?>
    <?= $form->field($model, 'last_name')->textInput() ?>
    <?= $form->field($model, 'username') ?>
    <?= $form->field($model, 'address') ?>
    <?= $form->field($model, 'email') ?>
    <?= $form->field($model, 'password_hash')->textarea()->hiddenInput()->label(false) ?>
	<?= $form->field($model, 'finger')->textarea()->hiddenInput(['id' => 'txtIsoTemplate'])->label(false) ?>
    <?= $form->field($modelUserBranch, 'branch_id')->dropDownList(
                                ArrayHelper :: map(Branch::find()->all(),'id','branch_name'),
                                [
                                'prompt' => 'Select Branch',
                                ])->label("Branch");?>

    <div class="form-group">
	    <?= Html::button('Get Biometric', ['class' => 'btn btn-primary', 'name' => 'biometric', 'onclick' => 'return Capture_update()', 'id' => 'biometric']) ?>
		<?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['id' => 'signup-btn', 'disabled'=>'disabled', 'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>

    <div class="col-lg-5 pull-right">
        <input type="hidden" value="" name="status" disabled="disabled" id="txtStatus" class="form-control" /> <br>
       Quality <input type="text" value="" disabled="true" name="quality" id="txtQuality" class="form-control" />
                <img id="imgFinger" width="120px" height="150px" alt="Finger Image" />
    </div>