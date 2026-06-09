<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\db\Query;

use app\modules\expenditure\models\Entries;
use app\modules\expenditure\models\Entryitem;
use app\modules\expenditure\models\Entrytype;
use app\modules\expenditure\models\Groups;
use app\modules\expenditure\models\Ledgers;
use app\modules\distribution\models\Branch;
/* @var $this yii\web\View */
/* @var $model app\modules\expenditure\models\Expenditure */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="expenditure-form">

    <?php $form = ActiveForm::begin(['id'=>'expenditure-form']); ?>
	<?php echo $form->errorSummary($model, NULL, NULL, array("class" => "standard-error-summary")); ?>
    <div class = "row">
        <div class = "col-sm-2">
            <?= $form->field($model, 'expenditure_no')->textInput(['maxlength' => true, 'placeholder' => 'keep it blank for autogeneration']) ?>
        
            <?= $form->field($model, 'status')->textInput(['maxlength' => true, 'readonly' => true]) ?>

        </div>
        <div class = "col-sm-4">
       
            <?php if(Yii::$app->user->can('admin'))
                {
                    echo $form->field($model, 'branch_id')->widget(Select2::classname(), [
                    'data' => ArrayHelper :: map(Branch::find()->all(),'id','branch_name'),
                    'language' => 'en',
                    'options' => [
                                    'placeholder' => 'Select Branch',
                                 ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],

                    ])->label("Branch");


                }else{
                      $branch = Branch::findOne(['id' => Yii::$app->user->identity->branchs]);
                      echo $form->field($branch,'branch_name')->textInput(['readonly'=>true]);
                      $model->branch_id = $branch->id;
                      echo $form->field($model, 'branch_id')->hiddenInput()->label(false);
                } 
            ?>
       
            <?php
				$group = Groups::findOne(['code' => "Acc"]);
				echo $form->field($model, 'c_ledger_id')->radioList(ArrayHelper::map(Ledgers::find()->where(['in', 'code', ['Cash', 'Bank']])->all(),'id','name'));?>
        
            <?php
            if($id && $type == 'fuel') {
                echo '<label>Debit Ledger:</label><div><b class="text-primary">FUEL CHARGE</b></div>';
                echo '<div class="hidden">';
            }
            if($id && $type == 'labour') {
                echo '<label>Debit Ledger:</label><div><b class="text-primary">LABOUR CHARGE</b></div>';
                echo '<div class="hidden">';
            }
			$group = Groups::findOne(['code' => "DailyEx"]);
			echo $form->field($model, 'd_ledger_id')->widget(Select2::classname(), [
                                        'data' => ArrayHelper:: map(Ledgers::find()->where(['in', 'group_id', (new Query())->select('id')->from('groups')->where(['parent_id' => $group->id])])->all(),'id','name'),
                                        'language' => 'en',
                                        'options' => ['placeholder' => 'enter Debit Ledger',
                                                    ],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],                        
                                    ]);
            if($id) {
                echo '</div>';
            }
            ?>
        </div>
        <div class = "col-sm-4">
            <?= $form->field($model, 'remark')->textarea(['rows' => 6]) ?>
        </div>
    </div>
    
       
    <?= $form->field($model, 'amount')->textInput(['maxlength' => true]) ?>

    

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'id'=>'submit-btn']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
$this->registerJs(<<<JS
$("#expenditure-form").on("beforeSubmit", function() {
    $("#submit-btn").prop("disabled", true);
    $("#submit-btn").text("Saving...");
});
JS
);