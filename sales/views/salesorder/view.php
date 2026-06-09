<?php
use yii\helpers\Html;
use app\modules\sales\models\Branch;
use app\modules\sales\models\Salesorderinvoice;
use app\modules\sales\models\SalespaymentSearch;
use app\modules\sales\models\SalesitemSearch;
use yii\bootstrap\Modal;
use yii\grid\GridView;

if ($model->sales_order_status == "RSV") {
	$status = "Reserve";
} else {
	$status = "Sales";
}

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Salesorders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $status;
$this->params['breadcrumbs'][] = $this->title;

/*
 * Get client_type only from db2 client_details table.
 */
$isDealerOrSubDealer = false;
$clientType = '';

$onlineClientId = !empty($model->online_client_id) ? $model->online_client_id : null;

if (!empty($onlineClientId)) {
	$client = Yii::$app->db2->createCommand("
		SELECT client_type
		FROM client_details
		WHERE id = :client_id
	")
	->bindValue(':client_id', $onlineClientId)
	->queryOne();

	if ($client && !empty($client['client_type'])) {
		$clientType = $client['client_type'];
	}
}

$normalizedClientType = strtolower(trim((string)$clientType));
$normalizedClientType = str_replace(['_', '-'], ' ', $normalizedClientType);
$normalizedClientType = preg_replace('/\s+/', ' ', $normalizedClientType);

if (in_array($normalizedClientType, ['dealer', 'sub dealer', 'subdealer'])) {
	$isDealerOrSubDealer = true;
}

Modal::begin(['id' => 'ledger-modal', 'clientOptions' => ['backdrop' => 'static']]);
Modal::end();
?>

<div class="salesorder-view">

	<p>
		<?php
		if ($model->sales_order_status == "NEW") {
			echo '<input type="hidden" id="status" value="' . $model->id . '">';
			echo Html::a('In Process', ['process', 'id' => $model->id], ['class' => 'btn btn-primary']);
			echo "  ";
			echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-info']);
		} else if ($model->sales_order_status == "PRO") {
			echo Html::a('Submit', ['submit', 'id' => $model->id], ['class' => 'btn btn-info']);
			echo "  ";
			echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-info']);
		}

		if ($model->sales_order_status == "RSV") {
			echo Html::a('Sales Now', ['reservesales', 'id' => $model->id], ['class' => 'btn btn-info']);
		}

		if ($model->sales_order_status == "SUB" || $model->sales_order_status == "PDL") {
			echo "   ";
			echo Html::a('Deliver', ['/stockDelivery/stock-delivery/create', 'id' => $model->id], ['class' => 'btn btn-info']);
		}

		if ($model->sales_order_status != "CAN") {
			echo Html::a('Cancel', ['cancel', 'id' => $model->id], [
				'class' => 'btn btn-warning',
				'data' => [
					'confirm' => 'Are you sure you want to cancel this item?',
					'method' => 'post',
				],
			]);
		}
		?>

		<?= Html::button('Upload Ledger', ['class' => 'btn btn-warning btn-sm', 'id' => 'ledger-btn']) ?>
		<?= Html::a('Go Back', ['index'], ['class' => 'btn btn-success']); ?>
	</p>

</div>

<h2><?= $model->sales_order_status == "RSV" ? "Reserve Detail" : "Sales Order Detail"; ?></h2>

<table class="table">
	<tr>
		<th>Branch</th>
		<th>Sales Order No.</th>
		<th>Invoice No.</th>
		<th>Order Status</th>
		<th>Show Tax</th>
		<th>Transport Charge</th>
		<th>Discount Amt</th>
		<th>Reward Point Discount</th>

		<?php if ($isDealerOrSubDealer) { ?>
			<th>Total Quantity Discount</th>
			<th>Cash Discount</th>
			<th>Cashback Discount</th>
		<?php } ?>

		<th>Net Total</th>
		<th>Net Balance</th>
		<th>Update By</th>
		<th>Update On</th>
	</tr>

	<tr>
		<td>
			<?php
			$branch = Branch::findOne($model->branch_id);
			echo $branch ? $branch->branch_code : '';
			?>
		</td>
		<td><?= $model->sales_order_no; ?></td>
		<td><?= $model->invoice; ?></td>
		<td><?= isset($model->status) ? $model->status->status_desc : ''; ?></td>
		<td><?= ($model->sales_order_show_tax == "Y" || $model->sales_order_show_tax == "y") ? "Yes" : "No"; ?></td>
		<td><?= $model->sales_order_transport_charge; ?></td>
		<td><?= $model->sales_order_discount_amt; ?></td>
		<td><?= $model->reward_point_discount; ?></td>

		<?php if ($isDealerOrSubDealer) { ?>
			<td><?= $model->total_quantity_discount ?: 0; ?></td>
			<td><?= $model->cash_discount ?: 0; ?></td>
			<td><?= $model->cash_back_discount ?: 0; ?></td>
		<?php } ?>

		<td><?= $model->sales_order_net_total; ?></td>
		<td><?= $model->sales_order_status == 'RSV' ? $model->sales_order_net_total : $model->netBalance; ?></td>
		<td><?= $model->sales_order_updated_by; ?></td>
		<td><?= $model->sales_order_updated_on; ?></td>
	</tr>

	<tr>
		<th>Remark : </th>
		<td><?= $model->sales_order_remarks; ?></td>
	</tr>
</table>

<div class="salesitem-index">

	<h2>Sale Items</h2>

	<?php
	$searchModel_item = new SalesitemSearch(['sales_order_id' => $model->id]);
	$dataProvider_item = $searchModel_item->search(Yii::$app->request->queryParams);

	$columns = [
		['class' => 'yii\grid\SerialColumn'],
		'sales_order_id',
		'item.item_code',
		'salesItemUom.uom_code',
		'sales_item_qty_requested',
		'sales_item_qty',
		'sales_item_price_with_tax',
		'sales_item_discount_price_with_tax',
	];

	if ($isDealerOrSubDealer) {
		$columns[] = [
			'label' => 'Quantity Discount',
			'value' => function ($data) {
				if (is_array($data)) {
					return isset($data['quantity_discount']) ? $data['quantity_discount'] : 0;
				}

				if (method_exists($data, 'hasAttribute') && $data->hasAttribute('quantity_discount')) {
					return $data->getAttribute('quantity_discount');
				}

				return 0;
			},
		];
	}

	$columns[] = [
		'attribute' => 'subtotal',
		'format' => 'raw',
		'footer' => 'Total :',
	];
	?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider_item,
		'columns' => $columns,
	]); ?>

