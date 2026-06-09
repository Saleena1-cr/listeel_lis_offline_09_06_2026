<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;


use app\modules\purchase\models\Supplier;
use app\modules\purchase\models\PurchaseOrderInvoice;
use app\modules\purchase\models\PurchasePayment;
use app\modules\purchase\models\PurchaseOrderItemSearch;

/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\PurchaseOrder */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Purchase Orders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="purchase-order-view">
  
    <h1><?= Html::encode($this->title) ?></h1>
  
   

  <!--  <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'financial_year_id',
            'purchase_order_no',
            'purchase_order_date',
            'purchase_order_status',
            'purchase_order_expected_date',
            'purchase_order_amount',
            'purchase_order_balance_amt',
            'supplier_id',
            'purchase_order_updated_by',
            'purchase_order_updated_on',
            'purchase_order_update_ops',
            'purchase_order_remarks',
        ],
    ]) ?> -->
</div>

<h2>Purchase order #<?php echo $model->id;?></h2>
<div class = "row">
<div class="row col-sm-5" style="float:right"> 
	 <div class = "row">
	 	<h3>Purchase Order No</h3>
	 </div>
	 <div class = "row">
	 	<h4><font color="red"><?php echo $model->purchase_order_no;?></font></h4>
	 </div>
	 
	 <div class = "row">
	 	<h3>Status</h3>
	 </div>
	 <div class = "row">
	 	<a><?php echo $model->purchase_order_status;?></a>
	 </div>
	 
	 <div class = "row">
	 	<h3>Expected Date</h3>
	 </div>
	 <div class = "row">
	 	<a><?php echo $model->purchase_order_expected_date;?></a>
	 </div>
	 
	 <div class = "row">
	 	<h3>Supplier Name</h3>
	 </div>
	 <div class = "row">
	 	<a><?php $supplier=Supplier::findOne($model->supplier_id); echo $supplier->supplier_code;;?></a>
	 </div>
</div>

</div>


<div class="purchase-order-item-index">
<div class = "row"><h2>Purchase Order Items</h2></div>
	<?php
		$searchModel_item = new PurchaseOrderItemSearch(['purchase_order_id'=>$model->id]);
        $dataProvider_item = $searchModel_item->search(Yii::$app->request->queryParams);

	?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider_item,
        //'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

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
			[
				'header' => '<a href="">Purchase Order Tax</a>',
				'value' => function($data) {
					return $data->tax_rate;
				}
			],
            'purchase_order_item_qty',
            [
    			'attribute' => 'sub_total',
    			'label'=>'Sub Total',
    			'format'=>'raw',
    			'content'=>function($data){
						 		return $data->getSubtotal();
						  }
    	    ]
           
//     ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
    
    <div class="row col-sm-2" style="float:right"> 
	 <div class = "row">
	 	<h3>Total : 
	 	<font color="red"><?php echo $model->purchase_order_amount;?></font></h3>
	 </div>
	 <div class = "row">
	 	<h3>Given : 
	 	<font color="red"><?php $modelsInvoice = PurchaseOrderInvoice::findOne(['purchase_order_id' =>$model->id ]);
						  		$Count = PurchasePayment::find()->where(['purchase_invoice_id' => $modelsInvoice->id])->count();
								$modelsPayment = PurchasePayment::findAll(['purchase_invoice_id' => $modelsInvoice->id]);
								$sum = 0.0;
								if($Count > 0){
									foreach ($modelsPayment as $modelspayment) {
										$sum = $sum + $modelspayment->purchase_payment_amt;
									}
								}
								echo $sum;
						  ;?></font></h3>
	 </div>
	 <div class = "row">
	 	<h3>Balance : 
	 	<font color="red"><?php echo $model->purchase_order_balance_amt;?></font></h3>
	 </div>
	</div>

</div>


    <p>
       <?php if($sum != $model->purchase_order_amount)
		  echo Html::a('Payment', ['payment', 'id' => $model->id], ['class' => 'btn btn-primary']);
	   ?>
        <?= Html::a('Cancel', ['cancel', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to cancel this order?',
                'method' => 'post',
            ],
        ]) ?>
		<?= Html::a('Back', ['back', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
    </p>