<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \app\models\LoginForm */

?>
<div class="site-login">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Please Enter your password</p>

    <div class="row">
        <div class="col-lg-5">
            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
              <!--  <?= $form->field($model, 'username') ?> -->
                <?= $form->field($model, 'password')->passwordInput() ?>
                <div class="form-group">
                    <?= Html::submitButton('Login', ['class' => 'btn btn-primary', 'name' => 'CHECK']) ?>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
