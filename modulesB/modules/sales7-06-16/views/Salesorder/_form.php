<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use wbraganca\dynamicform\DynamicFormWidget;
use kartik\popover\PopoverX;

use app\modules\sales\models\Item;
use app\modules\sales\models\Itemuom;
use app\modules\sales\models\Financialyear;
use kartik\select2\Select2;
use yii\helpers\Json;
use app\modules\sales\models\Uom;
use app\modules\sales\models\Branch;
use app\modules\sales\models\Customer;
use app\modules\sales\models\Salespayment;
use app\modules\sales\models\Paymentoption;
/* @var $this yii\web\View */
/* @var $salesorder app\modules\sales\models\Salesorder */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salesorder-form">

    <?php $form = ActiveForm::begin([
        'id' => 'dynamic-form',
        'options' => [
                    'class' => 'form',
                    //'enctype' => 'multipart/form-data'
                    ],
        ]); ?>
    <div class="row">
<!--
        <div class="col-sm-2">
            <?= $form->field($salesorder, 'id')->textInput() ?>
        </div>
-->
        <div class="col-sm-2">
            <?= $form->field($salesorder, 'sales_order_no')->textInput(['maxlength' => true]) ?>
        </div>
<!--
        <div class="col-sm-2">
            <?=
            $form->field($salesorder, 'financial_year_id')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Financialyear::find()->all(),'id','financial_year_name'),
                'language' => 'en',
                'options' => ['placeholder' => 'Financial Year'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]);
            ?>
        </div>
    -->
        <div class="col-sm-2">
            <?php if(Yii::$app->user->can('admin')){
             echo $form->field($salesorder, 'branch_id')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Branch::find()->all(),'id','branch_name'),
                'language' => 'en',
                'options' => ['placeholder' => 'Branch'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
                ]);
            }else{
                $branch = Branch::findOne(['id' => Yii::$app->user->identity->branchs]);
                  echo $form->field($branch,'branch_name')->textInput(['readonly'=>true]);
                  $salesorder->branch_id = $branch->id;
                  echo $form->field($salesorder, 'branch_id')->hiddenInput()->label(false);
            }
            ?>
        </div>

        <div class="col-sm-3">
            <?=
            $form->field($salesorder, 'customer_id')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Customer::find()->all(),'id','customer_name'),
                'language' => 'en',
                'options' => ['placeholder' => 'Customer','id' => 'CusName',],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]);
            ?>
        </div>
        <div class="col-sm-3">
            <?= $form->field($salesorder, 'customeraddress')->textInput(['maxlength' => true, 'readonly'=>true]) ?>
        </div>
        <!--
        <div class="col-sm-1">
            <?= $form->field($salesorder, 'sales_order_status')->textInput(['maxlength' => true]) ?>
        </div>
        -->
        <div class="col-sm-1">
            <?= $form->field($salesorder, 'sales_order_show_tax')->dropDownList(['N' => 'No', 'Y' => 'Yes',]) ?>
        </div>
    </div>





