<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;

use app\modules\sales\models\Branch;
use app\modules\sales\models\Customer;
use app\modules\sales\models\Item;
use app\modules\sales\models\Itemuom;
use wbraganca\dynamicform\DynamicFormWidget;
use app\modules\sales\models\Paymentoption;
use kartik\popover\PopoverX;
use app\modules\setup\models\OnlineStatus;

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Sales Order Onlines', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$canEditDiscount = Yii::$app->user->can('Can Edit Discount');

$paid_online = Yii::$app->db2->createCommand("SELECT paid_amount FROM online_payment WHERE sales_order_id=$model->id AND razor_signature IS NOT NULL")->queryOne();
if($paid_online) {
	$salespayment->sales_payment_mode = 'NETBN';
	$salespayment->sales_payment_amt = $paid_online['paid_amount'];
	$showmsg = true;
} else {
	$showmsg = false;
}

?>
<div class="sales-order-online-view">

	<?php if($model->status=='Price Confirmed' && $model->delivery_date > date('Y-m-d')) { ?>
		<div class="future-delivery">Requested Delivery On:<div class="text-center"><b><?= date('l, d M Y', strtotime($model->delivery_date)) ?></b></div></div>
		<style type="text/css">
			.future-delivery {
			    position: absolute;
			    right: 1%;
			    padding: 6px 12px;
			    border-radius: 3px;
			    background: #2196f3;
			    color: #fff;
			}
		</style>
	<?php } ?>

    <?php // Html::encode($this->title) ?>
<?php
	echo '<input type="hidden" id="salesOrder" value="'.$model->id.'">';
?>
    <p>
        <?php // Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php /*  Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) */ ?>
    </p>
	
	<?php  /* DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'client_id',
            'date',
            'description',
            'created_by',
            'updated_by',
            'status',
        ],
    ]) */  ?>
	
	
	
	
	<section style='border: 1px solid #ccc;padding-top: 8px; border-radius:4px;'>
		<?php 
			$customer = Customer::find()->where(['online_id' => $model->client_id])->one();
		?>
		<div>
			<div class='col-sm-6'>
		<?php
			if ( !($customer) ) {
		?>	
			<h2 style='margin-top:4px;'>New Customer</h2>
		<?php
			}
		?>
		
			
		<?php
			/* $status_id = OnlineStatus::findOne(['id' => $model->status]);
			$status = $status_id->status_name; */
			if ( $model->status == 'Rejected' ) {
		?>
			<div style='border: 1px solid #ccc; border-radius: 4px; padding:0 10px 10px 10px; background-color: #aed6a0;'><h4>Order Rejected For: </h4>
			<textarea class='form-control' rows="2" cols="30" readonly='true'>
			<?= $model->remark ?>
			</textarea>
			</div>
		<?php
			} else if ( $model->status == 'Price Confirmed' ) {
					echo Html::a('Reject Order', ['reject', 'id' => $model->id], ['class' => 'btn btn-primary', 'data-toggle' => "modal", 'data-target' => "#rejectModal"]);
			} else if ( $model->status == 'Order Placed' ) {
			
		?>
			<div style='border: 1px solid #ccc; border-radius: 4px; padding-left:10px; background-color: #aed6a0;'>
				<h4>Order Placed</h4>
			</div>
		<?php
			}
		?>
		
		<?php  
			if ( !($customer) ) {
		?>
			<?php echo Html::a('Add Customer', ['new-customer', 'id' => $model->id], ['class' => 'btn btn-primary', 'data-toggle' => "modal", 'data-target' => "#customerModal"]) ?>
		<?php
			}
		?>
			</div>
			
			<div class='col-sm-6' style='font-size:16px; margin-top:10px;'>
		<?php  
			if ( !($customer) ) {
		?>
			<strong>Name: </strong><span id='name'><?php
					echo "<span style='text-align:center'><img src='".Yii::$app->request->baseUrl ."/img/loading-sm.gif' width='12'></span>";
					
					?></span><br>
			<strong>Address: </strong><span id='address'><?php
					echo "<span style='text-align:center'><img src='".Yii::$app->request->baseUrl ."/img/loading-sm.gif' width='12'></span>";
					
					?></span><br>
			<strong>Phone: </strong><span id='phone'><?php
					echo "<span style='text-align:center'><img src='".Yii::$app->request->baseUrl ."/img/loading-sm.gif' width='12'></span>";
					
					?></span>
			<strong> Email: </strong><span id='email'><?php
					echo "<span style='text-align:center'><img src='".Yii::$app->request->baseUrl ."/img/loading-sm.gif' width='12'></span>";
					
					?></span><br>
			<strong>Geo Location: </strong><span id='geo'><?php
					echo "<span style='text-align:center'><img src='".Yii::$app->request->baseUrl ."/img/loading-sm.gif' width='12'></span>";
					
					?></span>
		<?php
				
			}
		?>
		
			</div>
			<div class='clearfix'></div>
		</div>
		
		<!-- Modal -->
		<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
			  
					<div class="modal-body">
					<?php
					echo "<div id='modalContent'><div style='text-align:center'><img src='".Yii::$app->request->baseUrl ."/img/loader.gif' width='100'></div></div>";
					?>
					</div>
				</div>
			</div>
		</div>
		
		<!-- Modal -->
		<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
			  
					<div class="modal-body">
					<?php
					echo "<div id='modalContent'><div style='text-align:center'><img src='".Yii::$app->request->baseUrl ."/img/loader.gif' width='100'></div></div>";
					?>
					</div>
				</div>
			</div>
		</div>
		
		<!-- new customer -->
		
		<div class="modal fade" id="customerModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
			  
					<div class="modal-body">
					<?php
					echo "<div id='modalContent'><div style='text-align:center'><img src='".Yii::$app->request->baseUrl ."/img/loader.gif' width='100'></div></div>";
					
					?>
					</div>
				</div>
			</div>
		</div>
	
	
	<?php $form = ActiveForm::begin(['id'=>'online-sales-form']); ?>

    <div class="col-sm-2">
            <?php 
				if ( isset($_GET['status']) ) {
					$salesorder->branch_id = $_GET['status'];
				}
				echo $form->field($salesorder, 'branch_id')->widget(Select2::classname(), [
					'data' => ArrayHelper::map(Branch::find()->all(),'id','branch_name'),
					
					'language' => 'en',
					'options' => [
						'placeholder' => 'Branch',
						'onchange'=>'
										var branch_id = $("#salesorder-branch_id").val();
										var salesOrder = $("#salesOrder").val();
										window.location="index.php?r=sales/sales-order-online/view&id="+salesOrder+"&status="+branch_id;
									'
					],
					'pluginOptions' => [
						'allowClear' => true
					],
                ]);
            
            ?>
    </div>

    
