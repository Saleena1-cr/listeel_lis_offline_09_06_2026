<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model app\modules\deposit\models\Deposit */
/* @var $form yii\widgets\ActiveForm */
$group = app\modules\setup\models\Groups::find()->where(['name'=>'Bank'])->one();
$bank_list = app\modules\setup\models\Ledgers::find()->where(['group_id'=>$group->id,'code'=>"Bank"])->orderBy("name ASC")->all();
?>

<div class="deposit-form">

    <?php $form = ActiveForm::begin(); ?>
	<?php echo $form->errorSummary($model); ?>
	<div class = "row">
		<?php 
		/* 	if(!$model->isNewRecord){
						if($model->source_ledger_id !=NULL || $model->source_ledger_id !="")
							
							$model->choosepaymenttype = 0;
						else
							$model->choosepaymenttype = 1;
			} */
			//$model->choosepaymenttype = 0;
            echo $form->field($model, 'choosepaymenttype')->radioList(['cash' => 'Cash', 'bank' => 'Bank Transfer'], [ 'item' => function($index, $label, $name, $checked, $value) {

            $return = '<label class="modal-radio">';
            $return .= '<input type="radio" name="' . $name . '" value="' . $value . '" tabindex="3">';
            $return .= '<i></i>';
            $return .= '<span>' . ucwords($label) . '</span>';
            $return .= '</label>';

            return $return;
        },
                'onclick' => '  
                                  var ptype = $("#deposit-choosepaymenttype").find(":checked").val()
                                  if(ptype=="cash"){
									  $("#frombank").hide();
									  $("#tobank").show();
									  $("#amt").show();
									  $("#btn").show();
									  $("#remark").show();
									  $("#deposit-c_ledger_id").select2("val", "");
									  $("#deposit-d_ledger_id").select2("val", "");
                                   
                                  }else{
                                      $("#tobank").show();
									  $("#frombank").show();
									  $("#amt").show();
									  $("#btn").show();
									  $("#remark").show();
									 $("#deposit-c_ledger_id").select2("val", "");
									  $("#deposit-d_ledger_id").select2("val", "");
                                  }
                    '
                    ]
            )
            ->label(false);
			?>
	</div>
	<div class="row">
	
	<div class="col-md-3" id="frombank">
	
		<?php 
		echo  $form->field($model, 'c_ledger_id')->widget(Select2::classname(), [
            'data' => ArrayHelper::map($bank_list, 'id', 'name'),
            'language' => 'de',
            'options' => ['prompt' => 'Select Bank', 'placeholder' => 'Bank'],
            'pluginOptions' => [
                'allowClear' => true
            ],
        ])->label("From Bank");
		//echo $form->field($model, 'c_ledger_id')->dropdownlist([ArrayHelper::map($bank_list, 'id', 'name')],['prompt' => 'Select Bank']) ?>
	</div>
	<div class="col-md-3" id="tobank">
	
		<?php 
		echo  $form->field($model, 'd_ledger_id')->widget(Select2::classname(), [
            'data' => ArrayHelper::map($bank_list, 'id', 'name'),
            'language' => 'de',
            'options' => ['prompt' => 'Select Bank', 'placeholder' => 'Bank'],
            'pluginOptions' => [
                'allowClear' => true
            ],
        ])->label("To Bank");
		//echo $form->field($model, 'd_ledger_id')->dropdownlist([ArrayHelper::map($bank_list, 'id', 'name')],['prompt' => 'Select Bank']) ?>
	</div>
	<div class="col-md-3" id="amt">
		<?= $form->field($model, 'amount')->textInput(['maxlength' => true]) ?>
	</div>
	
	<div class="col-md-3" id="remark">
		<?= $form->field($model, 'remark')->textArea(['maxlength' => true,'rows'=>4]) ?>
	</div>
	</div>

    <div class="form-group" id="btn">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary' /* ,'onclick'=>'var c = $("#deposit-choosepaymenttype").find(":checked").val();
		alert(c);' */ ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
$script = <<< JS
           
	$(document).ready(function () {
	  $('#tobank').hide();
	  $('#frombank').hide();
	  $('#amt').hide();
	  $('#btn').hide();
	  $('#remark').hide();
});
        
JS;
$this->registerJs($script);
?>