<div class="row">
    <div class="panel panel-default">
        <div class="panel-heading"><h4><i class="glyphicon glyphicon-envelope"></i> Sale Items</h4></div>
        <div class="panel-body">
             <?php DynamicFormWidget::begin([
                'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                'widgetBody' => '.container-items', // required: css class selector
                'widgetItem' => '.item', // required: css class
                'limit' => 20, // the maximum times, an element can be cloned (default 999)
                'min' => 1, // 0 or 1 (default 1)
                'insertButton' => '.add-item', // css class
                'deleteButton' => '.remove-item', // css class
                'model' => $salesitem[0],
                'formId' => 'dynamic-form',
                'formFields' => [
                    'item_id',
                    'sales_item_uom',
                    'sales_item_qty',
                    'sales_item_discount_price',
                    'sub_total',
                ],
            ]); ?>

            <div class="container-items"><!-- widgetContainer -->
                        <div class="row">
                                <div class="col-sm-2"><label class="control-label">Item Name</label></div>
                                <div class="col-sm-2"><label class="control-label">Uom</label></div>
                                <div class="col-sm-1"><label class="control-label">Stock</label></div>
                                <div class="col-sm-1"><label class="control-label">Reserve</label></div>
                                <div class="col-sm-1"><label class="control-label">Qty</label></div>
                                <div class="col-sm-1"><label class="control-label">Price</label></div>
                                <div class="col-sm-1"><label class="control-label">Dis Price</label></div>
                                <div class="col-sm-2"><label class="control-label">Sub-Total</label></div>
                        </div>

            <?php foreach ($salesitem as $i => $item): ?>
                <div class="item panel panel-default"><!-- widgetBody -->
                        <?php
                            // necessary for update action.
                            if (! $item->isNewRecord) {
                                echo Html::activeHiddenInput($item, "[{$i}]id");
                            }
                        ?>
                        <div class="row">
                            <div class="col-sm-2">
                                <?= $form->field($item, "[{$i}]item_id")->dropDownList(
                                        ArrayHelper::map(Item::find()->where(['item_active_status' => 'y'])->all(),'id','item_code'),
                                        [
                                            'prompt'=>'Select Item',
                                            'onchange'=>'
                                            var branch_id = $("#salesorder-branch_id").val();
                                            if(branch_id==""){
                                                 branch_id = $("#salesorder-branch_id").select2("val");
                                            }
                                            if(branch_id=="")
                                            alert("Select Branch");

                                             var j=id.split("-");
                                             var c=j[1];
                                             flag = 1;

                                             for(count = 0; count < c ; count++)
                                             {
                                                if($(this).val() == $("#salesitem-"+count+"-item_id").val())
                                                {
                                                                flag = 0;
                                                                alert("item is already perasent. Select the new one")
                                                                $("#salesitem-"+c+"-item_id").val("select new one");
                                                }
                                             }//to avoid repetation

                                        if(flag == 1)
                                            {
                                                $.post("index.php?r=sales/salesorder/getitemdetail&item_id="+$(this).val()+"&uom_id=0&branch_id="+branch_id, function(data) {
                                                    var j=id.split("-");
                                                    var c=j[1];

                                                    var data = $.parseJSON(data);
                                                    var sales_price=parseFloat(data[0]);
                                                    //total_tax = parseFloat((data[0]*data[1])/100);
                                                    //var sales_price_with_tax = sales_price + total_tax;
                                                    $("#salesitem-"+c+"-stock").attr("placeholder",data[2]);
                                                    $("#salesitem-"+c+"-reserve").attr("placeholder",data[3]);
                                                    $("#salesitem-"+c+"-sales_item_price_with_tax").attr("placeholder",sales_price);
                                                    //$("#salesitem-"+c+"-sales_item_price_with_tax").attr("placeholder",sales_price);

                                                    $("#salesitem-"+c+"-sales_item_discount_price_with_tax").attr("placeholder",sales_price);
                                                    var discount_price=$("#salesitem-"+c+"-sales_item_discount_price_with_tax").val();
                                                    if(discount_price=="" || discount_price==NULL)
                                                        discount_price=sales_price;

                                                    var quantity=$("#salesitem-"+c+"-sales_item_qty").val();
                                                    if(isNaN(quantity))
                                                        quantity=0;
                                                    if(quantity=="" || quantity==null)
                                                        quantity=0;

                                                    var sub_total=discount_price*quantity;
                                                    $("#salesitem-"+c+"-sub_total").attr("placeholder",sub_total);
                                                    calculate_total();
                                                 });
                                                $.post("index.php?r=sales/salesorder/uomlist&id="+$(this).val(), function(data) {
                                                    var j=id.split("-");
                                                    var c=j[1];
                                                    $("select#salesitem-"+c+"-sales_item_uom").html(data);
                                                 });


                                                function calculate_total()
                                                {
                                                    var i=0;
                                                    var f=0;
                                                    var total=0;
                                                    var temp=0;
                                                    while(f==0)
                                                        {
                                                        if(temp= $("#salesitem-"+i+"-sub_total").attr("placeholder"))
                                                            {
                                                            if(isNaN(temp))
                                                                temp=0;
                                                            total = parseInt(total)+parseInt(temp);
                                                            i=i+1;
                                                            }
                                                        else
                                                            {
                                                            f=1;
                                                            }
                                                        }

                                                    transport = $("#salesorder-sales_order_transport_charge").val();
                                                    if(transport=="")
                                                        transport=0;
                                                    discount = $("#salesorder-sales_order_discount_amt").val();
                                                    if(discount=="")
                                                        discount=0;
                                                    total = parseInt(transport)+total;
                                                    total = total - parseInt(discount);
                                                    $("#salesorder-sales_order_net_total").attr("value",total);
                                                    payment_amount = $("#salespayment-sales_payment_amt").val();
                                                    if(payment_amount=="")
                                                        payment_amount=0;
                                                    net_balance = total-parseInt(payment_amount);

                                                    if(paid=$("#salesorder-total_paid").val())
                                                    {
                                                        net_balance=net_balance-paid;
                                                    }
                                                    if(net_balance==0)
                                                    {
                                                        $("#salesorder-sales_order_due").attr("value",0);
                                                        $("#salesorder-sales_order_advance").attr("value",0);
                                                    }
                                                    else if(net_balance>0)
                                                      {
                                                        $("#salesorder-sales_order_due").attr("value",net_balance);
                                                        $("#salesorder-sales_order_advance").attr("value",0);
                                                      }
                                                    else
                                                     {
                                                        $("#salesorder-sales_order_due").attr("value",0);
                                                        $("#salesorder-sales_order_advance").attr("value",net_balance*(-1));
                                                      }
                                                    if(net_balance<0)
                                                        net_balance=0;
                                                    $("#salesorder-sales_order_net_balance").attr("value",net_balance);
                                                }
                                            }
                                                '
                                        ])->label(false);
                            ?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($item, "[{$i}]sales_item_uom")->dropDownList(
                                        ArrayHelper::map(Itemuom::findAll(['item_id'=>$item->item_id]),'uom_id','uom.uom_code'),
                                        [
                                            'title'=>'salesitem-0-item_id',
                                            'placeholder'=>'Select Uom',
                                            'onchange'=>'
                                                var j=id.split("-");
                                                var c=j[1];
                                                var itemid=$("#salesitem-"+c+"-item_id").val();
                                                $.post("index.php?r=sales/salesorder/getitemdetail&item_id="+itemid+"&uom_id="+$(this).val(), function(data) {
                                                    var j=id.split("-");
                                                    var c=j[1];
                                                    var itemid=$("#salesitem-"+c+"-item_id").val();
                                                    var data = $.parseJSON(data);
                                                    var idvalue=parseInt($("#"+id).val());
                                                    var datavalue=parseInt(data.item_def_uom);

                                                    var sales_price=parseFloat(data[0]);

                                                    $("#salesitem-"+c+"-stock").attr("placeholder",data[2]);
                                                    $("#salesitem-"+c+"-reserve").attr("placeholder",data[3]);
                                                    $("#salesitem-"+c+"-sales_item_price_with_tax").attr("placeholder",sales_price);
                                                    $("#salesitem-"+c+"-sales_item_discount_price_with_tax").attr("placeholder",sales_price);

                                                    var discount_price=$("#salesitem-"+c+"-sales_item_discount_price_with_tax").val();
                                                    if(discount_price=="" || discount_price==NULL)
                                                        discount_price=sales_price;

                                                    var quantity=$("#salesitem-"+c+"-sales_item_qty").val();
                                                    if(isNaN(quantity))
                                                        quantity=0;
                                                    if(quantity=="" || quantity==null)
                                                        quantity=0;

                                                    var sub_total=discount_price*quantity;
                                                        $("#salesitem-"+c+"-sub_total").attr("placeholder",sub_total);
                                                        calculate_total();
                                                     });
                                                    function calculate_total(){
                                                        var i=0;
                                                        var f=0;
                                                        var total=0;
                                                        var temp=0;
                                                        while(f==0)
                                                            {
                                                            if(temp= $("#salesitem-"+i+"-sub_total").attr("placeholder"))
                                                                {
                                                                if(isNaN(temp))
                                                                    temp=0;
                                                                total = parseInt(total)+parseInt(temp);
                                                                i=i+1;
                                                                }
                                                            else
                                                                {
                                                                f=1;
                                                                }
                                                            }
                                                        transport = $("#salesorder-sales_order_transport_charge").val();
                                                        if(transport=="")
                                                            transport=0;
                                                        discount = $("#salesorder-sales_order_discount_amt").val();
                                                        if(discount=="")
                                                            discount=0;
                                                        total = parseInt(transport)+total;
                                                        total = total - parseInt(discount);
                                                        $("#salesorder-sales_order_net_total").attr("value",total);
                                                        payment_amount = $("#salespayment-sales_payment_amt").val();
                                                        if(payment_amount=="")
                                                            payment_amount=0;
                                                        net_balance = total-parseInt(payment_amount);

                                                        if(net_balance==0)
                                                            {
                                                            $("#salesorder-sales_order_due").attr("value",0);
                                                            $("#salesorder-sales_order_advance").attr("value",0);
                                                            }
                                                        else if(net_balance>0)
                                                            {
                                                            $("#salesorder-sales_order_due").attr("value",net_balance);
                                                            $("#salesorder-sales_order_advance").attr("value",0);
                                                            }
                                                        else {
                                                            $("#salesorder-sales_order_due").attr("value",0);
                                                            $("#salesorder-sales_order_advance").attr("value",net_balance*(-1));
                                                            }
                                                        if(net_balance<0)
                                                            net_balance=0;
                                                        $("#salesorder-sales_order_net_balance").attr("value",net_balance);
                                                    }
                                                    '
                                        ])->label(false);

                                 ?>
                            </div>
                            <div class="col-sm-1">
                                <?= $form->field($item, "[{$i}]stock")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Stock','readonly'=>true])->label(false) ?>
                            </div>
                            <div class="col-sm-1">
                                <?= $form->field($item, "[{$i}]reserve")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Reserve','readonly'=>true])->label(false) ?>
                            </div>
                            <div class="col-sm-1">
                                <?= $form->field($item, "[{$i}]sales_item_qty")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Qty', 'oninput' => '
                                                                var j=id.split("-");
                                                                var c=j[1];
																var stocknow = parseFloat($("#salesitem-"+c+"-stock").attr("placeholder"));
                                                                if(($("#salesitem-"+c+"-stock").attr("placeholder") == "") || ($("#salesitem-"+c+"-stock").attr("placeholder") == null) || ($("#salesitem-"+c+"-stock").attr("placeholder") < 1))
                                                                {
                                                                    alert("there is no stock for this item");
                                                                    $("#salesitem-"+c+"-sales_item_qty").val("");
                                                                }else if(stocknow < $(this).val()){
																	alert("you have enter more stock then the existing.");
                                                                    $("#salesitem-"+c+"-sales_item_qty").val("");
																}
                                                           '
                                    ])->label(false) ?>
                            </div>
                            <div class="col-sm-1">
                                <?= $form->field($item, "[{$i}]sales_item_price_with_tax")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Unit Price','readonly'=>true])->label(false) ?>
                                <!--
                                <?= $form->field($item, "[{$i}]sales_item_price_with_tax")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Real Sales Price','readonly'=>true])->label(false) ?>
                                -->
                            </div>


                            <div class="col-sm-1">
                                <?= $form->field($item, "[{$i}]sales_item_discount_price_with_tax")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Discount Price',])->label(false) ?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($item, "[{$i}]sub_total")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Sub-Total','readonly'=>true])->label(false) ?>
                            </div>
                            <div class="col-1" style="margin-top:5px">
                                <button type="button" class="add-item btn btn-success btn-xs"><i class="glyphicon glyphicon-plus"></i></button>
                                <button type="button" class="remove-item btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
                            </div>
                        </div><!-- .row -->
                    <!--
                    </div>
                    -->
                </div>
            <?php endforeach; ?>
            </div>
            <?php DynamicFormWidget::end(); ?>
        </div>
    </div>














