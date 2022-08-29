<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;

/* @var $this yii\web\View */
/* @var $searchModel app\models\StockreceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Item List Reports';
$this->params['breadcrumbs'][] = $this->title;
?>
<style type="text/css">
.bgcolor{ background-color:#F7D4D7;}
</style>

<div class="stock-receipt-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <!--<?= Html::a('Create Stock Receipt', ['create'], ['class' => 'btn btn-success']) ?>-->
    </p>
    
	<div class="grid-view" id="w0"><div class="summary" style="margin-bottom:10px;">Total Record: 
	<?php echo $total;?>
	<div style="float:right">
	<a href="<?php echo '?r=reporting/default/itemlistpdf';?>"><img src="../images/pdf.png
" width="25px;"/> PDF</a></div><div style="float:right;padding-right:10px;"><a href="<?php echo '?r=reporting/default/itemlistexcel';?>"><img src="../images/excel.png
" width="25px;"/> Excel</a></div>
	</div> 
	
<table class="table table-striped table-bordered"><thead>
<tr>
<th><a data-sort="stock_receipt_id" href="#">Item Name</a></th>
<th><a data-sort="financial_year" href="#">Cost Price</a></th>
<th><a data-sort="stock_receipt_status" href="#">Price with Tax</a></th>
<th><a data-sort="stock_receipt_status" href="#">Supplier</a></th>
<th><a data-sort="stock_receipt_status" href="#">Supplier Type</a></th>
<th><a data-sort="stock_receipt_status" href="#">Manufacturer</a></th>
<th><a data-sort="stock_receipt_status" href="#">Brand</a></th>
</tr>
</thead>
<tbody>

<?php 
   
   //echo "<pre>";
   //print_r($purchase); exit();
	 
	 foreach($report as $key=> $data)
	  { ?>
	 
	 <tr data-key="1">
	  <td><?php echo $data['item_desc'];?></td>
	 <td><?php echo $data['sales_item_cost_price'];?></td>
	 <td><?php echo $data['sales_item_price_with_tax'];?></td>
	 <td><?php echo $data['supplier_name'];?></td>
	 <td><?php echo $data['supplier_type'];?></td>
     <td><?php echo $data['item_manufacturer'];?></td>
     <td><?php echo $data['item_brand'];?></td>	 
	 </tr>	 
  <?php } ?>
  
  </tbody></table>
</div>
	
	<?= LinkPager::widget(['pagination' => $pagination]) ?>

</div>
