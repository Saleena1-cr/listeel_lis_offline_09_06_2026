<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;

/* @var $this yii\web\View */
/* @var $searchModel app\models\StockreceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Sales order Summery';
$this->params['breadcrumbs'][] = $this->title;

 $request = Yii::$app->request; 

 $host=$request->hostInfo;
 $root=$request->scriptUrl; 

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
    
	<div class="grid-view" id="w0">
	<div class="summary" style="margin-bottom:0px;"><b>Total Record: 
	<?php echo $total;?></b>
	<!--<div style="float:right">
	<a href="<?php echo '?r=reporting/default/lowstockpdf';?>"><img src="../images/pdf.png
" width="25px;"/> PDF</a></div><div style="float:right;padding-right:10px;"><a href="<?php echo '?r=reporting/default/lowstockexcel';?>"><img src="../images/excel.png
" width="25px;"/> Excel</a></div>-->
      <div style="float:right;width: 149px" class="container">  
  <a role="button" class="btn btn-info" href="<?php echo $host.$root;?>?r=reporting/default/salesorder">Detailed Report</a> 
   </div>
	</div> 
	
<table class="table table-striped table-bordered">
<tbody>
<?php 
   
 /*  echo "<pre>";
  print_r($report); exit();  */
  
  function getpayment($soin) // Get sales payment amount and mode
	{ 
	    $query = new \yii\db\Query();
		$spayment=$query->select('`sales_payment_amt`,`sales_payment_mode`')
		->FROM('`sales_payment`')
		->where('`sales_order_invoice_id`='.$soin)
		->orderby('`id` desc')
		->limit(1)
		->all(); 		
      return $spayment;		
	 } 
  
    function getsalesorderid($bid) // Get sales order id
	{ 	   
       $query = new \yii\db\Query();
       
	   $branchpayment=$query->select("`soi`.`id` AS `sales_oid`")	      
	   ->from('sales_order as so')
		->join('JOIN','sales_item as si','`so`.`id` = `si`.`sales_order_id`')
		->join('JOIN','customer as c','`c`.`id` = `so`.`customer_id`')
		->join('JOIN','item as i','`i`.`id` = `si`.`item_id`')
		->join('JOIN','uom as u','`u`.`id` = `si`.`sales_item_uom`')
		->join('JOIN','`branch` as `b`','`b`.`id` = `so`.`branch_id`')
		->join('JOIN','`sales_order_invoice` as `soi`','`so`.`id`=`soi`.`sales_order_id`')		
		->where('`so`.`sales_order_status` <> "CAN"')
		->andwhere('`b`.`id`='.$bid)	
        //->andwhere('`b`.`id`=1')		
	    ->all();  	
       return $branchpayment;		
	} 
  
	 $total=0; $cash_payment=0; $bank_payment=0;
	 foreach($report as $key=> $data)
	  {
        $salesorder_id=getsalesorderid($data['branch_id']); // Calling getsalesorderid function
		
		//echo "Count".count($salesorder_id); echo "<br/>";
		
		$count=count($salesorder_id);
		
	    foreach($salesorder_id as $soddata)
		{	
			$payment=getpayment($soddata['sales_oid']); // Calling getpayment function		
		
			foreach($payment as $pdata)    
			{
				//echo $pdata['sales_payment_mode'].$pdata['sales_payment_amt']."<br/>"; 
                //echo $pdata['sales_payment_mode']."<br/>"; 				
				$total=$total+$pdata['sales_payment_amt'];	
                if($pdata['sales_payment_mode']=="CASH") // Sum of CASH SALES
				{
					$cash_payment=$cash_payment+$pdata['sales_payment_amt'];	
				}
				if($pdata['sales_payment_mode']=="BANK") // Sum of BANK SALES
				{
					$bank_payment=$bank_payment+$pdata['sales_payment_amt'];	           
				}				
			}
            $count--; 		
		 }	 		         
		  $total_due=$data['subtotal']-$total; // Calculating total due		 
		  if($count==0){$total=0; } 		 
	  ?>	  
	  <table class="table table-striped table-bordered">	  
	  <thead>	  
      <tr>
	  <th>
	  <a data-sort="stock_receipt_id" href="<?php echo $host.$root."?r=reporting/default/salesorder&action=fix&range=all&itemid=all&branch=".$data['branch_id'];?>"><?php echo $data['branch_name']; ?>
	  </a>
	   <a href="<?php echo $host.$root."?r=reporting/default/salesorder&action=fix&range=all&itemid=all&branch=".$data['branch_id'];?>" class="btn btn-info btn-lg">
          <span class="glyphicon glyphicon-hand-left"></span> Branch Detail
        </a>
	  </th>
      </thead>
      <tbody>	  
	  <tr><td><b>TOTAL DUE</b></td><td><?php echo $total_due; ?></td>
	  <td><b>TOTAL SALES</b></td><td><?php echo $data['subtotal'];?></td></tr>
	   <tr><td><b>CASH SALES</b></td><td><?php echo $cash_payment; ?></td>
	   <td><b>BANK</b></td><td><?php echo $bank_payment; ?></td></tr>
	   <tr><td><b>TOTAL ADVANCE</b></td><td><?php echo $data['total_advance']; ?></td>
	   <td><b>TOTAL DISCOUNT</b></td><td><?php echo $data['total_discount']; ?></td></tr>
	   </tbody>
    </table>	
  <?php  if($count==0){$cash_payment=0; $bank_payment=0; } }  ?>
  
  </tbody></table>
</div>
	
	<?= LinkPager::widget(['pagination' => $pagination]) ?>	

</div>