<!--
    <?= $form->field($salesorder, 'sales_order_transport_charge')->textInput(['maxlength' => true]) ?>

    <?= $form->field($salesorder, 'sales_order_discount_amt')->textInput(['maxlength' => true]) ?>

    <?= $form->field($salesorder, 'sales_order_net_total')->textInput(['maxlength' => true]) ?>

    <?= $form->field($salesorder, 'sales_order_net_balance')->textInput(['maxlength' => true]) ?>
    <?= $form->field($salesorder, 'sales_order_updated_by')->textInput(['maxlength' => true]) ?>

    <?= $form->field($salesorder, 'sales_order_updated_on')->textInput() ?>

    <?= $form->field($salesorder, 'sales_order_update_ops')->textInput(['maxlength' => true]) ?>
-->
    <div class="row col-sm-5" style="float:left">
        <?= $form->field($salesorder, 'sales_order_remarks')->textArea(['rows' => '6','maxlength' => true]) ?>
    </div>

    <div class="row col-sm-7" style="float:right">
        <div class="col-sm-3" style="float:right">
            <?= $form->field($salesorder, 'sales_order_transport_charge')->textInput(['maxlength' => true])->label(false) ?>
        </div>
        <div class="col-sm-3" style="float:right">
            <label class="control-label">Transport Charge</label>
        </div>
    </div>

    <div class="row col-sm-7" style="float:right">
        <div class="col-sm-3" style="float:right">
            <?= $form->field($salesorder, 'sales_order_discount_amt')->textInput(['maxlength' => true])->label(false) ?>
        </div>
        <div class="col-sm-3" style="float:right">
            <label class="control-label">Discount Amount</label>
        </div>
    </div>

    <div class="row col-sm-7" style="float:right">
        <div class="col-sm-3" style="float:right">
            <?= $form->field($salesorder, 'sales_order_net_total')->textInput(['maxlength' => true, 'readonly'=>true,])->label(false) ?>
        </div>
        <div class="col-sm-3" style="float:right">
            <label class="control-label">Net-Total</label>
        </div>
    </div>



