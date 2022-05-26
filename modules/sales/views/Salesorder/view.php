<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use app\modules\sales\models\Salesorder;
use app\modules\sales\models\Branch;
use app\modules\sales\models\Salesorderinvoice;
use app\modules\sales\models\Salespayment;
use app\modules\sales\models\SalespaymentSearch;
use app\modules\sales\models\Salesitem;
use app\modules\sales\models\SalesitemSearch;
use yii\bootstrap\Modal;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesorder */

if($model->sales_order_status=="RSV")
	$status = "Reserve";
else
	$status = "Sales";

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Salesorders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $status;
$this->params['breadcrumbs'][] = $this->title;
?>




<div class="salesorder-view">

    <!--<h1><?= Html::encode($this->title) ?></h1>-->

    <?php if($model->status!='FDL' && $model->delivery_date > date('Y-m-d')) { ?>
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

    <p>
        <?php
        if($model->sales_order_status=="NEW"){
			echo '<input type="hidden" id="status" value="'.$model->id.'">';

            echo Html::a('In Process', ['process', 'id' => $model->id], ['class' => 'btn btn-primary']);
            
            echo "  ";
            echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-info']);
        }else if($model->sales_order_status=="PRO"){
            echo Html::a('Submit', ['submit', 'id' => $model->id], ['class' => 'btn btn-info']);
			echo "  ";
            echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-info']);
        } else {
			
		}

        if($model->sales_order_status=="RSV")
        	echo Html::a('Sales Now', ['reservesales', 'id' => $model->id,], ['class' => 'btn btn-info']);


        if($model->sales_order_status != "FDL" && $model->sales_order_status != "NEW" && $model->sales_order_status != "CAN" && $model->sales_order_status != "SUB"){
            
			
        }
		if($model->sales_order_status=="SUB" || $model->sales_order_status=="PDL"){
			echo "   ";
            echo Html::a('Deliver', ['/stockDelivery/stock-delivery/create', 'id' => $model->id,], ['class' => 'btn btn-info']);
			/* if ( $model->online != 'Y' ) {
				echo "   ";
				echo Html::a('Upload for Delivery', ['upload', 'id' => $model->id], ['class' => 'btn btn-danger truckButton']);
			} */
            
			echo "   ";
			echo Html::a('Tax Bill', ['print', 'id' => $model->id], [
					'class' => 'btn btn-success',
					'data' => [
						//'confirm' => 'Are you sure you want to delete this item?',
						'method' => 'post',
					],
				]);
			echo "   ";
			echo Html::a('No Tax Bill', ['print_tax_free', 'id' => $model->id], [
					'class' => 'btn btn-success',
					'data' => [
						//'confirm' => 'Are you sure you want to delete this item?',
						'method' => 'post',
					],
				]);

			Modal::begin(['id'=>'labour-modal', 'clientOptions'=>['backdrop'=>'static', 'keyboard'=>false]]);
			Modal::end();
			if($model->labour_lock == '0') {		// labour not yet created (order was just submitted)
				$this->registerJs('
					$("#labour-modal").modal("show").find(".modal-content")
					.load("index.php?r=sales/salesorder/labour&sales_order_no='.$model->sales_order_no.'");
				');
			}
			?>

        <?php } ?>
		 
		<?php
		if($model->sales_order_status!="CAN"){
     	  echo Html::a('Cancel', ['cancel', 'id' => $model->id], [
            'class' => 'btn btn-warning',
            'data' => [
                'confirm' => 'Are you sure you want to cancel this item?',
                'method' => 'post',
            ],
             ]);
		}
		?>
 
        <?php
			//if($model->sales_order_status != "NEW") {
			if( ( $model->sales_order_status == "NEW" ) || ( $model->sales_order_status == "PRO" ) ) {
				echo Html::a('Warehouse-Bill', ['print-bill', 'id' => $model->id], [
					'class' => 'btn btn-success',
					'data' => [
						//'confirm' => 'Are you sure you want to delete this item?',
						'method' => 'post',
					],
				]);
				echo "   ";
				$role = '';
				$roles = Yii::$app->authManager->getRolesByUser(Yii::$app->user->getId());
				foreach ( $roles as $data ) {
					if ( $data->name == 'admin-bill' ) {
						$role = $data->name;
						break;
					} 
				}
				
				if ( $role == 'admin-bill' ) {
					echo Html::a('Tax Bill', ['print-admin', 'id' => $model->id], [
					'class' => 'btn btn-success',
					'data' => [
						//'confirm' => 'Are you sure you want to delete this item?',
						'method' => 'post',
					],
				]); 
				
				echo "   ";
				echo Html::a('No Tax Bill', ['print_tax_free', 'id' => $model->id], [
					'class' => 'btn btn-success',
					'data' => [
						//'confirm' => 'Are you sure you want to delete this item?',
						'method' => 'post',
					],
				]);
				} 
			} else {
				$role = '';
				$roles = Yii::$app->authManager->getRolesByUser(Yii::$app->user->getId());
				foreach ( $roles as $data ) {
					if ( $data->name == 'admin-bill' ) {
						$role = $data->name;
						break;
					} 
				}
				
				if ( $role == 'admin-bill' ) {
					/* echo Html::a('Bill', ['print-admin', 'id' => $model->id], [
					'class' => 'btn btn-success',
					'data' => [
						//'confirm' => 'Are you sure you want to delete this item?',
						'method' => 'post',
					],
				]); */
				} 
				
			}
		?>
		<?php
			if ( $model->sales_order_status == "FDL" ) {
				/* $delivery = $model->getDeliveryStatus($model->id);
				if ( $delivery ) {
					echo Html::a('Upload for Delivery', ['upload', 'id' => $model->id], ['class' => 'btn btn-info truckButton']);
				} */
				if ( $model->online != 'Y' ) {
					echo "   ";
					echo Html::a('Upload for Delivery', ['upload', 'id' => $model->id], ['class' => 'btn btn-danger truckButton']);
				}
				
				echo "   ";
				echo Html::a('Tax Bill', ['print', 'id' => $model->id], [
						'class' => 'btn btn-success',
						'data' => [
							//'confirm' => 'Are you sure you want to delete this item?',
							'method' => 'post',
						],
					]);
					
				echo "   ";
				echo Html::a('No Tax Bill', ['print_tax_free', 'id' => $model->id], [
					'class' => 'btn btn-success',
					'data' => [
						//'confirm' => 'Are you sure you want to delete this item?',
						'method' => 'post',
					],
				]);
				
			}
			
		?>

		<?php if($model->labour_lock == '1') {	// stock dist labour created ?>
			<div class="pull-right" title="Action taken by <?= $model->sdn_by ?>">
				<span class="labourinfo"><small>Stock Distribution Labour Charge was created for this Sales Order.</small></span>
			</div>
		<?php } else if($model->labour_lock == '2') {	// normal labour created ?>
			<div class="pull-right" title="Action taken by <?= $model->labour_by ?>">
				<span class="labourinfo"><small>Labour was created for this Sales Order.</small></span>
			</div>
		<?php } else if($model->labour_lock == '3') {	// labour skipped ?>
			<div class="pull-right" title="Action taken by <?= $model->labour_by ?>">
				<span class="labourinfo"><small>Labour job was skipped for this Sales Order.</small></span>
			</div>
		<?php } ?>

		<?= Html::a('Go Back', ['index'], ['class' => 'btn btn-success']);?>
    </p>
<!--
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'financial_year_id',
            'branch_id',
            'sales_order_no',
			'invoice',
            'sales_order_status',
            'customer_id',
            'sales_order_show_tax',
            'sales_order_transport_charge',
            'sales_order_discount_amt',
            'sales_order_net_total',
            'sales_order_net_balance',
            'sales_order_updated_by',
            'sales_order_updated_on',
            'sales_order_update_ops',
            'sales_order_remarks',
        ],
    ]) ?>

