<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use dosamigos\datepicker\DatePicker;
use kartik\select2\Select2;

use app\modules\mistry\models\Mistry;

$mistry_arr = ArrayHelper::map(Mistry::find()->where(['status' => 1])->all(), 'id', 'name');

?>

<div class="project-mistry-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-12">
            <!-- <?//= $form->field($model, 'mistry_id')->dropDownList($mistry_arr, ['class' => 'form-control'])->label('Mistry Name') ?> -->
            <label for="projectmistry-mistry_id">Mistry Name</label>
                <?=
                $form->field($model, 'mistry_id')->widget(Select2::classname(), [
                    'data' => $mistry_arr,
                    'language' => 'en',
                    'options' => ['placeholder' => '--Select--',
                                ],
                    'pluginOptions' => [
                        'allowClear' => true,
                        'multiple' => false,
                    ],
                ])->label(false);
                ?>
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
            <?= Html::Button('Send OTP to Customer ' , ['id' => 'otp_sent_btn', 'class' => 'btn btn-danger btn-block', 'data-cust' => $customerModel->id ]) ?>
            <div class="text-center d-none" id="otp_message" style="margin-top: 8px;"></div>
        </div>
        <div id="otp_verify">
            <div class="col-md-12">
                <?= $form->field($model, 'otp')->textInput(['class' => 'form-control', 'placeholder' => 'Enter OTP'])->label('') ?>
            </div>
            <div class="col-md-12 text-center">
                <?= Html::Button('Verify / Add' , ['id' => 'otp_verify_btn', 'class' => 'btn btn-success', 'data-cust' => $customerModel->id ]) ?>
            </div>
        </div>
        

        <br>
    </div>

    <div class=" form-group text-center">
        <?= Html::submitButton($model->isNewRecord ? 'Add' : 'Update', ['id' => 'submit_btn', 'class' => 'btn btn-success d-none']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>


<?php
$otpUrl = Url::to(['project-mistry/otp']);
$otpVerifyUrl = Url::to(['project-mistry/verify-otp']);
$script = <<< JS

$(document).ready(function() {

    function timer(remaining) {
      var m = Math.floor(remaining / 60);
      var s = remaining % 60;
      
      m = m < 10 ? '0' + m : m;
      s = s < 10 ? '0' + s : s;
      // document.getElementById('timer').innerHTML = m + ':' + s;
      document.getElementById('otp_sent_btn').innerHTML = 'Resent OTP in ' + m + ':' + s;
      remaining -= 1;
      
      if(remaining >= 0) {
        setTimeout(function() {
            timer(remaining);
        }, 1000);
        return;
      }
      
      // Do timeout stuff here
      $('button#otp_sent_btn').html('Sent OTP to Customer');
      $('button#otp_sent_btn').prop('disabled',false);
    }

    $('#otp_sent_btn').on('click', function (e) {
     var cust_id = $(this).data("cust");      

     $.ajax({
             url: '$otpUrl',
             data: {cust_id: cust_id },
             method:'POST',
             'content-type':'json',
             beforeSend:function(){
                    $('button#otp_sent_btn').prop('disabled',true);
                    timer(60);
                },
            // error:function( x ) {
            //             alert(‘An error occurred, please try again’);    
            //      },
             complete:function(){
                    // $('button#otp_sent_btn').prop('disabled',false);
                },
             success: function(data){
                    var data = $.parseJSON(data);   
                        if(data.success=='true'){
                            // $('#otp_message').html('<small class="text-success"> '+ data.msg +' </small>');
                            $('#otp_message').removeClass("d-none");
                            $('#otp_message').addClass("d-none");
                            $('#otp_verify').removeClass("d-none");
                            $('#projectmistry-otp').val('');
                            return false;
                        }else{
                            $('#otp_message').html('<small class="text-success"> '+ data.msg +' </small>');
                            $('#otp_message').removeClass("d-none");

                            // $('button#otp_sent_btn').prop('disabled',false);
                            return false;
                        }
               }
          });
    }); 

    $('#otp_verify_btn').on('click', function (e) {
     var cust_id = $(this).data("cust");      
     var otp_val = $('#projectmistry-otp').val();
     // e.preventDefault();

     if(!$('#projectmistry-otp').val().match('[0-9]{6}'))  {
        alert("Please put 6 digit Otp number");
        return;
     }  

     $.ajax({
             url: '$otpVerifyUrl',
             data: {cust_id: cust_id, otp_val: otp_val },
             method:'POST',
             'content-type':'json',
             beforeSend:function(){
                    $('button#otp_verify_btn').prop('disabled',true);
                },
            // error:function( x ) {
            //             alert(‘An error occurred, please try again’);    
            //      },
             complete:function(){
                    $('button#otp_verify_btn').prop('disabled',false);
                },
             success: function(data){
                    var data = $.parseJSON(data);   
                        if(data.success=='true'){
                            $('#otp_sent_btn').addClass("d-none");
                            $('#otp_message').html('<small class="text-success"> '+ data.msg +' </small>');
                            $('#otp_message').addClass("d-none");
                            $('#otp_verify').addClass("d-none");
                            $("#submit_btn").submit();
                            $('#submit_btn').removeClass("d-none");
                            return false;
                        }else{
                            $('#otp_message').html('<small class="text-danger"> '+ data.msg +' </small>');
                            $('#otp_message').removeClass("d-none");
                            // $('#otp_verify').addClass("d-none");
                            // $('button#otp_sent_btn').prop('disabled',false);
                        }
               }
          });
    });   
});


JS;
$this->registerJs($script);
?>