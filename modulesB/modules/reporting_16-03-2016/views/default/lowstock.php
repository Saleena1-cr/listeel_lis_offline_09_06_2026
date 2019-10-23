<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;

/* @var $this yii\web\View */
/* @var $searchModel app\models\StockreceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Low Stock Reports';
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
	<a href="<?php echo '?r=reporting/default/lowstockpdf';?>"><img src="../images/pdf.png
" width="25px;"/> PDF</a></div><div style="float:right;padding-right:10px;"><a href="<?php echo '?r=reporting/default/lowstockexcel';?>"><img src="../images/excel.png
" width="25px;"/> Excel</a></div>
	</div> 
	
<table class="table table-striped table-bordered"><thead>
<tr>
<th><a data-sort="stock_receipt_id" href="#">Item Desc</a></th>
<th><a data-sort="financial_year" href="#">Warehouse</a></th>
<th><a data-sort="stock_receipt_status" href="#">Branch</a></th>
<th><a data-sort="stock_receipt_status" href="#">Quantity</a></th>
<th><a data-sort="stock_receipt_status" href="#">Item UOM</a></th>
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
	 <td><?php echo $data['warehouse_name'];?></td>
	 <td><?php echo $data['branch_name'];?></td>
	 <td class="bgcolor"><?php echo $data['quantity'];?></td>
	 <td><?php echo $data['uom_code'];?></td>	 
	 </tr>	 
  <?php } ?>
  
  </tbody></table>
</div>
	
	<?= LinkPager::widget(['pagination' => $pagination]) ?>

</div>
