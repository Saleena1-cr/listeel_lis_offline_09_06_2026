<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;

use kartik\select2\Select2;
use app\modules\distribution\models\Branch;
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \app\models\SignupForm */

$this->title = 'Signup';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-signup">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Please fill out the following fields to signup:</p>

    <div class="row">
        <div class="col-lg-5">
            <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>
                <?= $form->field($model, 'biometric_id')->textInput(['type' => 'number']) ?>
                <?= $form->field($model, 'first_name') ?>
                <?= $form->field($model, 'last_name') ?>
                <?= $form->field($model, 'username') ?>
                <?= $form->field($model, 'address') ?>
                <?= $form->field($model, 'email') ?>
                <?= $form->field($model, 'password')->textarea()->hiddenInput()->label(false) ?>
				<?= $form->field($model, 'finger')->textarea()->hiddenInput(['id' => 'txtIsoTemplate'])->label(false) ?>
				
                <div class="form-group">
	                <?= Html::button('Get Biometric', ['class' => 'btn btn-primary', 'name' => 'biometric', 'onclick' => 'return Capture()', 'id' => 'biometric']) ?>
                    <?= Html::submitButton('Signup', ['class' => 'btn btn-primary', 'id' => 'signup-btn', 'disabled'=>'disabled', 'name' => 'signup-button']) ?>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
        <div class="col-lg-5 pull-right">
        <input type="text" value="" name="status" disabled="disabled" id="txtStatus" class="form-control" /> <br>
       Quality <input type="text" value="" disabled="true" name="quality" id="txtQuality" class="form-control" />
                <img id="imgFinger" width="120px" height="150px" alt="Finger Image" />
        </div>
    </div>
</div>
