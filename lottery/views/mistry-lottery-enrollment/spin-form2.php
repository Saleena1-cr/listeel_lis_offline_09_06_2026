<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\modules\mistry\models\Mistry;
use app\modules\lottery\models\MistryLotteryEnrollment;

$lottery_phase = MistryLotteryEnrollment::find()->select('max(phase) as phase')->asArray()->where(['mistry_lottery_id' => $model_lottery->id,'status' => 1])->one();
$phase_number = is_null($lottery_phase['phase']) ? 1 : $lottery_phase['phase'] + 1;
$subquery = MistryLotteryEnrollment::find()->asArray()->select('mistry_id')->where(['mistry_lottery_id' => $model_lottery->id,'status' => 1, 'win' => 0]);

$lottery_members = ArrayHelper::map(Mistry::find()->where(['status' => 1])->andWhere(['in', 'id', $subquery])->all(), 'id', 'name');
// var_dump($lottery_members); die;

$model->reward_amount = $model_lottery->amount;
?>
<style type="text/css">
.round-button {
  width:14%;
  margin-bottom: 15px;
}
.round-button-circle {
  width: 100%;
  height:0;
  padding-bottom: 75%;
  border-radius: 50%;
  border:10px solid #cfdcec;
  overflow:hidden;
        
  background: #F22F2F; 
  box-shadow: 0 0 3px gray;
}
.round-button-circle:hover {
  background:#F70101;
}
.round-button a {
  display:block;
  float:left;
  width:100%;
  padding-top:46%;
  padding-bottom:50%;
  line-height:1em;
  margin-top:-0.5em;
        
  text-align:center;
  color:#e2eaf3;
  font-family:Verdana;
  font-size:1.2em;
  font-weight:bold;
  text-decoration:none;
}

.background-red{
        background: red;
    }
a.disabled {
  pointer-events: none;
  cursor: default;
}

</style>
<style type="text/css">
    #overlay-spinner{   
  position: absolute;
  top: 1px;
  z-index: 100;
/*  width: 100%;*/
/*  height:100%;*/
  display: none;
/*  background: rgba(0,0,0,0.6);*/
  left: 43.7%;  
}
.cv-spinner {
  height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;  
}
.spinner {
    width: 105px;
    height: 105px;
    border: 4px #cfdcec solid;
    /*border-top-color: rgb(207, 220, 236);
    border-top-style: solid;
    border-top-width: 4px;*/
    border-top: 2px #a64040 solid;
    border-radius: 61%;
    animation: sp-anime 0.8s infinite linear;
}
@keyframes sp-anime {
  100% { 
    transform: rotate(360deg); 
  }
}
.is-hide{
  display:none;
}
</style>



