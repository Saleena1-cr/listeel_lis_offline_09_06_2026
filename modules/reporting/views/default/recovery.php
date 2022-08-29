<?php
error_reporting(0);
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;

/* @var $this yii\web\View */
/* @var $searchModel app\models\StockreceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Recovery Amount Details';
$this->params['breadcrumbs'][] = $this->title;

$request = Yii::$app->request; 

 $host=$request->hostInfo;
 $root=$request->scriptUrl; 
//echo $url=$request->queryString;
//echo $url=$request->url;
//$absoluteUrl=$host.$url;

?>

 <h1><?= Html::encode($this->title) ?></h1>
<div class="stock-receipt-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <!--<?= Html::a('Create Stock Receipt', ['create'], ['class' => 'btn btn-success']) ?>-->
    </p>
    
	<div class="grid-view" id="w0"><div class="summary" style="margin-bottom:10px;">Total Record: 
	<?php echo $total;  
	
	if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
			$date="&startdate=".$stdate."&enddate=".$endate."&branch=".$_GET['branch'];
		}else{ $date=""; }
     	
	?>
	<div style="float:right">
	<a href="<?php echo '?r=reporting/default/recovery'.$date.'&type=pdf';?>"><img src="../images/pdf.png
" width="25px;"/> PDF</a></div><div style="float:right;padding-right:10px;"><a href="<?php echo '?r=reporting/default/recovery'.$date.'&type=excel';?>"><img src="../images/excel.png
" width="25px;"/> Excel</a></div>
	</div> 
	
<table class="table table-striped table-bordered"><thead>
<tr>
<th><a data-sort="stock_receipt_status" href="#">RECEIPT NO.</a></th>
<th><a data-sort="stock_receipt_id" href="#">AMOUNT</a></th>
<th><a data-sort="financial_year" href="#">PAYMENT MODE</a></th>
<th><a data-sort="stock_receipt_status" href="#">SELECTED SALES ORDER</a></th>
<th><a data-sort="stock_receipt_status" href="#">UPDATED ON</a></th>
<th><a data-sort="stock_receipt_status" href="#">UPDATED BY</a></th>
</tr>
</thead>
<tbody>

<?php 
   
   //echo "<pre>";
   //print_r($total_tax); exit();

	 if(!empty($report))
	 {
	 foreach($report as $data)
	  { ?>	 
	 <tr data-key="1">
	 <td><?php echo $data['receipt_no'];?></td>
	 <td><?php echo $data['amount'];?></td>
	 <td><?php echo $data['payment_mode'];?></td>	 
	 <td><?php echo $data['selected_sales_order'];?></td>	 
	 <td><?php echo $data['updated_on'];?></td>
     <td><?php echo $data['updated_by'];?></td>		 
	 </tr>	 
	 <?php }
      }else{ 
	 ?>
	  <tr data-key="1"><td colspan="10" align="center">
	 <?php echo "No Record available";}  ?>
	 </td></tr>  
  </tbody></table>
</div>
	
	<?= LinkPager::widget(['pagination' => $pagination])?> 

</div>