-->

</div>


<?php $invoice=Salesorderinvoice::findOne(['sales_order_id'=>$model->id]);?>


<h2><?php if($model->sales_order_status=="RSV") echo "Reserve Detail"; else " Sales Order Detail";?></h2>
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
		<th>Net Total</th>
		<th>Net Balance</th>
		<th>Update By</th>
		<th>Update On</th>
	</tr>
	<tr>
		<td><?php $branch=Branch::findOne($model->branch_id); echo $branch->branch_code;?></td>
		<td><?php echo $model->sales_order_no;?></td>
		<td><?php echo $model->invoice;?></td>
		<td><?php echo $model->status->status_desc;?></td>
		<td><?php if($model->sales_order_show_tax=="Y" || $model->sales_order_show_tax=="y") echo "Yes"; else echo "No";?></td>
		<td><?php echo $model->sales_order_transport_charge;?></td>
		<td><?php echo $model->sales_order_discount_amt;?></td>
		<td><?php echo $model->reward_point_discount;?></td>
		<td><?php echo $model->sales_order_net_total;?></td>
		<td><?php if($model->sales_order_status=='RSV') echo $model->sales_order_net_total; else  echo $model->netBalance;?></td>
		<td><?php echo $model->sales_order_updated_by;?></td>
		<td><?php echo $model->sales_order_updated_on;?></td>
	</tr>
	<tr>
		<td></td>
	</tr>
	<tr>
		<th>Remark : </th><td><?php echo $model->sales_order_remarks;?></td>
	</tr>