<!--
<?php
if(isset($salesorder->id))
{
?>
    <div class="row col-sm-7" style="float:right">
        <div class="col-sm-3" style="float:right">
            <?php
                $paid=Salespayment::find()->where(['sales_order_invoice_id'=>$salesorder->id])->sum('sales_payment_amt');
                echo $form->field($salesorder, 'total_paid')->textInput(['readonly'=>true,'value'=>$paid])->label(false) ?>
        </div>
        <div class="col-sm-3" style="float:right">
            <label class="control-label">Total Paid</label>
        </div>
    </div>
<?php
}
?>
-->
    <div class="row col-sm-7" style="float:right">
        <div class="col-sm-3" style="float:right">
            <?=
             $form->field($salespayment, 'sales_payment_mode')->label(false)->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Paymentoption::find()->all(),'id','payment_option'),
                'language' => 'en',
                'options' => ['placeholder' => 'Payment Mode', 'id' => 'payment_mode'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]);
            ?>
        </div>
        <div class="col-sm-3" style="float:right">
            <label class="control-label">Payment Mode</label>
        </div>
    </div>

    <div class="row col-sm-7" style="float:right">
        <div class="col-sm-3" style="float:right">
            <?= $form->field($salespayment, 'sales_payment_amt')->textInput(['maxlength' => true,'oninput' => 'if(($("#payment_mode").select2("val") == "")){
                alert("slect the payment mode")}'])->label(false) ?>
        </div>
        <div class="col-sm-3" style="float:right">
            <label class="control-label">Payment Amount</label>
        </div>
    </div>
<!--
    <div class="row col-sm-0" style="float:right">
        <div class="col-sm-0" style="float:right">
            <?= $form->field($salesorder, 'sales_order_net_balance')->textInput(['maxlength' => true,'readonly'=>true])->label(false) ?>
        </div>
        <div class="col-sm-3" style="float:right">
            <label class="control-label">Net Balance</label>
        </div>
    </div>
-->

    <div class="row col-sm-7" style="float:right">
        <div class="col-sm-3" style="float:right">
            <?= $form->field($salesorder, 'sales_order_due')->textInput(['maxlength' => true, 'readonly'=>true,])->label(false) ?>
        </div>
        <div class="col-sm-3" style="float:right">
            <label class="control-label">Due</label>
        </div>
    </div>

    <div class="row col-sm-7" style="float:right">
        <div class="col-sm-3" style="float:right">
            <?= $form->field($salesorder, 'sales_order_advance')->textInput(['maxlength' => true, 'readonly'=>true,])->label(false) ?>
        </div>
        <div class="col-sm-3" style="float:right">
            <label class="control-label">Advance</label>
        </div>
    </div>
    <div class="row col-sm-12">
        <div class="form-group">
            <?php

            $content = "<p><table>
                          <tr> <td>DUE : </td> <td><input type='text' id='due' readonly></td></tr>
                          <tr> <td>Advance :</td><td> <input type='text' id='advance' readonly></td></tr>
                          </table>
                         <h3><font color='red'> <p id = 'message'></p></font></h2>
                        </p>";
            echo PopoverX::widget([
    'header' => 'Message',
    'type' => PopoverX::TYPE_INFO,
    'size' => PopoverX::SIZE_LARGE,
    'placement' => PopoverX::ALIGN_RIGHT_BOTTOM,
    'content' => $content,
    'footer' => Html::submitButton($salesorder->isNewRecord ? 'Create' : 'Submit', ['class' => $salesorder->isNewRecord ? 'btn btn-success' : 'btn btn-primary']),
    'toggleButton' => ['label'=>'  Save  ', 'class'=>'btn btn-info'],
    ]);
    ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>


<?php
$script = <<< JS
//below is the fuction
$(document).on('input', 'input:text', function() {calculate_sub_total(); calculate_total();});


$('#CusName').change(function(){
    var id = $(this).val();

    $.get("index.php?r=sales/salesorder/customer",{ id : id}, function(data){
            var data = $.parseJSON(data);
            $('#salesorder-customeraddress').val(data.customer_address);
    });

});

function defaulvalue()
{
    var i=0;
    var f=0;
    while(f==0)
        {
        if(itemvalue=$('#salesitem-'+i+'-item_id').val())
            {
            price=$('#salesitem-'+i+'-sales_item_price_with_tax').val();
            if(price!=="" || price!==null)
                {
                $('#salesitem-'+i+'-sales_item_price_with_tax').attr("placeholder",price);
                }
            dis_price=$('#salesitem-'+i+'-sales_item_discount_price_with_tax').val();
            if(dis_price!=="" || dis_price!==null)
                {
                $('#salesitem-'+i+'-sales_item_discount_price_with_tax').attr("placeholder",dis_price);
                }

            $('#salesitem-'+i+'-sales_item_price_with_tax').attr("value","");
            //$('#salesitem-'+i+'-sales_item_discount_price_with_tax').attr("value","");
            $('#salesitem-'+i+'-sub_total').attr("value","");

            i=i+1;
            }
        else
            {
            f=1;
            }
        }
}

function calculate_total(){
    var i=0;
    var f=0;
    var total=0;
    var temp=0;
    var net=0;
    while(f==0)
        {
        if(temp= $('#salesitem-'+i+'-sub_total').attr("placeholder"))
            {
            if(isNaN(temp))
                temp=0;

            if(temp=="" || temp==null)
                temp=0;
            total = parseInt(total)+parseInt(temp);
            i=i+1;
            }
        else
            {
            f=1;
            }
        }
    transport = $('#salesorder-sales_order_transport_charge').val();
    if(transport=="")
        transport=0;
    discount = $('#salesorder-sales_order_discount_amt').val();
    if(discount=="")
        discount=0;
    total = parseInt(transport)+total;
    total = total - parseInt(discount);
    $('#salesorder-sales_order_net_total').attr('value',total);


    payment_amount = $('#salespayment-sales_payment_amt').val();
    if(payment_amount=="")
        payment_amount=0;
    net_balance = total-parseInt(payment_amount);

    if(paid=$('#salesorder-total_paid').val())
        {
        net_balance=net_balance-paid;
        }
    if(net_balance==0)
        {
        $('#salesorder-sales_order_due').attr('value',0);
        $('#salesorder-sales_order_advance').attr('value',0);
        }
    else if(net_balance>0)
        {
        $('#salesorder-sales_order_due').attr('value',net_balance);
        $('#salesorder-sales_order_advance').attr('value',0);
        }
    else {
        $('#salesorder-sales_order_due').attr('value',0);
        $('#salesorder-sales_order_advance').attr('value',net_balance*(-1));
        }
    if(net_balance<0)
        net_balance=0;
    $("#salesorder-sales_order_net_balance").attr("value",net_balance);

      // for showing purpose in subbmiting
    $('#due').val($('#salesorder-sales_order_due').val());
    $('#advance').val($('#salesorder-sales_order_advance').val());
    $('#message').val("king kong");
    if(($("#payment_mode").select2("val") == "") && ($('#salespayment-sales_payment_amt').val() == "")){
            document.getElementById("message").innerHTML = "enter the payment mode and amount!";
            $('#advance').hide();
            $('#due').hide();
    }else if(($('#salespayment-sales_payment_amt').val() == "")){
            document.getElementById("message").innerHTML = "enter the payment amount!";
            $('#advance').hide();
            $('#due').hide();
    }else if($('#salesorder-sales_order_due').val() > 0){
        document.getElementById("message").innerHTML = "Are you sure you want to credit the customer !";
         $('#advance').hide();
         $('#due').show();
    }else if(parseInt($('#salesorder-sales_order_advance').val()) > 0){
        $('#due').hide();
        $('#advance').show();
        document.getElementById("message").innerHTML = "Are you sure? if you are going to return it please enter the exact amount. else it will be taken as advance";
    }else{
         $('#advance').show();
        $('#due').show();
        document.getElementById("message").innerHTML = "Good to GO!";
    }
}

function show_stock(i,itemid,uomid)
    {
    $.get('index.php?r=sales/salesorder/getitemdetail',{ item_id : itemid, uom_id : uomid }, function(data){
        var data = $.parseJSON(data);
        $('#salesitem-'+i+'-stock').attr('value',data[2]);
        });
    }


function calculate_sub_total()
{
    var i=0;
    var f=0;
    while(f==0)
        {
        if($('#salesitem-'+i+'-item_id').val())
            {
            //calculating current stock
            itemid = $('#salesitem-'+i+'-item_id').val();
            uomid = $('#salesitem-'+i+'-sales_item_uom').val();

            //alert("Before :"+i);
            show_stock(i,itemid,uomid);
            //alert("After :"+i);
            //calculating sub total
            if($('#salesitem-'+i+'-sales_item_qty').val()=="" || $('#salesitem-'+i+'-sales_item_qty').val()==null)
                var quantity = $('#salesitem-'+i+'-sales_item_qty').attr("placeholder");
            else
                {
                var quantity = $('#salesitem-'+i+'-sales_item_qty').val();
                }
            if(isNaN(quantity))
                quantity=0;
            if($('#salesitem-'+i+'-sales_item_discount_price_with_tax').val()=="" && $('#salesitem-'+i+'-sales_item_discount_price_with_tax').val()==null)
                var price = $('#salesitem-'+i+'-sales_item_price_with_tax').attr("placeholder");
            else if($('#salesitem-'+i+'-sales_item_discount_price_with_tax').val())
                var price = $('#salesitem-'+i+'-sales_item_discount_price_with_tax').val();
            else
                var price = $('#salesitem-'+i+'-sales_item_discount_price_with_tax').attr("placeholder");


            if(isNaN(price))
                price=0;
            var sub_total = parseFloat(price)*parseFloat(quantity);
            //$('#salesitem-'+i+'-sub_total').attr("value",sub_total);
            $('#salesitem-'+i+'-sub_total').attr("placeholder",sub_total);

            // discount price placeholder value changes to default price value
            var dis_price = $('#salesitem-'+i+'-sales_item_price_with_tax').attr("placeholder");
            if(dis_price!=="")
                $('#salesitem-'+i+'-sales_item_discount_price_with_tax').attr("placeholder",dis_price);
            //else
                //$('#salesitem-'+i+'-sales_item_discount_price_with_tax').attr("placeholder",dis_price);
            i=i+1;
            }
        else
            {
            f=1;
            }
        }
}

function item_detail(c)
{
    //var id=this.id;
    //alert(id);
    //var j=id.split("-");
    //var c=j[1];
    alert(c);
    var itemid='#salesitem-'+c+'-item_id';
    var showprice='#salesitem-'+c+'-sales_item_price_with_tax';
    //var item_value = $(itemid).val();
    var item_value = this.value;
    if(item_value=="")
        {
        $(showprice).attr('value',0);
        exit();
        }
    //alert(showprice);
    $.get('index.php?r=sales/salesorder/get-item-detail',{ item_id : item_value }, function(data){
        var data = $.parseJSON(data);
        //alert(data.item_def_show_price);
        $(showprice).attr('value',data.item_def_show_price);
        });
calculate_total();
}
window.onload=calculate_sub_total();
window.onload=defaulvalue();
window.onload=calculate_total();

JS;
$this->registerJs($script);
?>

