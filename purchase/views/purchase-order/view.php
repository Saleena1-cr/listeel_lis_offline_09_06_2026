<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;

use app\modules\purchase\models\Supplier;
use app\modules\purchase\models\PurchaseOrderItemSearch;
use app\modules\purchase\models\PurchasePaymentSearch;
use app\modules\purchase\models\PurchaseOrderInvoice;
use app\modules\purchase\models\PurchasePayment;
use app\modules\purchase\models\PurchaseOrderSearch;
use app\modules\purchase\models\PurchaseOrderInvoiceSearch;

/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\PurchaseOrder */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Purchase Orders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
/*style to make box */
box {
    background-color: lightgrey;
    width: 100px;
    padding: 10px;
    border: 5px solid navy;
    margin: 2px;
}
</style>

<!---_________________________________________________________________________________________________----->
<div class="purchase-order-view" >

    <h1><?= Html::encode($this->title) ?></h1>
	<p style="text-align: right; margin-bottom:-30px">
     <?= Html::a('Pdf', ['pdf', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
    </p>
    <p>
     <?= Html::a('Go Back', ['back', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
    </p>
    <?php
		$searchModel_item = new PurchaseOrderSearch(['id'=>$model->id]);
        $dataProvider = $searchModel_item->search(Yii::$app->request->queryParams);

	?>
   <?= GridView::widget([
        'dataProvider' => $dataProvider,
          
        'columns' => [
           'id',
			[
				'attribute'=>'financial_year_id',
				'label'=>'Financial Year',
				'format'=>'raw',
				'content'=>function($data){
						return $data->getYear();
					}
			],
            'purchase_order_no',
            'purchase_order_date',
            'status.status_desc',
            'purchase_order_expected_date',
            // 'purchase_order_amount',
            // 'purchase_order_balance_amt',
            'supplier.supplier_name',
            'purchase_order_updated_by',
            'purchase_order_updated_on',
            'purchase_order_update_ops',
            // 'purchase_order_remarks',

            
        ],
    ]); ?>

</div>

<!--</div>
<h2>Purchase order</h2>
<table class="table" >
	<tr>
		<th>finacial year</th>
		<th>purchase_order_no</th>
		<th>Date</th>
		<th>Expected date</th>
		<th>Supplier</th>
		<th>Acesses by</th>
		<th>Date of update</th>
		<th>status</th>
	</tr>
	<tr>
		<td><?php echo $model->financial_year_id;?></td>
		<td><?php echo $model->purchase_order_no;?></td>
		<td><?php echo $model->purchase_order_date;?></td>
		<td><?php echo $model->purchase_order_expected_date;?></td>
		<td><?php $supplier=Supplier::findOne($model->supplier_id); echo $supplier->supplier_code;;?></td>
		<td><?php echo $model->purchase_order_updated_by;?></td>
		<td><?php echo $model->purchase_order_updated_on;?></td>
		<td><?php echo $model->purchase_order_status;?></td>
		
	</tr>
	<tr>
		<td></td>
	</tr>
</table> -->


<div class="purchase-order-item-index">
<h2>Purchase Order Items</h2>
	<?php
		$searchModel_item = new PurchaseOrderItemSearch(['purchase_order_id'=>$model->id]);
        $dataProvider_item = $searchModel_item->search(Yii::$app->request->queryParams);

	?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider_item,
        //'filterModel' => $searchModel,
        'columns' => [
         //   ['class' => 'yii\grid\SerialColumn'],

            //'id',
           // 'purchase_order_id',
            'item.item_code',
            //'purchase_order_item_uom',
            [
				         'attribute'=>'purchase_order_item_uom',
						 'label'=>'Item UOM',
						 'format'=>'raw',
						 'content'=>function($data){
						 		return $data->getItemUom();
						  }
			],
			
            'purchase_order_item_rate',
            'purchase_order_item_factory_rate',
            'purchase_order_item_qty',
            [
    			'attribute' => 'sub_total',
    			'label'=>'Sub Total',
    			'format'=>'raw',
    			'content'=>function($data){
						 		return $data->getSubtotal();
						  }
    	    ],
           
//     ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
   
 <!--_________________________________showing total and balance________________________________________-->  
    
    <div class = "row">
    	<div class="row col-sm-2"> 
	 	<box> <strong>TOTAL: </strong><?php echo $model->purchase_order_amount;?></box>
	     </div>
  
  		<div class="row col-sm-2"> 
	 	<box> <strong>GIVEN: </strong><?php $modelsInvoice = PurchaseOrderInvoice::findOne(['purchase_order_id' =>$model->id ]);
						  		$Count = PurchasePayment::find()->where(['purchase_invoice_id' => $modelsInvoice->id])->count();
								$modelsPayment = PurchasePayment::findAll(['purchase_invoice_id' => $modelsInvoice->id]);
								$sum = 0.0;
								if($Count > 0){
									foreach ($modelsPayment as $modelspayment) {
										$sum = $sum + $modelspayment->purchase_payment_amt;
									}
								}else{
									$sum = 0;
								}
								echo $sum;
						  ;?></box>
	     </div>
  		
	     <div class="row col-sm-6"> 
	 	<box> <strong>Balance: </strong><?php echo $model->purchase_order_balance_amt;?></box>
	 </div>
	 </div>
<!--______________________________________________________________________________________________________-->

</div>
<!--__________________________________________________END of purchase order item view______________________________-->

<!--_________________________________________________________start of payment view____________________________-->
<br />
<br />

<div class="purchase-payment">
<div class = "row"><h2>Purchase Payment</h2></div>
	<?php
	    $invoice = PurchaseOrderInvoice::findOne(['purchase_order_id' => $model->id ]);
		//$payment = PurchasePayment::findOne(['purchase_invoice_id'=>$invoice->id]);
		$searchModel_payment = new PurchasePaymentSearch();
		$searchModel_payment->purchase_invoice_id = $invoice->id;
        $dataProvider_payment = $searchModel_payment->search(Yii::$app->request->queryParams);
	?>
<?= GridView::widget([
        'dataProvider' => $dataProvider_payment,
		//'filterModel' => $searchModel,
        'columns' => [
           //   ['class' => 'yii\grid\SerialColumn'],

            'id',
            'purchase_invoice_id',
            [
				         'attribute'=>'financial_year_id',
						 'label'=>'Financial Year',
						 'format'=>'raw',
						 'content'=>function($data){
						 		return $data->getYear();
						  }
			],
            'purchase_payment_mode',
            'purchase_payment_date',
            'purchase_payment_amt',
            'purchase_payment_balance',
            // 'purchase_payment_updated_by',
            // 'purchase_payment_updated_on',
            // 'purchase_payment_update_ops',
            // 'purchase_payment_remarks',
        ],
    ]); ?>
</div>
<div class = "row">
		<p>
        <?php 
		if($model->purchase_order_status != "CAN"){
		  if($sum != $model->purchase_order_amount)
		  echo Html::a('Payment', ['payment', 'id' => $model->id], ['class' => 'btn btn-primary']);
		  echo "   ";
          echo Html::a('Cancel', ['cancel', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to cancel this order?',
                'method' => 'post',
            ],]);
        }		
		?>
    </p>
</div>
