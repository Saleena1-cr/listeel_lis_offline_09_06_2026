<?php
error_reporting(0);
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;

/* @var $this yii\web\View */
/* @var $searchModel app\models\StockreceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Due Amount Details';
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
			$date="&startdate=".$stdate."&enddate=".$endate."&action=".$_GET['action']."&range=".$_GET['range']."&branch=".$_GET['branch'];			
		}else{ $date="";  }
	
		
	?></b>
	<div style="float:right">
	<a href="<?php echo '?r=reporting/default/duedetails'.$date.'&type=pdf';?>"><img src="../images/pdf.png
" width="25px;"/> PDF</a></div><div style="float:right;padding-right:10px;"><a href="<?php echo '?r=reporting/default/duedetails'.$date.'&type=excel';?>"><img src="../images/excel.png
" width="25px;"/> Excel</a></div>
	</div> 
	
<table class="table table-striped table-bordered"><thead>
<tr>
<th><a data-sort="stock_receipt_status" href="#">SALES ORDER NO.</a></th>
<th><a data-sort="stock_receipt_id" href="#">TOTAL PAYABLE AMOUNT</a></th>
<th><a data-sort="stock_receipt_id" href="#">TOTAL PAID AMOUNT</a></th>
<th><a data-sort="stock_receipt_id" href="#">DUE AMOUNT</a></th>
<th><a data-sort="stock_receipt_id" href="#">DISCOUNT AMOUNT</a></th>
<th><a data-sort="stock_receipt_status" href="#">CUSTOMER NAME</a></th>
<th><a data-sort="stock_receipt_status" href="#">BRANCH NAME</a></th>
<th><a data-sort="financial_year" href="#">SALES UPDATED ON</a></th>
</tr>
</thead>
<tbody>

<?php 
   
   //echo "<pre>";
  // print_r($report); exit();

	 if(!empty($report))
	 {
	 foreach($report as $data)
	  { 
	    //if($data['total_amount']>$data['total_payment']){
		$due_amount=$data['total_amount']-$data['total_payment'];			
	  ?>	 
	 <tr data-key="1">
	 <td><?php echo $data['sales_order_no'];?></td>
	 <td><?php echo $data['total_amount'];?></td>
	 <td><?php echo $data['total_payment'];?></td>
	 <td><?php echo $due_amount;?></td>
	 <td><?php echo $data['sales_order_discount_amt'];?></td>
	 <td><?php echo $data['customer_name'];?></td>
	 <td><?php echo $data['branch_name'];?></td>
	 <td><?php echo $data['sales_item_updated_on'];?></td>		      	 
	 </tr>	 
		<?php } //}
      }else{ 
	 ?>
	  <tr data-key="1"><td colspan="10" align="center">
	 <?php echo "No Record available";}  ?>
	 </td></tr>  
  </tbody></table>
</div>
	
	<?= LinkPager::widget(['pagination' => $pagination])?> 

</div>
