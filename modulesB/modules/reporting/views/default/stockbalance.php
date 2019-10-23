<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;

/* @var $this yii\web\View */
/* @var $searchModel app\models\StockreceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Stock Balance Reports';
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
    
	<div class="grid-view" id="w0"><div class="summary" style="margin-bottom:10px;">Total Records till yesterday: 
	<?php //echo $total;?>
	<!--<div style="float:right">
	<a href="<?php echo '?r=reporting/default/lowstockpdf';?>"><img src="../images/pdf.png
" width="25px;"/> PDF</a></div><div style="float:right;padding-right:10px;"><a href="<?php echo '?r=reporting/default/lowstockexcel';?>"><img src="../images/excel.png
" width="25px;"/> Excel</a></div>-->
	</div> 
	
<table class="table table-striped table-bordered"><thead>
<tr>
<th><a data-sort="stock_receipt_id" href="#">Total Purchase</a></th>
<th><a data-sort="financial_year" href="#">Total Sales</a></th>
<th><a data-sort="stock_receipt_status" href="#">Stock Balance</a></th>
</tr>
</thead>
<tbody>

<?php 
   
  /*  echo "<pre>";
   print_r($totalpurchase); 
   
   echo "<pre>";
   print_r($totalsales);  */
   
    foreach($totalpurchase as $data)
	  { 
	    $ptotal=$data['ptotal'];
	  }
	 foreach($totalsales as $data)
	  { 
	    $stotal=$data['stotal'];
	  }	
	  
	 $balance= $ptotal-$stotal;  
	  
	  ?>
	 
	 <tr data-key="1">
	  <td><?php echo $ptotal;?></td>
	 <td><?php echo $stotal;?></td>
	 <td><?php echo $balance;?></td>
	 	 
	 </tr>	 
   
  </tbody></table>
</div>
	
</div>