<?php
	//$customer = Customer::find()->where(['online_id' => $model->client_id])->one();
	if ( $customer ) {
		$salesorder->customer_id = $customer->id;
		$salesorder->customer_name = $customer->id;
	} else {
		$customer = Customer::find()->where(['customer_name' => 'Online'])->one();
		$salesorder->customer_id = $customer->id;
		$salesorder->customer_name = $customer->id;
	}
?>
    
	<?php echo $form->field($salesorder, 'customer_id')->hiddenInput()->label(false); ?>
	<div class="col-sm-3">
		 
         <?=
            $form->field($salesorder, 'customer_name')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Customer::find()->all(),'id','customer_name'),
                'language' => 'en',
                'options' => ['placeholder' => 'Customer','id' => 'CusName', 'disabled' => 'true'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]);
            ?>
    </div>
		
	<div class="col-sm-6">
		<?= $form->field($salesorder, 'customeraddress')->textInput(['maxlength' => true, 'readonly'=>true]) ?>
	</div>
	
	<?php $salesorder->sales_order_show_tax = 'Y' ?>
	<div class="col-sm-1">
		<?= $form->field($salesorder, 'sales_order_show_tax')->hiddenInput()->label(false) ?>
	</div>
	
	<div class='clearfix'></div>
	<!-- dynamic part -->
	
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
                    <div class="col-sm-1"><label class="control-label">Uom</label></div>
                    <div class="col-sm-1" style='min-width:120px;'><label class="control-label">Stock</label></div>
                    <div class="col-sm-1" style='min-width:120px;'><label class="control-label">Reserve</label></div>
                    <div class="col-sm-1"><label class="control-label">Qty</label></div>
                    <div class="col-sm-1"><label class="control-label">Price</label></div>
                    <div class="col-sm-1"><label class="control-label">Negotiate Price</label></div>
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
					<?= $form->field($item, "[{$i}]item_id")->hiddenInput()->label(false) ?>
					<?= $form->field($item, "[{$i}]sales_item_uom")->hiddenInput()->label(false) ?>
                    <div class="row">
                        <div class="col-sm-2">
							<?= $form->field($item, "[{$i}]item_name")->dropDownList(
								ArrayHelper::map(Item::find()->all(),'id','item_code'),
								[
									'disabled' => 'true',
								])->label(false);
                            ?>
                            </div>
						<div class="col-sm-1">
					
							<?= $form->field($item, "[{$i}]sales_uom")->dropDownList(
								ArrayHelper::map(Itemuom::findAll(['item_id'=>$item->item_id]),'uom_id','uom.uom_code'),
								[
									'disabled' => 'true',
									'title'=>'salesitem-0-item_id',
									'placeholder'=>'Select Uom',
									])->label(false);

							?>
						</div>
						<div class="col-sm-1" style='min-width:120px;'>
							<?= $form->field($item, "[{$i}]stock")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Stock','readonly'=>true])->label(false) ?>
						</div>
						<div class="col-sm-1" style='min-width:120px;'>
							<?= $form->field($item, "[{$i}]reserve")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Reserve','readonly'=>true])->label(false) ?>
						</div>
						<div class="col-sm-1">
							<?= $form->field($item, "[{$i}]sales_item_qty")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Qty', 'readonly' => true		
							])->label(false) ?>
						</div>
						<div class="col-sm-1">
							<?= $form->field($item, "[{$i}]sales_item_price_with_tax")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Unit Price', 'readonly' => true])->label(false) ?>
							
						</div>
						<div class="col-sm-1">
							<?= $form->field($item, "[{$i}]sales_item_discount_price_with_tax")->textInput(['maxlength' => true, 'class' => 'form-control autokeyup','placeholder'=>'Discount Price', 'readonly'=>($canEditDiscount ? false : true),
							'onkeyup' => '
								var j=id.split("-");
								var c=j[1];
								
								var qty = $("#salesitemonlinetemp-"+c+"-sales_item_qty").val();
								
								var rate = $(this).val();
								//alert(qty);
								//alert(rate);
								var sub_total= qty*rate;
								//alert(sub_total);
								$("#salesitemonlinetemp-"+c+"-sub_total").val(sub_total);
								
								var stocknow = parseFloat($("#salesitemonlinetemp-"+c+"-stock").val());
								
								if(($("#salesitemonlinetemp-"+c+"-stock").val() == "") || ($("#salesitemonlinetemp-"+c+"-stock").val() == null) || ($("#salesitemonlinetemp-"+c+"-stock").val() < 1))
								{
									alert("there is no stock for this item");
									//$("#salesitemonlinetemp-"+c+"-sales_item_qty").val("");
								}
								total_cal();
								
								function total_cal()
									{
										var i = 0;
										var foo = true;
										var total = 0;
										var net_total = 0;
										var temp = 0;
										var transport;
										var discount;

										while ( foo == true ) {
											var sub_total =  $("#salesitemonlinetemp-"+i+"-sub_total").val();
											//alert(sub_total);
											
											if(isNaN(sub_total))
												{
												foo = false;
												//alert("NaN");
											} else {
												net_total = net_total + parseInt(sub_total);
												//alert(net_total);
												i=i+1;
											}
										}

									discount = $("#salesorder-sales_order_discount_amt").val();
									discount=parseInt(discount);
									if(isNaN(discount))
											{
											discount = 0;
										}
									transport = $("#salesorder-sales_order_transport_charge").val();
									transport=parseInt(transport);
									if(isNaN(transport))
											{
											transport = 0;
										}
									reward_point_discount = $("#salesorder-reward_point_discount").val();
									reward_point_discount=parseInt(reward_point_discount);
									if(isNaN(reward_point_discount))
											{
											reward_point_discount = 0;
										}

									net_total = net_total + transport - discount - reward_point_discount;
									//alert(net_total);
									$("#salesorder-sales_order_net_total").val(net_total);
									
									// $("#salespayment-sales_payment_amt").val(0);
									var payment = $("#salespayment-sales_payment_amt").val();
									if(payment.length)
										payment = parseInt(payment);
									else
										payment = 0;
									$("#salesorder-sales_order_due").val(net_total - payment);
									
									$("#due").val($("#salesorder-sales_order_due").val());
									$("#advance").val("0");
									
									temp = $("#salesorder-sales_order_net_total").val();
									temp = parseInt(temp);	
									}
							'
							])->label(false) ?>
						</div>
						<div class="col-sm-2">
							<?= $form->field($item, "[{$i}]sub_total")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Sub-Total', 'readonly' => true
							])->label(false) ?>
						</div>
					<!--	<div class="col-1" style="margin-top:5px">
							<button type="button" class="remove-item btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
						</div> -->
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

	
	<!-- -->
	
	<div class="col-sm-5" style="float:left">
        <?= $form->field($salesorder, 'sales_order_remarks')->textArea(['rows' => '6','maxlength' => true]) ?>
    </div>

	<div class="col-sm-offset-3 col-sm-4">
    <div class="">
		 <div class="col-sm-6">
            <label class="control-label">Transport Charge</label>
        </div>
        <div class="col-sm-6">
            <?= $form->field($salesorder, 'sales_order_transport_charge')->textInput(['autocomplete'=>'off', 'maxlength' => true])->label(false) ?>
        </div>
       
    </div>

    <div class="">
		<div class="col-sm-6">
            <label class="control-label">Discount Amount</label>
        </div>
        <div class="col-sm-6">
            <?= $form->field($salesorder, 'sales_order_discount_amt')->textInput(['autocomplete'=>'off', 'maxlength' => true, 'readonly'=>($canEditDiscount?false:true)])->label(false) ?>
        </div>
    </div>

    <div class="">
		<div class="col-sm-6">
            <label class="control-label">Reward Point Discount</label>
        </div>
        <div class="col-sm-6">
            <?= $form->field($salesorder, 'reward_point_discount')->textInput(['autocomplete'=>'off', 'readonly'=>($canEditDiscount?false:true)])->label(false) ?>
        </div>
        
    </div>

    <div class="">
		<div class="col-sm-6">
            <label class="control-label">Net-Total</label>
        </div>
        <div class="col-sm-6">
            <?= $form->field($salesorder, 'sales_order_net_total')->textInput(['maxlength' => true,  'readonly' => true])->label(false) ?>
        </div>
        
    </div>
	
	<div class="">
		<div class="col-sm-6">
            <label class="control-label">Payment Mode</label>
        </div>
        <div class="col-sm-6">
			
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
        
    </div>

    <div>
		<div class="col-sm-6" style="position: relative;">
	    	<?php if($showmsg) { ?>
	    		<div class="online_payment received">
	    			<span class="glyphicon glyphicon-thumbs-up"></span> Online payment received: <b>&#8377;<?= $paid_online['paid_amount'] ?>/-</b>
	    		</div>
	    	<?php } else { ?>
	    		<div class="online_payment notreceived">
	    			<span class="glyphicon glyphicon-thumbs-down"></span> Online payment not received</b>
	    		</div>
	    	<?php } ?>
            <label class="control-label">Payment Amount</label>
        </div>
        <div class="col-sm-6">
            <?= $form->field($salespayment, 'sales_payment_amt')->textInput(['autocomplete'=>'off', 'maxlength' => true,
			'oninput' => 'if(($("#payment_mode").select2("val") == "")){
                alert("select the payment mode")}'])->label(false) ?>
        </div>
        
    </div>
	
	<div class="">
		<div class="col-sm-6">
            <label class="control-label">Due</label>
        </div>
        <div class="col-sm-6">
            <?= $form->field($salesorder, 'sales_order_due')->textInput(['maxlength' => true, 'readonly' => true])->label(false) ?>
        </div>
        
    </div>

    <div class="">
		<div class="col-sm-6">
            <label class="control-label">Advance</label>
        </div>
        <div class="col-sm-6">
            <?= $form->field($salesorder, 'sales_order_advance')->textInput(['maxlength' => true])->label(false) ?>
        </div>
        
    </div>
	</div>
	
	<?php  
		if ( 1 ) {
	?>
    <div class="col-sm-6" style='margin-top:-50px;'>
        <div class="form-group">
        <?php
			if ( ($model->status != 'Rejected') ) {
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
					'footer' => Html::submitButton($salesorder->isNewRecord ? 'Create' : 'Submit', ['class' => $salesorder->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'id'=>'submitbtn']),
					'toggleButton' => ['label'=>'  Save  ', 'class'=>'btn btn-info', 'id' => 'save'],
				]);
				//echo Html::submitButton($model->isNewRecord ? 'Create' : 'Create', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']);
			}
            
    ?>
        </div>
    </div>
	<?php 
		}
	?>
	<div class='clearfix'></div>
    
    <?php ActiveForm::end(); ?>
	</section>