</div>

<?php if ($model->sales_order_status !== 'RSV') { ?>
	<div class="salespayment-index">
		<h2>Sales Payments</h2>

		<?php
		$invoice = Salesorderinvoice::findOne(['sales_order_id' => $model->id]);

		if ($invoice) {
			$searchModel = new SalespaymentSearch(['sales_order_invoice_id' => $invoice->id]);
			$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
		}
		?>

		<?php if ($invoice) { ?>
			<?= Html::a('Add Payment', ['salespayment/create', 'id' => $invoice->id], ['class' => 'btn btn-primary']) ?>

			<?= GridView::widget([
				'dataProvider' => $dataProvider,
				'columns' => [
					['class' => 'yii\grid\SerialColumn'],
					'sales_order_invoice_id',
					'sales_payment_mode',
					'sales_payment_date',
					'sales_payment_amt',
				],
			]); ?>
		<?php } else { ?>
			<div class="alert alert-warning">Invoice not found for this sales order.</div>
		<?php } ?>
	</div>
<?php } ?>

<style type="text/css">
	.labourinfo {
		border: thin solid #9fa6ff;
		background-color: #e6e8ff;
		padding: 2px 4px;
		border-radius: 3px;
	}

	#ledger-btn {
		position: absolute;
		right: 8.5%;
		top: 23%;
	}
</style>

<?php
$this->registerJs(<<<JS
	$(window).on('load', function() {
		var id = $('#status').val();
		id = parseInt(id);

		if (Number.isInteger(id)) {
			$.get('index.php?r=sales/salesorder/bill&id=' + id);
		}

		$('.truckButton').click(function(){
			return confirm('Do you really want to submit this order for delivery by Truck App?');
		});
	});

	$("#ledger-btn").click(function() {
		$('#ledger-modal').modal('show').find('.modal-content')
		.load('index.php?r=stockDelivery/stock-delivery/manual-upload-ledger&id=' + <?= $model->id ?>);
	});
JS
);
?>