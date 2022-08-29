<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \app\models\LoginForm */

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-login">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Please fill out the following fields to login:</p>

    <div class="row">
        <div class="col-lg-5">
            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
                <?= $form->field($model, 'username') ?>
                <?= $form->field($model, 'password')->hiddenInput()->label(FALSE) ?>
                <span id="errors"></span>
              <!--  <?= $form->field($model, 'rememberMe')->checkbox() ?> -->
                <div class="form-group">
                    <?= Html::Button('Scan Biometric', ['class' => 'btn btn-primary', 'onclick' => 'Match()', 'name' => 'login-button']) ?>
                </div>
            <?php ActiveForm::end(); ?>
        </div>

    </div>
</div>