</div>

<style type="text/css">
.online_payment {
    position: absolute;
    left: -150%;
    border-radius: 4px;
    padding: 3px 10px;
}
.online_payment.received {
	color: #388e3c;
    background-color: #e8f5e9;
    border: thin solid #c8e6c9;
}
.online_payment.notreceived {
	color: #d32f2f;
    background-color: #ffcdd2;
    border: thin solid #ef9a9a;
}
</style>

<?php 
	
	/* $test = ConnectionCheck();
	if ( $test ) {
		return "<input type='hidden' id='connection' value='1'>";
	} */
	
	$this->registerJs("
		$('#online-sales-form').on('beforeSubmit', function() {
			$('#submitbtn').prop('disabled', true);
			$('#submitbtn').text('Saving...');
		});
		var id = $('#salesorder-customer_id').val();
		$.get('index.php?r=sales/salesorder/customer',{ id : id}, function(data){
            var data = $.parseJSON(data);
            $('#salesorder-customeraddress').val(data.customer_address);
		});
		
		$.get('index.php?r=sales/sales-order-online/customer-detail',{ id : ".$model->id."}, function(data){
            var data = $.parseJSON(data);
			//alert(data[0]);
            $('#name').html(data[0]);
			$('#address').html(data[1]);
			$('#phone').html(data[2]);
			$('#email').html(data[3]);
			$('#geo').html(data[4]);
			if ( !data ) {
				alert('boom');
			}
		});
		
		$(window).on('load', function() {
			total_cal();
		});
		
		function total_cal()
		{
			//alert('start');
			var i = 0;
			var foo = true;
			var total = 0;
			var net_total = 0;
			var temp = 0;
			var transport;
			var discount;

			while ( foo == true ) {
				qty =  $('#salesitemonlinetemp-'+i+'-sales_item_qty').val();
				price =  $('#salesitemonlinetemp-'+i+'-sales_item_discount_price_with_tax').val();
				var sub_total = parseFloat(qty) * parseFloat(price);
				$('#salesitemonlinetemp-'+i+'-sub_total').val(sub_total);
				//alert(sub_total);
				
				if(isNaN(sub_total))
					{
					foo = false;
					//alert('NaN');
				} else {
					net_total = net_total + parseInt(sub_total);
					//alert(net_total);
					i=i+1;
				}
			}
			
			discount = $('#salesorder-sales_order_discount_amt').val();
			discount=parseInt(discount);
			if(isNaN(discount))
					{
					discount = 0;
				}
			transport = $('#salesorder-sales_order_transport_charge').val();
			transport=parseInt(transport);
			if(isNaN(transport))
					{
					transport = 0;
				}
			reward_point_discount = $('#salesorder-reward_point_discount').val();
			reward_point_discount=parseInt(reward_point_discount);
			if(isNaN(reward_point_discount))
					{
					reward_point_discount = 0;
				}

			net_total = net_total + transport - discount - reward_point_discount;
			//alert(net_total);
			$('#salesorder-sales_order_net_total').val(net_total);
			
			// $('#salespayment-sales_payment_amt').val(0);
			var payment = $('#salespayment-sales_payment_amt').val();
			if(payment.length)
				payment = parseInt(payment);
			else
				payment = 0;
			$('#salesorder-sales_order_due').val(net_total - payment);
			
			$('#due').val($('#salesorder-sales_order_due').val());
			$('#advance').val('0');
			
			temp = $('#salesorder-sales_order_net_total').val();
			temp = parseInt(temp);
			
			
			}	

		
			
			$('#salesorder-sales_order_transport_charge').keyup(function(){
				total_cal();
			});

			$('#salesorder-sales_order_discount_amt').keyup(function(){
				total_cal();
			});

			$('#salesorder-reward_point_discount').keyup(function(){
				total_cal();
			});

			$('#salesorder-reward_point_discount').keyup(function(){
				total_cal();
			});
			
			$('#salespayment-sales_payment_amt').keyup(function(){
				net_amt = $('#salesorder-sales_order_net_total').val();
				pay_amt = $('#salespayment-sales_payment_amt').val();
				due_amt=net_amt-pay_amt;
				
				$('#salesorder-sales_order_due').val(due_amt);
				$('#due').val(due_amt);
			});
	");
?>