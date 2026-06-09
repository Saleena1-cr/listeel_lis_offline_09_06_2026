<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\distribution\models\Branch;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\models\BranchCashTransfer */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="branch-cash-transfer-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class = "row">    
        <div class = "col-sm-4">
        <?php //if(Yii::$app->user->can('admin')){
               echo $form->field($model, 'source_branch')->dropDownList(
                        ArrayHelper :: map(Branch::find()->where(['branch_active_status' => "y"])->all(),'id','branch_name'),
                             [
                                      'prompt' => 'Source Branch',
                                      'onchange'=>'$.post("index.php?r=deposit/branch-cash-transfer/filter_branch&id="+$(this).val(),function(data)
                                            {
                                                
                                                $("#branchcashtransfer-target_branch").html(data);
                                                 
                                                 
                                            })',

                                ]);
                    ?>

        
        </div>
        <div class = "col-sm-4">
        <?= $form->field($model, 'target_branch')->dropDownList(
                        ArrayHelper :: map(Branch::find()->where(['branch_active_status' => "y"])->all(),'id','branch_name'),
                             [
                                      'prompt' => 'Target Branch'

                    ]); ?>
        </div>
    </div>

    <div class = "row">    
        <div class = "col-sm-4">
            <?= $form->field($model, 'amount')->textInput(['maxlength' => true]) ?>
        </div>
        <div class = "col-sm-4">
            <?= $form->field($model, 'discription')->textArea(['maxlength' => true]) ?>
        </div>
    </div>

    <!--?= $form->field($model, 'received_by')->textInput() ?-->

    

    <!--?= $form->field($model, 'transfer_date')->textInput() ?-->

    <!--?= $form->field($model, 'received_date')->textInput() ?-->

    


    <!--?= $form->field($model, 'status')->textInput() ?-->

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
