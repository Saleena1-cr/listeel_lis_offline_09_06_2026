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
use app\models\User;

$canEditDiscount = Yii::$app->user->can('Can Edit Discount');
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
            <?php if (Yii::$app->user->can('admin')) {
             echo $form->field($salesorder, 'branch_id')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Branch::find()->all(),'id','branch_name'),
                'language' => 'en',
                'options' => ['placeholder' => 'Branch'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
                ]);
            } else {
                $branch = Branch::findOne(['id' => Yii::$app->user->identity->branchs]);
                  echo $form->field($branch,'branch_name')->textInput(['readonly'=>true]);
                  $salesorder->branch_id = $branch->id;
                  echo $form->field($salesorder, 'branch_id')->hiddenInput()->label(false);
            }
            ?>
        </div>

        <div class="col-sm-2">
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
            <?= Html::hiddenInput('client_type', '', ['id' => 'client_type']) ?>
        </div>
        <div class="col-sm-3">
            <?= $form->field($salesorder, 'customeraddress')->textInput(['maxlength' => true, 'readonly'=>true]) ?>
        </div>
        <!--
        <div class="col-sm-1">
            <?= $form->field($salesorder, 'sales_order_status')->textInput(['maxlength' => true]) ?>
        </div>
        -->
		<?php $salesorder->sales_order_show_tax = 'Y' ?>
        <div class="col-sm-1">
            <?= $form->field($salesorder, 'sales_order_show_tax')->dropDownList(['N' => 'No', 'Y' => 'Yes',]) ?>
        </div>
		
		<div class="col-sm-2">
            <?=
            $form->field($salesorder, 'refer_by')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(User::find()->all(),'username','username'),
                'language' => 'en',
                'options' => ['placeholder' => 'Reffer by'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]);
            ?>
        </div>
    </div>
	
	<!-- Updated Sushil start -->
    <?php $update = $salesorder->isNewRecord ? 0 : 1 ?>
    <!-- Updated Sushil stop -->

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
                    'quantity_discount',
                    'sales_item_discount_price',
                    'sub_total',
                ],
            ]); ?>

            <div class="container-items"><!-- widgetContainer -->
                <div class="row">
                    <div class="col-sm-2"><label>Item Name</label></div>
                    <div class="col-sm-2"><label>Uom</label></div>
                    <div class="col-sm-1"><label>Stock</label></div>
                    <div class="col-sm-1"><label>Reserve</label></div>
                    <?php if($update) { ?>
                        <div class="col-sm-1"><label>Order Qty</label></div>
                    <?php } ?>
                    <div class="col-sm-1"><label>Qty</label></div>
                    <div class="col-sm-1"><label>Price</label></div>
                    <div class="col-sm-1"><label>Dis Price</label></div>
                    <div class="col-sm-1 quantity-discount-column" style="display:none;"><label>Qty Disc.</label></div>
                    <div class="col-sm-1"><label>Sub Total</label></div>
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
											alert("item is already present. Select the new one")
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

										$("#save-btn").prop("disabled", true);
										$("#save-btn").text("Loading...");
										$.post("index.php?r=sales/salesorder/uomlist&id="+$(this).val(), function(data) {
											var j=id.split("-");
											var c=j[1];
											$("select#salesitem-"+c+"-sales_item_uom").html(data);
											$("#save-btn").prop("disabled", false);
											$("#save-btn").text("Save");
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
											reward_point_discount = $("#salesorder-reward_point_discount").val();
										    if(reward_point_discount=="")
										        reward_point_discount=0;
											total = parseInt(transport)+total;
											total = total - parseInt(discount) - parseInt(reward_point_discount);
											// rounding off at 10s place
										    var remainder = total % 10;
										    total = total - remainder;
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
						<div class="col-sm-1">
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
													var reward_point_discount = $("#salesorder-reward_point_discount").val();
												    if(reward_point_discount=="")
												        reward_point_discount=0;
												    total = total - parseInt(reward_point_discount);
													// rounding off at 10s place
												    var remainder = total % 10;
												    total = total - remainder;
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
						<!-- Updated Sushil start -->
						<?php if($update) { ?>
						<div class="col-sm-1">
							<?= $form->field($item, "[{$i}]sales_item_qty_requested")->textInput(['readonly'=>true, 'class'=>'form-control orderqty'])->label(false) ?>
						</div>
						<?php } ?>
						<!-- Updated Sushil stop -->
						<div class="col-sm-1">
							<?= $form->field($item, "[{$i}]sales_item_qty")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Qty', 'oninput' => '
								var j=id.split("-");
								var c=j[1];
								var stocknow = parseFloat($("#salesitem-"+c+"-stock").attr("placeholder"));
								if(($("#salesitem-"+c+"-stock").attr("placeholder") == "") || ($("#salesitem-"+c+"-stock").attr("placeholder") == null) || ($("#salesitem-"+c+"-stock").attr("placeholder") < 1))
								{
									alert("there is no stock for this item");
									$("#salesitem-"+c+"-sales_item_qty").val("");
								} else if(stocknow < $(this).val()){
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
							<?= $form->field($item, "[{$i}]sales_item_discount_price_with_tax")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Discount Price', 'readonly'=>($canEditDiscount?false:true)])->label(false) ?>
						</div>
                        <div class="col-sm-1 quantity-discount-column" style="display:none;">
                            <?= $form->field($item, "[{$i}]quantity_discount")->textInput([
                                'maxlength' => true,
                                'class' => 'form-control',
                                'placeholder' => 'Qty Discount',
                                'readonly' => true,
                                'value' => isset($item->quantity_discount) ? $item->quantity_discount : 0,
                            ])->label(false) ?>
                        </div>
						<div class="col-sm-1">
                            <?= $form->field($item, "[{$i}]sub_total")->textInput([
                                'maxlength' => true,
                                'class' => 'form-control',
                                'placeholder' => 'Sub-Total',
                                'readonly' => true
                            ])->label(false) ?>
                        </div>

                        <div class="col-sm-1 item-button-box">
                            <button type="button" class="add-item btn btn-success btn-xs">
                                <i class="glyphicon glyphicon-plus"></i>
                            </button>
                            <button type="button" class="remove-item btn btn-danger btn-xs">
                                <i class="glyphicon glyphicon-minus"></i>
                            </button>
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
        	<?= $form->field($salesorder, 'sales_order_discount_amt')->textInput(['maxlength' => true, 'readonly'=>($canEditDiscount?false:true)])->label(false) ?>
        </div>
        <div class="col-sm-3" style="float:right">
            <label class="control-label">Discount Amount</label>
        </div>
    </div>

    <div class="row col-sm-7" style="float:right">
        <div class="col-sm-3" style="float:right">
        	<?= $form->field($salesorder, 'reward_point_discount')->textInput(['readonly'=>($canEditDiscount?false:true)])->label(false) ?>
        </div>
        <div class="col-sm-3" style="float:right">
            <label class="control-label">Reward Point Discount</label>
        </div>
    </div>
    <div id="dealer_discount_box" style="display:none;">

        <div class="row col-sm-7" style="float:right">
            <div class="col-sm-3" style="float:right">
                <?= $form->field($salesorder, 'total_quantity_discount')->textInput([
                    'readonly' => true,
                    'value' => $salesorder->total_quantity_discount ? $salesorder->total_quantity_discount : 0,
                    'id' => 'total_quantity_discount'
                ])->label(false) ?>
            </div>
            <div class="col-sm-3" style="float:right">
                <label class="control-label">Total Quantity Discount</label>
            </div>
        </div>

        <div class="row col-sm-7" style="float:right">
            <div class="col-sm-3" style="float:right">
                <?= $form->field($salesorder, 'cash_discount')->textInput([
                    'readonly' => true,
                    'value' => $salesorder->cash_discount ? $salesorder->cash_discount : 0,
                    'id' => 'cash_discount'
                ])->label(false) ?>
            </div>
            <div class="col-sm-3" style="float:right">
                <label class="control-label">Cash Discount</label>
            </div>
        </div>

        <div class="row col-sm-7" style="float:right">
            <div class="col-sm-3" style="float:right">
                <?= $form->field($salesorder, 'cash_back_discount')->textInput([
                    'readonly' => true,
                    'value' => $salesorder->cash_back_discount ? $salesorder->cash_back_discount : 0,
                    'id' => 'cash_back_discount'
                ])->label(false) ?>
            </div>
            <div class="col-sm-3" style="float:right">
                <label class="control-label">Cash Back Discount</label>
            </div>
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
			'toggleButton' => ['label'=>'  Save  ', 'class'=>'btn btn-info', 'id'=>'save-btn'],
    ]);
    ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>

<style type="text/css">
	.orderqty {
		cursor: pointer;
	}

    .container-items .row {
        display: flex;
        align-items: flex-start;
        flex-wrap: nowrap;
    }

    .container-items .form-control {
        padding: 4px 6px;
        font-size: 12px;
    }

    .container-items label {
        font-size: 12px;
    }

    .item-button-box {
        padding-top: 2px;
        white-space: nowrap;
    }

    .item-button-box .btn {
        margin-right: 3px;
    }
</style>

<?php
$script = <<< JS

$(document).on('input', 'input:text', function() {
    calculate_sub_total();
    calculate_total();
});

$('#CusName').change(function(){
    loadCustomerDiscountBox(true);
});

function loadCustomerDiscountBox(resetDiscount)
{
    var id = $('#CusName').val();

    if (!id) {
        $('#dealer_discount_box').hide();
        return;
    }

    $.get("index.php?r=sales/salesorder/customer", { id : id }, function(data){

        var data = $.parseJSON(data);

        $('#salesorder-customeraddress').val(data.customer_address);
        $('#client_type').val(data.client_type);

        if (data.client_type == 'Dealer' || data.client_type == 'Sub Dealer') {
            $('#dealer_discount_box').show();
            $('.quantity-discount-column').show();
        } else {
            $('#dealer_discount_box').hide();
            $('.quantity-discount-column').hide();

            if (resetDiscount) {
                $('#total_quantity_discount').val(0);
                $('#cash_discount').val(0);
                $('#cash_back_discount').val(0);
                $('.quantity-discount-column input').val(0);
            }
        }

        calculate_sub_total();
        calculate_total();
    });
}

function getNumber(value)
{
    value = parseFloat(value);

    if (isNaN(value)) {
        return 0;
    }

    return value;
}

function defaulvalue()
{
    var i = 0;
    var f = 0;

    while (f == 0) {

        if ($('#salesitem-' + i + '-item_id').val()) {

            var price = $('#salesitem-' + i + '-sales_item_price_with_tax').val();

            if (price !== "" && price !== null) {
                $('#salesitem-' + i + '-sales_item_price_with_tax').attr("placeholder", price);
            }

            var dis_price = $('#salesitem-' + i + '-sales_item_discount_price_with_tax').val();

            if (dis_price !== "" && dis_price !== null) {
                $('#salesitem-' + i + '-sales_item_discount_price_with_tax').attr("placeholder", dis_price);
            }

            $('#salesitem-' + i + '-sales_item_price_with_tax').val("");
            $('#salesitem-' + i + '-sub_total').val("");

            i++;
        } else {
            f = 1;
        }
    }
}

function calculate_total()
{
    var i = 0;
    var f = 0;
    var total = 0;

    while (f == 0) {

        var temp = $('#salesitem-' + i + '-sub_total').attr("placeholder");

        if (temp !== undefined && temp !== null) {
            total += getNumber(temp);
            i++;
        } else {
            f = 1;
        }
    }

    var transport = getNumber($('#salesorder-sales_order_transport_charge').val());
    var discount = getNumber($('#salesorder-sales_order_discount_amt').val());
    var reward_point_discount = getNumber($('#salesorder-reward_point_discount').val());

    var total_quantity_discount = getNumber($('#total_quantity_discount').val());
    var cash_discount = getNumber($('#cash_discount').val());
    var cash_back_discount = getNumber($('#cash_back_discount').val());

    total = total + transport;

    total = total
        - discount
        - reward_point_discount
        - total_quantity_discount
        - cash_discount
        - cash_back_discount;

    if (total < 0) {
        total = 0;
    }

    var remainder = total % 10;
    total = total - remainder;

    $('#salesorder-sales_order_net_total').val(total);

    var payment_amount = getNumber($('#salespayment-sales_payment_amt').val());
    var net_balance = total - payment_amount;

    var paid = getNumber($('#salesorder-total_paid').val());

    if (paid > 0) {
        net_balance = net_balance - paid;
    }

    if (net_balance == 0) {
        $('#salesorder-sales_order_due').val(0);
        $('#salesorder-sales_order_advance').val(0);
    } else if (net_balance > 0) {
        $('#salesorder-sales_order_due').val(net_balance);
        $('#salesorder-sales_order_advance').val(0);
    } else {
        $('#salesorder-sales_order_due').val(0);
        $('#salesorder-sales_order_advance').val(net_balance * -1);
    }

    if (net_balance < 0) {
        net_balance = 0;
    }

    $('#salesorder-sales_order_net_balance').val(net_balance);

    $('#due').val($('#salesorder-sales_order_due').val());
    $('#advance').val($('#salesorder-sales_order_advance').val());

    if (($("#payment_mode").select2("val") == "") && ($('#salespayment-sales_payment_amt').val() == "")) {
        document.getElementById("message").innerHTML = "Enter the payment mode and amount!";
        $('#advance').hide();
        $('#due').hide();
    } else if ($('#salespayment-sales_payment_amt').val() == "") {
        document.getElementById("message").innerHTML = "Enter the payment amount!";
        $('#advance').hide();
        $('#due').hide();
    } else if (getNumber($('#salesorder-sales_order_due').val()) > 0) {
        document.getElementById("message").innerHTML = "Are you sure you want to credit the customer?";
        $('#advance').hide();
        $('#due').show();
    } else if (getNumber($('#salesorder-sales_order_advance').val()) > 0) {
        $('#due').hide();
        $('#advance').show();
        document.getElementById("message").innerHTML = "Are you sure? If you are going to return it, please enter the exact amount. Else it will be taken as advance.";
    } else {
        $('#advance').show();
        $('#due').show();
        document.getElementById("message").innerHTML = "Good to GO!";
    }
}

function show_stock(i, itemid, uomid)
{
    var branch_id = $('#salesorder-branch_id').val();

    $.get('index.php?r=sales/salesorder/getitemdetail', {
        item_id: itemid,
        uom_id: uomid,
        branch_id: branch_id
    }, function(data) {
        var data = $.parseJSON(data);
        $('#salesitem-' + i + '-stock').val(data[2]);
    });
}

function calculate_sub_total()
{
    var i = 0;
    var f = 0;

    while (f == 0) {

        if ($('#salesitem-' + i + '-item_id').val()) {

            var itemid = $('#salesitem-' + i + '-item_id').val();
            var uomid = $('#salesitem-' + i + '-sales_item_uom').val();

            show_stock(i, itemid, uomid);

            var quantity = $('#salesitem-' + i + '-sales_item_qty').val();

            if (quantity == "" || quantity == null) {
                quantity = $('#salesitem-' + i + '-sales_item_qty').attr("placeholder");
            }

            quantity = getNumber(quantity);

            var price = $('#salesitem-' + i + '-sales_item_discount_price_with_tax').val();

            if (price == "" || price == null) {
                price = $('#salesitem-' + i + '-sales_item_discount_price_with_tax').attr("placeholder");
            }

            price = getNumber(price);

            var sub_total = price * quantity;

            $('#salesitem-' + i + '-sub_total').attr("placeholder", sub_total);
            $('#salesitem-' + i + '-sub_total').val(sub_total);

            var default_price = $('#salesitem-' + i + '-sales_item_price_with_tax').attr("placeholder");

            if (default_price !== "") {
                $('#salesitem-' + i + '-sales_item_discount_price_with_tax').attr("placeholder", default_price);
            }

            i++;

        } else {
            f = 1;
        }
    }
}

function item_detail(c)
{
    var itemid = '#salesitem-' + c + '-item_id';
    var showprice = '#salesitem-' + c + '-sales_item_price_with_tax';
    var item_value = this.value;

    if (item_value == "") {
        $(showprice).val(0);
        return false;
    }

    $.get('index.php?r=sales/salesorder/get-item-detail', { item_id : item_value }, function(data) {
        var data = $.parseJSON(data);
        $(showprice).val(data.item_def_show_price);
    });

    calculate_total();
}

$(document).ready(function() {

    loadCustomerDiscountBox(false);
    calculate_sub_total();
    defaulvalue();
    calculate_sub_total();
    calculate_total();

    $('#salesorder-sales_order_no').focusout(function() {
    });
});

$(document).on("dblclick", ".orderqty", function() {
    $(this).attr("readonly", false);
});

JS;
$this->registerJs($script);
?>
