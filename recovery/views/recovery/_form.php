<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

use kartik\select2\Select2;
use app\modules\setup\models\Customer;
use app\modules\sales\models\SalesOrder;
use app\modules\sales\models\SalesOrderInvoice;
use app\modules\purchase\models\PaymentOption;
use app\modules\distribution\models\Branch;
/* @var $this yii\web\View */
/* @var $model app\modules\recovery\models\Recovery */
/* @var $form yii\widgets\ActiveForm */
?>

<style>
.sales_order_table {
    background-color: #f4511e; /* Orange */
    color: #ffffff;
}
.total_color{
    background-color: maroon; /* Orange */
    color: #ffffff;
}
</style>

<div class="row">
    <div class="recovery-form">

    <?php $form = ActiveForm::begin(); ?>
        
        <div class="col-sm-3">
        <?php $customer = Customer::findOne(['id' => $model->cr_id]); 
              echo $form->field($customer, 'customer_name')->textInput(['class' =>"form-control input-sm", 'readOnly' => true ]);
              echo $form->field($customer, 'customer_address')->textInput(['class' =>"form-control input-sm", 'readOnly' => true ]);
              echo $form->field($customer, 'customer_phone')->textInput(['class' =>"form-control input-sm", 'readOnly' => true ]);
               ?>
        </div>

        <div class="col-sm-3">
       
            <?= $form->field($model, 'receipt_no')->textInput(['maxlength' => true, 'class' =>"form-control input-sm " , 'placeHolder' => "KEEP BLANK FOR AUTO GENERATION"])->label("receipt_no") ?>
            <?= $form->field($model, 'status')->textInput(['maxlength' => true, 'class' =>"form-control input-sm " , 'readOnly' => true ]); ?>
        
            <?= $form->field($model, 'salected_id')->textInput(['class' =>"form-control input-sm",'readOnly' => true])->label(""); ?>
         </div>

        <div class="col-sm-3">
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
         
                <?= $form->field($model, 'payment_mode')->dropDownList(
                                    ArrayHelper::map(PaymentOption::find()->all(),'id','payment_option'),
                                     [
                                     'prompt' => 'Select payment mode',
                                     ]); ?>
            
            <?= $form->field($model, 'amount')->textInput(['maxlength' => true, 'class' =>"form-control input-sm" , 
                'oninput' => '
                            if($("#recovery-payment_mode").val() == "" || $("#recovery-payment_mode").val() == null ){
                                alert("select payment mode first");
                                $("#recovery-amount").val("");
                            }
                             //alert($(this).val())
                             var amt = $(this).val();
                             $("#receive_amount").html(amt);

                             //to remove all the check value when the amount is change
                             $(":checkbox:checked").each(function(i){
                                    var salesOrderNo =$(this).attr("salesOrderNo");
                                    $("#due_sum").html("<span id = findtotal value ="+0+">"+0+"</span>");
                                    $("#recovery-salected_id").val(" ");
                                    $("#id"+salesOrderNo).remove();
                                    return this.checked = false;
                                    
                                });
                            ']) ?>
            </div>

        <div class="col-sm-3">
        <?= $form->field($model, 'remark')->textarea(['rows' => 4]) ?>
        
        </div>
    </div>
</div>

<div class = "row">

    <div class="sales_order-form">
        <div class = "col-lg-6">
            <table border="5" style="width:100%" class = "table table-hover table-striped table-responsive" >
            <caption>Customer due Sales order</caption>
            <thead class="total_color">
                <tr>
                    <th>Sales order number</th>
                    <th>Status</th>
                    <th>Total amount</th>
                    <th>Total Payment</th>
                    <th colspan="2">Total DUE</th>
                    <!-- <th><label><input type='checkbox' value = ?></label>  -->
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; foreach ($query as $i => $sales): ?>
                <tr>
                <td>
               
                  <?php  echo $sales['sales_order_no']."\n"; ?>
                  
                </td>
                <td>
                  <?php  echo $sales['sales_order_status']."\n"; ?>
                </td>
                <td>
                    <?php  echo $sales['Total_amount']."\n"; ?>
                </td>
                <td>
                    <?php  echo $sales['Total_payment']."\n"; ?>
                </td>
                <td>
                    <?php  echo $sales['Total_due']."\n"; ?>
                </td>
                <td>
                <label><input salesOrderNo = "<?php echo $sales['sales_order_no'] ?>" type='checkbox' name='check_list[]' value = <?php echo $sales['id'] ?> salesDue = <?php echo $sales['Total_due'] ?>></label>
                
                </td> 
                </tr>    
                <?php $total = $total + $sales['Total_due']; endforeach ?>
            </tbody>
            <thead>
                <tr class = "total_color">
                    <td></td>
                    <td></td>
                    <td></td>
                    <th >
                        <?php echo "total due = "; ?>
                    </th>
                    <th colspan="2" id = "total_due">
                    <?php echo $total; ?>
                    </th>
                </tr>
            </thead>
            </table>
        </div>
        <div class = "col-lg-6">
            <div class = "row">
                <table border="5" style="width:100%" class = "table table-hover table-striped table-responsive" >
                    <caption>Sales order for which we its is going to paid</caption>
                    <thead class="total_color">
                        <tr>
                            <th>Sales order number</th>
                            <th>Total DUE</th>
                        </tr>
                    </thead>
                    <tbody id="targetDIV">
                    </tbody>
                    <thead class="total_color">
                    <tr>
                        <td>Total</td>
                        <td id = "due_sum"></td>
                    </tr>
                </thead>
                </table>
            </div>
            <div class = "row">
                <table border="5" style="width:100%" class = "table table-hover table-striped table-responsive" >
                    <caption>Sales order for which we its is going to paid</caption>
                    <thead style = "background-color: #99ff99">
                     <tr>
                      <th>PAYABLE AMOUNT</th>
                      <th><?php echo "Rs."." ".$total; ?></th>
                      </tr>
                      <tr>
                      <th>Receive AMOUNT</th>
                      <th id = "receive_amount"> </th>
                      </tr>
                </thead>
                </table>
            </div>
            <div class="form-group">
                <?= Html::submitButton( $model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'name' => 'submit', 
                    'onclick' => ' 
                                    var find = $("#findtotal").attr("value");
                                    var given =  $("#recovery-amount").val();
                                    var answers;

                                    //if no amount is given 
                                     if(given == "" || given == null){
                                        alert("Please enter the amount to be given");
                                        return false;
                                     }

                                    //if no value is check 
                                     var checkFlag = "n";
                                      $(":checkbox:checked").each(function(i){
                                            checkFlag = "y";
                                        });
                                        if(checkFlag == "n"){
                                            alert("Please check atlist one item");
                                            return false;
                                        }

                                    $.each($("#targetDIV #kingKong"), function() {
                                            answers = $(this).attr("salesOrder");
                                          });

                                    if(parseInt(find) > parseInt(given)){
                                            var total = parseInt(find) - parseInt(given);
                                            return confirm("there is due of "+total+". This due will goes to salesOrderNo "+answers);
                                    }else if(parseInt(find) < parseInt(given)){
                                        var total = parseInt(given) - parseInt(find);
                                        alert("there is Advance of "+total+"  Please Give The Exact amount!!!");
                                        return false;
                                    }
                                '

                ]) ?>
                <span style="color: #f00"> Create carefuly there is no edit or cancel option</span>
            </div>
        </div>
    </div>
    
    <?php ActiveForm::end(); ?>
</div>

<?php
$script = <<< JS

$(":checkbox").click(function(){
    var salesOrderNo =$(this).attr("salesOrderNo");
    var salesDue =$(this).attr("salesDue");
    var salesId = $(this).val();
    var display = "id";
    var find = $("#findtotal").attr("value");
    var given =  $("#recovery-amount").val();
    var val = $(this).val();
    if($('#recovery-amount').val())
    {

        if(parseInt(find) < parseInt(given))
        {

            if (this.checked)
            {
                    $("#targetDIV").append("<tr id = id"+salesOrderNo+"><td><input  id ='kingKong' type = 'text' value = "+salesId+" salesOrder = "+salesOrderNo+" style = 'display:none'>"+salesOrderNo+"</td><td>"+salesDue+"</td></tr>");

                    // this part help in taking the id according to user choice
                    var answers = [];
                    $.each($('#targetDIV #kingKong'), function() {
                        answers.push($(this).val());
                      });
                    $('#recovery-salected_id').val(answers);

                    if($("#findtotal").attr("value") != 0){
                        var sum_due = $("#findtotal").attr("value");
                        var sum = parseFloat(sum_due) + parseFloat(salesDue);
                        $("#due_sum").html("<span id = findtotal value ="+sum+">"+sum+"</span>");
                    }else{
                     $("#due_sum").html("<span id = findtotal value ="+salesDue+">"+salesDue+"</span>");
                    }

            }
            else{
                    if($("#findtotal").attr("value") != 0){
                        var salesDue = $(this).attr("salesDue");
                        var sum_due = $("#findtotal").attr("value");
                        var sum = parseFloat(sum_due) - parseFloat(salesDue);
                        $("#due_sum").html("<span id = findtotal value ="+sum+">"+sum+"</span>");
                    }else{
                     $("#due_sum").html("<span id = findtotal value ="+$(this).attr("salesDue")+">"+$(this).    attr("salesDue")+"</span>");
                    }
                    $('#id'+salesOrderNo).remove();

                    var answers = [];
                    $.each($('#targetDIV #kingKong'), function() {
                    answers.push($(this).val());
                    });
                    $('#recovery-salected_id').val(answers);
                }
        }else
        {
            if (this.checked)
            {
                alert("You can't select more!!");
                this.checked = false;
            }
            else
            {//this will help to remove the check value
               if($("#findtotal").attr("value") != 0)
                {
                        var salesDue = $(this).attr("salesDue");
                        var sum_due = $("#findtotal").attr("value");
                        var sum = parseFloat(sum_due) - parseFloat(salesDue);
                        $("#due_sum").html("<span id = findtotal value ="+sum+">"+sum+"</span>");
                }else{
                     $("#due_sum").html("<span id = findtotal value ="+$(this).attr("salesDue")+">"+$(this).    attr("salesDue")+"</span>");
                }
                $('#id'+salesOrderNo).remove(); 
            }

            var answers = [];
            $.each($('#targetDIV #kingKong'), function() {
                answers.push($(this).val());
            });
            $('#recovery-salected_id').val(answers);
        }
    }else{
        alert("enter the amount to be given first!!");
        return this.checked = false;
    }   
    
})

//this will help to display the amount that is going to take
function def_value(){
    $("#due_sum").html("<span id = findtotal value = "+0+">"+0+"</span>");
}


window.onload = def_value();
JS;
$this->registerJs($script);
?>