<div class="mistry-lottery-enrollment-form">
    <div class="row mb-0">
      <div class="col-md-6">
          <h3 class="text-danger">LOTTERY PHASE - <?= $phase_number ?></h3>
      </div>
      <div class="col-md-6" align="right">
          <button class="btn btn-outline-warning" onclick="window.history.back()"><i class="glyphicon glyphicon-arrow-left" aria-hidden="true"></i> Back</button>
      </div>
    </div>
    
    <div class="row"> 
        <div class="col-md-3">
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'spin_member_count')->textInput() ?>

            <?= $form->field($model, 'reward_amount')->textInput() ?>

            <div class="form-group">
                <!-- <?//= Html::submitButton($model->isNewRecord ? 'Submit' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?> -->
            </div>

            <?php ActiveForm::end(); ?>
        </div>

        <div class="col-md-9">
            
            <div class="row" style="background: #dbdbdb87;
                border: 1px solid #d2d1d1;
                box-shadow: 10px 10px 5px #c1bbbb;
                border-radius: 8px;
                padding: 20px;" >
                <div class="col-md-12 ">

                    <div class="round-button center-block">
                        <div class="round-button-circle">
                            <a href="#" id="spin_btn" class="round-button <?= count($lottery_members) == 0 ? 'disabled' : '' ?>">SPIN</a>
                            <div id="overlay-spinner">
                              <div class="cv-spinner">
                                <span class="spinner"></span>
                              </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-md-12 d-none" >
                    <div class="panel panel-default" style="background-color:#bae1b9;">
                        <div class="panel-body" id="parentDivMemberIdWon">
                            <h4 class="" style="font-weight:bold;">Winner:</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="panel panel-default" style="background-color:#bdc8c1;">
                      <div class="panel-body" id="parentDivMemberId">
                            <?php if(count($lottery_members) > 0){?>
                                <?php foreach ($lottery_members as $id => $name) { ?>
                                    <div class="col-md-3" id="<?= $id ?>" style="margin-bottom: 10px;">
                                        <div  class="lottery_members text-center" style="background-color:white;border:1px solid #a5d0b4;margin: 0px;">
                                            <div class="text-dark" style="font-weight:bold;padding:5px;">
                                                <?= $name ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php }else{ ?>
                                 <h4 class="text-danger">Mistry not found.</h4>
                            <?php } ?>    

                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>   

<?php 

$url = Url::to(['mistry-lottery-enrollment/winner']);

$this->registerJs(
<<<JS

var won_member_ids = []; 
var max_winner_check = 0;
$('a#spin_btn').click(function (e) {
    e.preventDefault()
    $('a#spin_btn').addClass("disabled"); // disable button once click
    // const a = e.target;
    var no_members = $('#mistrylotteryenrollment-spin_member_count').val();
    if(no_members == ''){
        alert('Please enter number of winner');
        $('a#spin_btn').removeClass("disabled");
        $("#mistrylotteryenrollment-spin_member_count").focus();
        return false;
    }

    var money = $('#mistrylotteryenrollment-reward_amount').val();  
    if(money == '' || money == 0){
        alert('Please enter Reward Amount...');
        $('a#spin_btn').removeClass("disabled");
        $("#mistrylotteryenrollment-reward_amount").focus();
        return false;
    }


    // for (let m=0; m<no_members; m++){    
        var member_ids = []; // members array to spin lottery
        $('#parentDivMemberId').children().each( (index, element) => {
            //finding member id who is participant
            if(jQuery.inArray(element.id, won_member_ids) === -1) { // filter member already won
                member_ids.push(element.id);
            }
            
         });

        if(max_winner_check == 0){
            if(no_members > member_ids.length){
                $('a#spin_btn').removeClass("disabled");
                $("#mistrylotteryenrollment-spin_member_count").focus();
                alert('Sorry, Winning person number greater than Lottery Member.');
                return false;
            }else{
                max_winner_check = 1;
            } 
        }
console.log(member_ids);
console.log(Math.random() * member_ids.length);
console.log(member_ids[Math.floor(Math.random() * member_ids.length)]);
// return false;
        if(member_ids.length == 0){
            $('a#spin_btn').addClass("disabled");
            $('#parentDivMemberId').append("<h3 class='text-danger text-center'>No Mistry found.</h3>");
            return false;
        } 

        var won_id = 0;
        $("#overlay-spinner").fadeIn(300);　// spin fade in
        for (let i=0; i<=100; i++) {
            (function(i){
                setTimeout(function(){

                    //changing background for all members 
                     for (let k=0; k<member_ids.length; k++){
                        $('#'+member_ids[k]+' div').css({'background-color': 'white'});
                     }

                    // changing background randomly for each member 
                    won_id = member_ids[Math.floor(Math.random() * member_ids.length)];
                    $('#'+won_id+' div').css({'background-color': '#5cb85c'}); 

                    if(i==100){ 
                        won_member_ids.push(won_id);    //adding won member id to won member array
                        // console.log(won_member_ids); 
                        // console.log(member_ids); 

                        // dispalying won member
                        $('#'+won_id+' div').css({'background-color': 'white'}); 
                        var won_div = $("#"+won_id).clone();
                        $("#"+won_id+' div').css({'background-color': '#bae1b9'});    //removing wom member from lottery spin
                        $('#parentDivMemberIdWon').append(won_div).show();
                        $('#parentDivMemberIdWon').parent().parent().show();
                        $('a#spin_btn').removeClass("disabled");
                        $("#overlay-spinner").fadeOut(300); // spin fade out
                        //congratulation javascript
                        $.confetti.start();
                         setTimeout( function(){ 
                            $.confetti.stop(); 
                          }  , 3000 );

                        // Call ajax saving winner
                        SaveWinner($model_lottery->id, $phase_number, won_id, money);   
                    }
                    
                }, 100 * i);
                
            }(i));  
        }
    // }   

    //check to no of win    
    if(won_member_ids.length + 1 == no_members){
        $('#spin_btn').prop("onclick", null).off("click").html('Closed<br><span style="font-size:20px; color:#fff;" class="glyphicon glyphicon-remove-sign"></span>').css({cursor:"default"});
        return false;
    }else{ 
        //spin count remaining  
        let spin_counter = no_members - (won_member_ids.length + 1);
        $('#spin_btn').html('SPIN <div class="badge text-success" style="padding:2px">'+ spin_counter +'</div>').css({cursor:"pointer"});
    }
});

function SaveWinner(lottery_id, phase_no, mistery_id, amount){
    // alert(phase_no);
    $.ajax({
             url: '$url',
             data: {lottery_id: lottery_id, phase_no:phase_no, mistery_id:mistery_id, amount:amount},
             method:'POST',
             dataType: 'json',
             success: function(data){
                        if(data.status=='true'){
                            // alert('successfully save');
                        }else{
                            alert('Fail to Save. Please Re-Spin Lottery. !!!');
                            location.reload();
                        }
                        
               },
              error: function (data, textStatus, jqXHR) { 
                    // console.log(textStatus); 
                }
          });
}


JS
);