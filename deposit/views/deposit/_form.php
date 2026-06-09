<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use yii\helpers\Json;
/* @var $this yii\web\View */
/* @var $model app\modules\deposit\models\Deposit */
/* @var $form yii\widgets\ActiveForm */
$group = app\modules\setup\models\Groups::find()->where(['name'=>'Bank'])->one();
$bank_list = app\modules\setup\models\Ledgers::find()->where(['group_id'=>$group->id,'code'=>"Bank"])->orderBy("name ASC")->all();
?>

<div class="deposit-form">

    <?php $form = ActiveForm::begin(); ?>
	<?php //echo $form->errorSummary($model); ?>
	<div class = "row">
		<?php 
		/* 	if(!$model->isNewRecord){
						if($model->source_ledger_id !=NULL || $model->source_ledger_id !="")
							
							$model->choosepaymenttype = 0;
						else
							$model->choosepaymenttype = 1;
			} */
			//$model->choosepaymenttype = 0;
            echo $form->field($model, 'choosepaymenttype')->radioList(['cash' => 'Cash', 'cheque' => 'Cheque'], [ 'item' => function($index, $label, $name, $checked, $value) {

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
									  $("#chq").hide();
									  $("#amt").show();
									  $("#btn").show();
									  $("#remark").show();
									
                                   
                                  }else{
                                      $("#chq").show();
									  $("#amt").show();
									  $("#btn").show();
									  $("#remark").show();
									
                                  }
                    '
                    ]
            )
            ->label(false);
			?>
	</div>
	<div class="row">
	<div class="col-md-3" id="chq">
		<?= $form->field($model, 'cheque_no')->textInput(['maxlength' => true]) ?>
	</div>
	
	<div class="col-md-3" id="amt">
		<?= $form->field($model, 'amount')->textInput(['maxlength' => true]) ?>
	</div>
	
	<div class="col-md-3" id="remark">
		<?= $form->field($model, 'remark')->textArea(['maxlength' => true,'rows'=>4]) ?>
	</div>
	</div>

    <div class="form-group" id="btn">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'  ,
		'onclick'=>'
		/* var c = $("#deposit-choosepaymenttype").find(":checked").val();
		if(c=="cash"){
			var amt = $("#deposit-amount").val();
		$.post("index.php?r=deposit%2Fdeposit%2Fcashamount",function(data)
			{
				 var data = $.parseJSON(data);
				 
				 $("#deposit-amount").val("");
				 if(amt > data){
					 alert("Deposit amount cannot be greater than daily cash at hand which is "+data);
					 $("#deposit-amount").val("");
				 }
				 
			})
			
			 } */
		'  ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<input type="hidden" id="phpbal" >
<?php
$script = <<< JS
           
	$(document).ready(function () {
	  $('#chq').hide();
	  $('#amt').hide();
	  $('#btn').hide();
	  $('#remark').hide();
	 
});
        
JS;
$this->registerJs($script);
?>
