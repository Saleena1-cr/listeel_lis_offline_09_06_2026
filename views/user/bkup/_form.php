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

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'first_name')->textInput() ?>
    <?= $form->field($model, 'last_name')->textInput() ?>
    <?= $form->field($model, 'username') ?>
    <?= $form->field($model, 'address') ?>
    <?= $form->field($model, 'email') ?>
    <?= $form->field($modelUserBranch, 'branch_id')->dropDownList(
                                ArrayHelper :: map(Branch::find()->all(),'id','branch_name'),
                                [
                                'prompt' => 'Select Branch',
                                ])->label("Branch");?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
