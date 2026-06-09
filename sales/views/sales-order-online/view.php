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

$paid_online = Yii::$app->db2->createCommand("
	SELECT paid_amount
	FROM online_payment
	WHERE sales_order_id = :sales_order_id
	AND razor_signature IS NOT NULL
")
->bindValue(':sales_order_id', $model->id)
->queryOne();

if ($paid_online) {
	$salespayment->sales_payment_mode = 'NETBN';
	$salespayment->sales_payment_amt = $paid_online['paid_amount'];
	$showmsg = true;
} else {
	$showmsg = false;
}

/*
 * Cash discount is allowed only if fully paid within 7 days from delivery date.
 * Keep original value separately because JS may reset the field.
 */
$deliveryDateForDiscount = !empty($model->delivery_date) ? $model->delivery_date : date('Y-m-d');
$originalCashDiscount = !empty($salesorder->cash_discount) ? $salesorder->cash_discount : 0;

?>
<div class="sales-order-online-view">

	<?php if ($model->status == 'Price Confirmed' && $model->delivery_date > date('Y-m-d')) { ?>
		<div class="future-delivery">
			Requested Delivery On:
			<div class="text-center">
				<b><?= date('l, d M Y', strtotime($model->delivery_date)) ?></b>
			</div>
		</div>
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

	<?php echo '<input type="hidden" id="salesOrder" value="' . $model->id . '">'; ?>

	<section style='border: 1px solid #ccc;padding-top: 8px; border-radius:4px;'>

		<?php
		$customer = Customer::find()->where(['online_id' => $model->client_id])->one();

		$clientType = null;

		$client = Yii::$app->db2->createCommand("
			SELECT client_type
			FROM client_details
			WHERE id = :client_id
		")
		->bindValue(':client_id', $model->client_id)
		->queryOne();

		if ($client && !empty($client['client_type'])) {
			$clientType = $client['client_type'];
		}

		$normalizedClientType = strtolower(str_replace([' ', '_', '-'], '', (string)$clientType));

		$isDealerOrSubDealer = in_array($normalizedClientType, [
			'dealer',
			'subdealer',
		]);
		?>

		<div>
			<div class='col-sm-6'>
				<?php if (!($customer)) { ?>
					<h2 style='margin-top:4px;'>New Customer</h2>
				<?php } ?>

				<?php
				if ($model->status == 'Rejected') {
				?>
					<div style='border: 1px solid #ccc; border-radius: 4px; padding:0 10px 10px 10px; background-color: #aed6a0;'>
						<h4>Order Rejected For: </h4>
						<textarea class='form-control' rows="2" cols="30" readonly='true'><?= $model->remark ?></textarea>
					</div>
				<?php
				} else if ($model->status == 'Price Confirmed') {
					echo Html::a('Reject Order', ['reject', 'id' => $model->id], [
						'class' => 'btn btn-primary',
						'data-toggle' => "modal",
						'data-target' => "#rejectModal"
					]);
				} else if ($model->status == 'Order Placed') {
				?>
					<div style='border: 1px solid #ccc; border-radius: 4px; padding-left:10px; background-color: #aed6a0;'>
						<h4>Order Placed</h4>
					</div>
				<?php } ?>

				<?php if (!($customer)) { ?>
					<?= Html::a('Add Customer', ['new-customer', 'id' => $model->id], [
						'class' => 'btn btn-primary',
						'data-toggle' => "modal",
						'data-target' => "#customerModal"
					]) ?>
				<?php } ?>
			</div>

			<div class='col-sm-6' style='font-size:16px; margin-top:10px;'>

				<strong>Name: </strong>
				<span id='name'><span style='text-align:center'><img src='<?= Yii::$app->request->baseUrl ?>/img/loading-sm.gif' width='12'></span></span><br>

				<strong>Address: </strong>
				<span id='address'><span style='text-align:center'><img src='<?= Yii::$app->request->baseUrl ?>/img/loading-sm.gif' width='12'></span></span><br>

				<strong>Phone: </strong>
				<span id='phone'><span style='text-align:center'><img src='<?= Yii::$app->request->baseUrl ?>/img/loading-sm.gif' width='12'></span></span>

				<strong>Email: </strong>
				<span id='email'><span style='text-align:center'><img src='<?= Yii::$app->request->baseUrl ?>/img/loading-sm.gif' width='12'></span></span><br>

				<strong>Geo Location: </strong>
				<span id='geo'><span style='text-align:center'><img src='<?= Yii::$app->request->baseUrl ?>/img/loading-sm.gif' width='12'></span></span><br>

				<strong>Client Type: </strong>
				<span id='client_type'><span style='text-align:center'><img src='<?= Yii::$app->request->baseUrl ?>/img/loading-sm.gif' width='12'></span></span>

			</div>

			<div class='clearfix'></div>
		</div>

		<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-body">
						<div id='modalContent'>
							<div style='text-align:center'>
								<img src='<?= Yii::$app->request->baseUrl ?>/img/loader.gif' width='100'>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-body">
						<div id='modalContent'>
							<div style='text-align:center'>
								<img src='<?= Yii::$app->request->baseUrl ?>/img/loader.gif' width='100'>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="customerModal" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-body">
						<div id='modalContent'>
							<div style='text-align:center'>
								<img src='<?= Yii::$app->request->baseUrl ?>/img/loader.gif' width='100'>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<?php $form = ActiveForm::begin(['id' => 'online-sales-form']); ?>

		<div class="col-sm-2">
			<?php
			if (isset($_GET['status'])) {
				$salesorder->branch_id = $_GET['status'];
			}

			echo $form->field($salesorder, 'branch_id')->widget(Select2::classname(), [
				'data' => ArrayHelper::map(Branch::find()->all(), 'id', 'branch_name'),
				'language' => 'en',
				'options' => [
					'placeholder' => 'Branch',
					'onchange' => '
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
		if ($customer) {
			$salesorder->customer_id = $customer->id;
			$salesorder->customer_name = $customer->id;
		} else {
			$customer = Customer::find()->where(['customer_name' => 'Online'])->one();
			$salesorder->customer_id = $customer->id;
			$salesorder->customer_name = $customer->id;
		}
		?>

		<?= $form->field($salesorder, 'customer_id')->hiddenInput()->label(false); ?>

		<div class="col-sm-3">
			<?= $form->field($salesorder, 'customer_name')->widget(Select2::classname(), [
				'data' => ArrayHelper::map(Customer::find()->all(), 'id', 'customer_name'),
				'language' => 'en',
				'options' => ['placeholder' => 'Customer', 'id' => 'CusName', 'disabled' => 'true'],
				'pluginOptions' => [
					'allowClear' => true
				],
			]); ?>
		</div>

		<div class="col-sm-6">
			<?= $form->field($salesorder, 'customeraddress')->textInput(['maxlength' => true, 'readonly' => true]) ?>
		</div>

		<?php $salesorder->sales_order_show_tax = 'Y' ?>
		<div class="col-sm-1">
			<?= $form->field($salesorder, 'sales_order_show_tax')->hiddenInput()->label(false) ?>
		</div>

		<div class='clearfix'></div>

		<div class="panel panel-default">
			<div class="panel-heading"><h4><i class="glyphicon glyphicon-envelope"></i> Sale Items</h4></div>
			<div class="panel-body">
				<?php DynamicFormWidget::begin([
					'widgetContainer' => 'dynamicform_wrapper',
					'widgetBody' => '.container-items',
					'widgetItem' => '.item',
					'limit' => 20,
					'min' => 1,
					'insertButton' => '.add-item',
					'deleteButton' => '.remove-item',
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

				<div class="container-items">
					<div class="row">
						<div class="col-sm-2"><label class="control-label">Item Name</label></div>
						<div class="col-sm-1"><label class="control-label">Uom</label></div>
						<div class="col-sm-1" style='min-width:120px;'><label class="control-label">Stock</label></div>
						<div class="col-sm-1" style='min-width:120px;'><label class="control-label">Reserve</label></div>
						<div class="col-sm-1"><label class="control-label">Qty</label></div>

						<?php if ($isDealerOrSubDealer): ?>
							<div class="col-sm-1"><label class="control-label">Qty Discount</label></div>
						<?php endif; ?>

						<div class="col-sm-1"><label class="control-label">Price</label></div>
						<div class="col-sm-1"><label class="control-label">Negotiate Price</label></div>
						<div class="col-sm-2"><label class="control-label">Sub-Total</label></div>
					</div>

					<?php foreach ($salesitem as $i => $item): ?>
						<div class="item panel panel-default">
							<?php
							if (!$item->isNewRecord) {
								echo Html::activeHiddenInput($item, "[{$i}]id");
							}
							?>

							<?= $form->field($item, "[{$i}]item_id")->hiddenInput()->label(false) ?>
							<?= $form->field($item, "[{$i}]sales_item_uom")->hiddenInput()->label(false) ?>

							<div class="row">
								<div class="col-sm-2">
									<?= $form->field($item, "[{$i}]item_name")->dropDownList(
										ArrayHelper::map(Item::find()->all(), 'id', 'item_code'),
										['disabled' => 'true']
									)->label(false); ?>
								</div>

								<div class="col-sm-1">
									<?= $form->field($item, "[{$i}]sales_uom")->dropDownList(
										ArrayHelper::map(Itemuom::findAll(['item_id' => $item->item_id]), 'uom_id', 'uom.uom_code'),
										[
											'disabled' => 'true',
											'title' => 'salesitem-0-item_id',
											'placeholder' => 'Select Uom',
										]
									)->label(false); ?>
								</div>

								<div class="col-sm-1" style='min-width:120px;'>
									<?= $form->field($item, "[{$i}]stock")->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Stock', 'readonly' => true])->label(false) ?>
								</div>

								<div class="col-sm-1" style='min-width:120px;'>
									<?= $form->field($item, "[{$i}]reserve")->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Reserve', 'readonly' => true])->label(false) ?>
								</div>

								<div class="col-sm-1">
									<?= $form->field($item, "[{$i}]sales_item_qty")->textInput([
										'maxlength' => true,
										'class' => 'form-control',
										'placeholder' => 'Qty',
										'readonly' => true,
									])->label(false) ?>
								</div>

								<?php if ($isDealerOrSubDealer): ?>
									<div class="col-sm-1">
										<?= $form->field($item, "[{$i}]quantity_discount")->textInput([
											'maxlength' => true,
											'class' => 'form-control',
											'placeholder' => 'Qty Disc',
											'readonly' => true,
										])->label(false) ?>
									</div>
								<?php else: ?>
									<?= $form->field($item, "[{$i}]quantity_discount")->hiddenInput([
										'value' => 0,
									])->label(false) ?>
								<?php endif; ?>

								<div class="col-sm-1">
									<?= $form->field($item, "[{$i}]sales_item_price_with_tax")->textInput([
										'maxlength' => true,
										'class' => 'form-control',
										'placeholder' => 'Unit Price',
										'readonly' => true
									])->label(false) ?>
								</div>

								<div class="col-sm-1">
									<?= $form->field($item, "[{$i}]sales_item_discount_price_with_tax")->textInput([
										'maxlength' => true,
										'class' => 'form-control autokeyup',
										'placeholder' => 'Discount Price',
										'readonly' => ($canEditDiscount ? false : true),
										'onkeyup' => '
											var j=id.split("-");
											var c=j[1];
											var qty = $("#salesitemonlinetemp-"+c+"-sales_item_qty").val();
											var rate = $(this).val();
											var sub_total= qty*rate;
											$("#salesitemonlinetemp-"+c+"-sub_total").val(sub_total);

											if(($("#salesitemonlinetemp-"+c+"-stock").val() == "") || ($("#salesitemonlinetemp-"+c+"-stock").val() == null) || ($("#salesitemonlinetemp-"+c+"-stock").val() < 1))
											{
												alert("there is no stock for this item");
											}
											total_cal();
										'
									])->label(false) ?>
								</div>

								<div class="col-sm-2">
									<?= $form->field($item, "[{$i}]sub_total")->textInput([
										'maxlength' => true,
										'class' => 'form-control',
										'placeholder' => 'Sub-Total',
										'readonly' => true
									])->label(false) ?>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<?php DynamicFormWidget::end(); ?>
			</div>
		</div>

		<div class="col-sm-5" style="float:left">
			<?= $form->field($salesorder, 'sales_order_remarks')->textArea(['rows' => '6', 'maxlength' => true]) ?>
		</div>

		<div class="col-sm-offset-3 col-sm-4">
			<div class="">
				<div class="col-sm-6"><label class="control-label">Transport Charge</label></div>
				<div class="col-sm-6">
					<?= $form->field($salesorder, 'sales_order_transport_charge')->textInput(['autocomplete' => 'off', 'maxlength' => true])->label(false) ?>
				</div>
			</div>

			<div class="">
				<div class="col-sm-6"><label class="control-label">Discount Amount</label></div>
				<div class="col-sm-6">
					<?= $form->field($salesorder, 'sales_order_discount_amt')->textInput(['autocomplete' => 'off', 'maxlength' => true, 'readonly' => ($canEditDiscount ? false : true)])->label(false) ?>
				</div>
			</div>

			<div class="">
				<div class="col-sm-6"><label class="control-label">Reward Point Discount</label></div>
				<div class="col-sm-6">
					<?= $form->field($salesorder, 'reward_point_discount')->textInput(['autocomplete' => 'off', 'readonly' => ($canEditDiscount ? false : true)])->label(false) ?>
				</div>
			</div>

			<?php if ($isDealerOrSubDealer): ?>
				<div class="">
					<div class="col-sm-6"><label class="control-label">Quantity Discount</label></div>
					<div class="col-sm-6">
						<?= $form->field($salesorder, 'total_quantity_discount')->textInput([
							'maxlength' => true,
							'readonly' => true,
							'id' => 'salesorder-total_quantity_discount',
						])->label(false) ?>
					</div>
				</div>

				<div class="">
					<div class="col-sm-6"><label class="control-label">Cash Discount</label></div>
					<div class="col-sm-6">
						<?= $form->field($salesorder, 'cash_discount')->textInput([
							'maxlength' => true,
							'readonly' => true,
							'id' => 'salesorder-cash_discount',
						])->label(false) ?>
					</div>
				</div>

				<div class="">
					<div class="col-sm-6"><label class="control-label">Cashback Discount</label></div>
					<div class="col-sm-6">
						<?= $form->field($salesorder, 'cash_back_discount')->textInput([
							'maxlength' => true,
							'readonly' => true,
							'id' => 'salesorder-cash_back_discount',
						])->label(false) ?>
					</div>
				</div>
			<?php else: ?>
				<?= $form->field($salesorder, 'total_quantity_discount')->hiddenInput(['value' => 0, 'id' => 'salesorder-total_quantity_discount'])->label(false) ?>
				<?= $form->field($salesorder, 'cash_discount')->hiddenInput(['value' => 0, 'id' => 'salesorder-cash_discount'])->label(false) ?>
				<?= $form->field($salesorder, 'cash_back_discount')->hiddenInput(['value' => 0, 'id' => 'salesorder-cash_back_discount'])->label(false) ?>
			<?php endif; ?>

			<div class="">
				<div class="col-sm-6"><label class="control-label">Net-Total</label></div>
				<div class="col-sm-6">
					<?= $form->field($salesorder, 'sales_order_net_total')->textInput(['maxlength' => true, 'readonly' => true])->label(false) ?>
				</div>
			</div>

			<div class="">
				<div class="col-sm-6"><label class="control-label">Payment Mode</label></div>
				<div class="col-sm-6">
					<?= $form->field($salespayment, 'sales_payment_mode')->label(false)->widget(Select2::classname(), [
						'data' => ArrayHelper::map(Paymentoption::find()->all(), 'id', 'payment_option'),
						'language' => 'en',
						'options' => ['placeholder' => 'Payment Mode', 'id' => 'payment_mode'],
						'pluginOptions' => [
							'allowClear' => true
						],
					]); ?>
				</div>
			</div>

			<div>
				<div class="col-sm-6" style="position: relative;">
					<?php if ($showmsg) { ?>
						<div class="online_payment received">
							<span class="glyphicon glyphicon-thumbs-up"></span>
							Online payment received:
							<b>&#8377;<?= $paid_online['paid_amount'] ?>/-</b>
						</div>
					<?php } else { ?>
						<div class="online_payment notreceived">
							<span class="glyphicon glyphicon-thumbs-down"></span>
							Online payment not received
						</div>
					<?php } ?>
					<label class="control-label">Payment Amount</label>
				</div>

				<div class="col-sm-6">
					<?= $form->field($salespayment, 'sales_payment_amt')->textInput([
						'autocomplete' => 'off',
						'maxlength' => true,
						'oninput' => 'if(($("#payment_mode").select2("val") == "")){ alert("select the payment mode")}'
					])->label(false) ?>
				</div>
			</div>

			<div class="">
				<div class="col-sm-6"><label class="control-label">Due</label></div>
				<div class="col-sm-6">
					<?= $form->field($salesorder, 'sales_order_due')->textInput(['maxlength' => true, 'readonly' => true])->label(false) ?>
				</div>
			</div>

			<div class="">
				<div class="col-sm-6"><label class="control-label">Advance</label></div>
				<div class="col-sm-6">
					<?= $form->field($salesorder, 'sales_order_advance')->textInput(['maxlength' => true])->label(false) ?>
				</div>
			</div>
		</div>

		<div class="col-sm-6" style='margin-top:-50px;'>
			<div class="form-group">
				<?php
				if ($model->status != 'Rejected') {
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
						'footer' => Html::submitButton($salesorder->isNewRecord ? 'Create' : 'Submit', [
							'class' => $salesorder->isNewRecord ? 'btn btn-success' : 'btn btn-primary',
							'id' => 'submitbtn'
						]),
						'toggleButton' => ['label' => '  Save  ', 'class' => 'btn btn-info', 'id' => 'save'],
					]);
				}
				?>
			</div>
		</div>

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
$deliveryDateForDiscount = !empty($model->delivery_date) ? $model->delivery_date : date('Y-m-d');

$cashDiscountAmount = 0;
$cashDiscountValidDays = 7;

if ($isDealerOrSubDealer) {
	$cashDiscountRow = Yii::$app->db2->createCommand("
		SELECT discount_amount, valid_days
		FROM cash_discount
		WHERE client_type = :client_type
		AND is_active = 1
		LIMIT 1
	")
	->bindValue(':client_type', $clientType)
	->queryOne();

	if ($cashDiscountRow) {
		$cashDiscountAmount = (float)$cashDiscountRow['discount_amount'];
		$cashDiscountValidDays = (int)$cashDiscountRow['valid_days'];
	}
}
?>

<?php 
$this->registerJs("
	$('#online-sales-form').on('beforeSubmit', function() {
		$('#submitbtn').prop('disabled', true);
		$('#submitbtn').text('Saving...');
	});

	var id = $('#salesorder-customer_id').val();

	$.get('index.php?r=sales/salesorder/customer', { id : id }, function(data){
		var data = $.parseJSON(data);
		$('#salesorder-customeraddress').val(data.customer_address);
	});

	$.get('index.php?r=sales/sales-order-online/customer-detail', { id : ".$model->id." }, function(data){
		var data = $.parseJSON(data);

		if(data){
			$('#name').html(data[0] ? data[0] : '');
			$('#address').html(data[1] ? data[1] : '');
			$('#phone').html(data[2] ? data[2] : '');
			$('#email').html(data[3] ? data[3] : '');
			$('#geo').html(data[4] ? data[4] : '');
			$('#client_type').html(data[5] ? data[5] : '');
		}
	});

	$(window).on('load', function() {
		total_cal();
	});

	function total_cal()
	{
		var i = 0;
		var gross_total = 0;

		while (true) {
			if ($('#salesitemonlinetemp-' + i + '-sales_item_qty').length == 0) {
				break;
			}

			var qty = parseFloat($('#salesitemonlinetemp-' + i + '-sales_item_qty').val()) || 0;
			var price = parseFloat($('#salesitemonlinetemp-' + i + '-sales_item_discount_price_with_tax').val()) || 0;

			var sub_total = qty * price;

			$('#salesitemonlinetemp-' + i + '-sub_total').val(sub_total);

			gross_total += sub_total;
			i++;
		}

		var discount = parseFloat($('#salesorder-sales_order_discount_amt').val()) || 0;
		var transport = parseFloat($('#salesorder-sales_order_transport_charge').val()) || 0;
		var reward_point_discount = parseFloat($('#salesorder-reward_point_discount').val()) || 0;
		var quantity_discount = parseFloat($('#salesorder-total_quantity_discount').val()) || 0;
		var cashback_discount = parseFloat($('#salesorder-cash_back_discount').val()) || 0;
		var payment = parseFloat($('#salespayment-sales_payment_amt').val()) || 0;

		var delivery_date = new Date('".$deliveryDateForDiscount."');
		var today = new Date();

		delivery_date.setHours(0, 0, 0, 0);
		today.setHours(0, 0, 0, 0);

		var daysGap = Math.floor((today.getTime() - delivery_date.getTime()) / (1000 * 60 * 60 * 24));

		var db_cash_discount = parseFloat('".$cashDiscountAmount."') || 0;
		var valid_days = parseInt('".$cashDiscountValidDays."') || 7;

		var total_without_cash_discount = gross_total
			+ transport
			- discount
			- reward_point_discount
			- quantity_discount
			- cashback_discount;

		var discounted_payable_amount = total_without_cash_discount - db_cash_discount;

		var cash_discount = 0;

		if (
			db_cash_discount > 0
			&& payment >= discounted_payable_amount
			&& daysGap >= 0
			&& daysGap <= valid_days
		) {
			cash_discount = db_cash_discount;
		}

		$('#salesorder-cash_discount').val(cash_discount);

		var net_total = total_without_cash_discount - cash_discount;

		if (cash_discount > 0) {
			payment = net_total;
			$('#salespayment-sales_payment_amt').val(payment);
		}

		var due_amt = net_total - payment;

		if (due_amt < 0) {
			due_amt = 0;
		}

		$('#salesorder-sales_order_net_total').val(net_total);
		$('#salesorder-sales_order_due').val(due_amt);
		$('#due').val(due_amt);
		$('#advance').val('0');
	}

	$(document).on('keyup change input', '#salesorder-sales_order_transport_charge', function(){
		total_cal();
	});

	$(document).on('keyup change input', '#salesorder-sales_order_discount_amt', function(){
		total_cal();
	});

	$(document).on('keyup change input', '#salesorder-reward_point_discount', function(){
		total_cal();
	});

	$(document).on('keyup change input', '#salespayment-sales_payment_amt', function(){
		total_cal();
	});
");
?>