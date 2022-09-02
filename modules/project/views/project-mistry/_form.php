<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use dosamigos\datepicker\DatePicker;

use app\modules\mistry\models\Mistry;

$mistry_arr = ArrayHelper::map(Mistry::find()->where(['status' => 1])->all(), 'id', 'name');

?>

<div class="project-mistry-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'mistry_id')->dropDownList($mistry_arr, ['class' => 'form-control'])->label('Mistry Name') ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'start_date')->widget(
                DatePicker::className(), [
                    'template' => '{addon}{input}',
                    'clientOptions' => [
                        'autoclose' => true,
                        'format' => 'dd-m-yyyy'
                    ]
            ]);?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'end_date')->widget(
                DatePicker::className(), [
                    'template' => '{addon}{input}',
                    'clientOptions' => [
                        'autoclose' => true,
                        'format' => 'dd-m-yyyy'
                    ]
            ]);?>
        </div>
        <div class="col-md-12">
            <?= Html::Button('Sent OTP to Customer' , ['id' => 'otp_sent_btn', 'class' => 'btn btn-danger btn-block', 'data-cust' => $customerModel->id ]) ?>
        </div>
        <br><br>
    </div>

    <div class=" form-group text-center">
        <?= Html::submitButton($model->isNewRecord ? 'Add' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>




<?php
$otpUrl = Url::to(['project-mistry/otp']);
$script = <<< JS

$(document).ready(function() {
    $('#otp_sent_btn').on('click', function (e) {
     alert("Your values are :"+ $(this).data("cust"));  
     var cust_id = $(this).data("cust");      

     $.ajax({
             url: '$otpUrl',
             data: {cust_id: cust_id },
             method:'POST',
             'content-type':'json',
             beforeSend:function(){
                    $('button#otp_sent_btn').prop('disabled',true);
                },
            // error:function( x ) {
            //             alert(‘An error occurred, please try again’);    
            //      },
             complete:function(){
                    $('button#otp_sent_btn').prop('disabled',false);
                },
             success: function(data){
                    var data = $.parseJSON(data);   
                        if(data.success==false){
                            alert(data.msg);
                            return false;
                        }else{
                            // $('#section-1').hide();
                            // $('#section-2').show();
                            alert(data.msg);
                        }
                        
               }
          });



    });   
});


JS;
$this->registerJs($script);
?>