</table>

<div class="salesitem-index">

    <h2>Sale Items</h2>
	<?php
		$searchModel_item = new SalesitemSearch(['sales_order_id'=>$model->id]);
        $dataProvider_item = $searchModel_item->search(Yii::$app->request->queryParams);

	?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider_item,
        //'filterModel' => $searchModel_item,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'sales_order_id',
            'item.item_code',
            'salesItemUom.uom_code',
			// Updated Sushil start
            'sales_item_qty_requested',
            // Updated Sushil stop
            'sales_item_qty',
            'sales_item_price_with_tax',
            'sales_item_discount_price_with_tax',
            [
    			'attribute' => 'subtotal',
    			'format'=>'raw',
    			'footer'=>'Total :',
    	    ]
            // 'sales_item_updated_by',
            // 'sales_item_updated_on',
            // 'sales_item_update_ops',
            // 'sales_item_tax',

            //['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>

<?php
if($model->sales_order_status!=='RSV')
{
?>
<div class="salespayment-index">
    <h2>Sales Payments</h2>
    <?php
    	$invoice = Salesorderinvoice::findOne(['sales_order_id'=>$model->id]);
		$searchModel = new SalespaymentSearch(['sales_order_invoice_id'=>$invoice->id]);
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);



 // echo $this->render('_search', ['model' => $searchModel]); ?>

        <?= Html::a('Add Payment', ['salespayment/create', 'id' => $invoice->id], ['class' => 'btn btn-primary']) ?>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'sales_order_invoice_id',
            'sales_payment_mode',
            'sales_payment_date',
            'sales_payment_amt',
            // 'sales_payment_balance',
            // 'sales_payment_updated_by',
            // 'sales_payment_updated_on',
            // 'sales_payment_update_ops',
            // 'sales_payment_remarks',

            //['class' => 'yii\grid\ActionColumn','controller'=>'salespayment'],
        ],
    ]); ?>

</div>
<?php
}
?>

<style type="text/css">
.labourinfo {
	border: thin solid #9fa6ff;
	background-color: #e6e8ff;
	padding: 2px 4px;
	border-radius: 3px;
}
</style>

<?php
	$this->registerJs("
		$(window).on('load', function() {
			var id = $('#status').val();
			id = parseInt(id);
			if ( Number.isInteger(id) ) {
				$.get('index.php?r=sales/salesorder/bill&id='+id);
			}
			$('.truckButton').click(function(){
				var r = confirm('Do you really want to submit this order for delivery by Truck App?');
				if (r == true) {
					return true;
				} else {
					return false;
				}
				
			});
		});
	");
?>
