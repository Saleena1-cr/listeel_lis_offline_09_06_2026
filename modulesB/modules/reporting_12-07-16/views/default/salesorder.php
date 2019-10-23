<?php
error_reporting(0);
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;   
/* @var $this yii\web\View */
/* @var $searchModel app\models\StockreceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Sales Order Reports';
$this->params['breadcrumbs'][] = $this->title;

$request = Yii::$app->request; 

 $host=$request->hostInfo;
 $root=$request->scriptUrl; 
//echo $url=$request->queryString;
//echo $url=$request->url;
//$absoluteUrl=$host.$url;
?>
<script type="text/javascript">

  function getrange(v)
  {	  	 
     var itemid= document.getElementById('itemlist').value;	
     var bid= document.getElementById('branch').value;	 	 
     window.location.href="<?php echo $host.$root;?>?r=reporting/default/salesorder&action=fix&range="+v+"&itemid="+itemid+"&branch="+bid;
  }

  function getdata()
  {	
    var action=document.querySelector('input[name="range"]:checked').value;	 
     if(action=="fix")
	  {
		var v= document.getElementById('fix').value;	 	  
		  
	   var itemid= document.getElementById('itemlist').value;	
       var bid= document.getElementById('branch').value;	 	 
       window.location.href="<?php echo $host.$root;?>?r=reporting/default/salesorder&action=fix&range="+v+"&itemid="+itemid+"&branch="+bid;
	  }
	 if(action=="custom")
	  {
		 var itemid= document.getElementById('itemlist').value;
		 var bid= document.getElementById('branch').value;	 
		 var endd= document.getElementById('endDate').value;
		 var endm= document.getElementById('endMonth').value;
		 var endy= document.getElementById('endYear').value;
		 
		 var startd= document.getElementById('startDate').value;
		 var startm= document.getElementById('startMonth').value;
		 var starty= document.getElementById('startYear').value;
		 
		 var end=endy+"-"+endm+"-"+endd;
		 var start=starty+"-"+startm+"-"+startd;
		 window.location.href="<?php echo $host.$root;?>?r=reporting/default/salesorder&action=custom&startdate="+start+"&enddate="+end+"&itemid="+itemid+"&branch="+bid; 
	  }
  }  
 </script>
 <h1><?= Html::encode($this->title) ?></h1>
 
<div class="stock-receipt-index">

<div class="row" style="padding-bottom:15px">
<div class="col-sm-2">
 Item Description
</div>
 <div class="col-sm-2">
 <select id="itemlist" name="itemlist" class="form-control">
 <option value="all" <?php if($_REQUEST['itemid']==$data['id']){?> selected <?php }else{ echo "selected";} ?>>All</option>
 <?php foreach($itemlist as $data) { ?>
 <option value="<?php echo $data['id'];?>" <?php if($_REQUEST['itemid']==$data['id']){?> selected <?php } ?>><?php echo $data['item_desc'];?></option>
 <?php }?>
 </select>
 </div>
 
 <div class="col-sm-2">
 Branch Name
</div>
 <div class="col-sm-2">
 <select id="branch" name="branch" class="form-control">
 <option value="all" <?php if($_REQUEST['branch']==$data['id']){?> selected <?php }else{ echo "selected";} ?>>All</option>
 <?php foreach($branchlist as $data) { ?>
 <option value="<?php echo $data['id'];?>" <?php if($_REQUEST['branch']==$data['id']){?> selected <?php } ?>><?php echo $data['branch_name'];?></option>
 <?php }?>
 </select>
 </div>
 </div> 

<div class="row">  
<div class="col-sm-2">
<div class="radio">
    <label>     
	 <input type="radio" name="range" id="frange" value="fix" <?php if($_REQUEST['action']=="fix"){?> checked <?php }else{ echo "checked";}?>> Fixed Range      
    </label>
  </div>
</div>
 <div class="col-sm-2">
 <select id="fix" name="fix" class="form-control">
 <option value="all" <?php if($_REQUEST['range']=="all"){?> selected <?php }else{ echo "selected";}?>>All</option>
 <option value="1" <?php if($_REQUEST['range']==1){?> selected <?php } ?>>Today</option>
 <option value="7" <?php if($_REQUEST['range']==7){?> selected <?php } ?>>Last 7 days</option>
 <option value="14" <?php if($_REQUEST['range']==14){?> selected <?php } ?>>Last 14 days</option>
 <option value="30" <?php if($_REQUEST['range']==30){?> selected <?php } ?>>Last 30 days</option>
 <option value="60" <?php if($_REQUEST['range']==60){?> selected <?php } ?>>Last Two Months</option>
 <option value="cy" <?php if($_REQUEST['range']=="cy"){?> selected <?php }?>>This Year</option>
 </select>
 </div>
 

 </div>
<div class="row"> 
<div class="col-sm-12">
<div class="radio">
    <label>     
	 <input type="radio" name="range" id="crange" value="custom" <?php if($_REQUEST['action']=="custom"){?> checked <?php }?>> Custom Range      
    </label>
  </div>
</div>
</div>  

<?php 
 $curMonth=date('F');
 $curDate=date('d');
 $curYear=date('Y');
 $month=array("01"=>"January","02"=>"February","03"=>"March","04"=>"April","05"=>"May","06"=>"June","07"=>"July","08"=>"August","09"=>"September","10"=>"October","11"=>"November","12"=>"December");?>
 
 <div class="row"> 
 <div class="col-sm-1">
<select id="startDate" name="startDate" class="form-control">
  <?php for($i=1;$i<=31;$i++){?>
  <option value="<?php echo $i;?>" <?php if($curDate==$i){ echo "selected";}?>><?php echo $i;?></option>
  <?php }?>
  </select>
</div>
<div class="col-sm-2">
<select id="startMonth" name="startMonth" class="form-control">
 <?php foreach($month as $key=>$value){?>
 <option value="<?php echo $key;?>" <?php if($curMonth==$value){ echo "selected";}?>><?php echo $value;?></option>
 <?php }?>
 </select>
</div>
<div class="col-sm-2">
<select id="startYear" name="startYear" class="form-control">
  <?php for($i=2006;$i<=$curYear;$i++){?>
  <option value="<?php echo $i;?>" <?php if($curYear==$i){ echo "selected";}?>><?php echo $i;?></option>
  <?php }?>
  </select>
</div>
<div class="col-sm-1" style="text-align:center">To</div>
<div class="col-sm-1"> 
  <select id="endDate" name="endDate" class="form-control">
  <?php for($i=1;$i<=31;$i++){?>
  <option value="<?php echo $i;?>" <?php if($curDate==$i){ echo "selected";}?>><?php echo $i;?></option>
  <?php }?>
  </select>
  </div> 
 <div class="col-sm-2"> 
 <select id="endMonth" name="endMonth" class="form-control">
 <?php foreach($month as $key=>$value){?>
 <option value="<?php echo $key;?>" <?php if($curMonth==$value){ echo "selected";}?>><?php echo $value;?></option>
 <?php }?>
 </select>
 </div> 
 <div class="col-sm-2">  
  <select id="endYear" name="endYear" class="form-control">
  <?php for($i=2006;$i<=$curYear;$i++){?>
  <option value="<?php echo $i;?>" <?php if($curYear==$i){ echo "selected";}?>><?php echo $i;?></option>
  <?php }?>
  </select> 
  </div>
 <div class="col-sm-1">  
 <input class="btn btn-success" type="button" id="submit" name="submit" value="Submit" onclick="return getdata();">
 </div>
  </div> 
 </div>
<div class="row"> 
<div class="row col-sm-6" style="height:15px;"> 
</div> 
 </div>  
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <!--<?= Html::a('Create Stock Receipt', ['create'], ['class' => 'btn btn-success']) ?>-->
    </p>
    
	<div class="grid-view" id="w0"><div class="summary" style="margin-bottom:10px; float:left;width: 1120px"><b>Total Record: 
	<?php echo $total;  
	 if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
			$date="&startdate=".$stdate."&enddate=".$endate."&action=".$_GET['action']."&range=".$_GET['range']."&itemid=".$_GET['itemid']."&branch=".$_GET['branch'];
		}else{ $date=""; }
     
	    if(isset($_GET['action']) && isset($_GET['range']))
		{
			$date="&action=".$_GET['action']."&range=".$_GET['range']."&itemid=".$_GET['itemid']."&branch=".$_GET['branch'];
		}
		
	?></b>
	<div class="container" style="float:right;width: 126px">  
  <a href="<?php echo $host.$root;?>?r=reporting/default/sordersummery" class="btn btn-info" role="button">Summery Report</a> 
</div>
	<div style="float:right">
	<a href="<?php echo '?r=reporting/default/salesorderpdf'.$date;?>"><img src="../images/pdf.png
" width="25px;"/> PDF</a></div><div style="float:right;padding-right:10px;"><a href="<?php echo '?r=reporting/default/salesorderexcel'.$date;?>"><img src="../images/excel.png
" width="25px;"/> Excel</a></div>
	</div> 
	
<table class="table table-striped table-bordered"><thead>
<tr>
<th><a data-sort="stock_receipt_id" href="#">CHALLAN</a></th>
<th><a data-sort="financial_year" href="#">DATE</a></th>
<th><a data-sort="stock_receipt_status" href="#">TO</a></th>
<th><a data-sort="stock_receipt_status" href="#">PARTICULAR</a></th>
<th><a data-sort="stock_receipt_status" href="#">QUANTITY</a></th>
<th><a data-sort="stock_receipt_status" href="#">RATE</a></th>
<!--<th><a data-sort="stock_receipt_status" href="#">TRP CHARGE</a></th>
<th><a data-sort="stock_receipt_status" href="#">DISCOUNT</a></th>
<th><a data-sort="stock_receipt_status" href="#">NET AMOUNT</a></th>-->
<th><a data-sort="stock_receipt_status" href="#">AMOUNT</a></th>
<!--<th><a data-sort="stock_receipt_status" href="#">CASH</a></th>
<th><a data-sort="stock_receipt_status" href="#">BANK</a></th>
<th><a data-sort="stock_receipt_status" href="#">ADVANCE</a></th>
<th><a data-sort="stock_receipt_status" href="#">DUE</a></th>-->
<th><a data-sort="stock_receipt_status" href="#">BRANCH</a></th>
</tr>
</thead>
<tbody>

<?php 
     
    function get_total_payment($soin) // Get total payment
	{ 
		$spayment = 0;
		/* Yii::$app->db->createCommand('SELECT sum(`sales_payment_amt`) as total_payment FROM `sales_payment` where `sales_order_invoice_id`='.$soin)
        ->queryOne();	 */		
        return $spayment;	
	} 
	
	function get_total_cashpayment($soin) // Get total cash payment per transaction
	{ 
		$cash_payment = 0;
		/* Yii::$app->db->createCommand('SELECT sum(`sales_payment_amt`) as total_cash_payment FROM `sales_payment` where `sales_order_invoice_id`='.$soin.' AND sales_payment_mode ='." 'CASH'")
        ->queryOne();	 */		
        return $cash_payment;	
	} 
	function get_total_cheqepayment($soin) // Get total cheqe payment per transaction
	{ 
		$check_payment = 0;
		/* Yii::$app->db->createCommand('SELECT sum(`sales_payment_amt`) as total_cheqe_payment FROM `sales_payment` where sales_payment_mode ='." 'CHEQE' ".' AND `sales_order_invoice_id`='.$soin)
        ->queryOne();	 */		
        return $check_payment;	
	} 
	function get_total_netbankpayment($soin) // Get total net banking payment per transaction
	{ 
		$netbank_payment = 0;
		/* Yii::$app->db->createCommand('SELECT sum(`sales_payment_amt`) as total_netbank_payment FROM `sales_payment` where sales_payment_mode ='." 'NETBN' ".' AND `sales_order_invoice_id`='.$soin)
        ->queryOne(); */			
        return $netbank_payment;	
	}
	
	function get_payment_and_mode($soin)
	{
		
		$where="`sales_order_invoice_id` ='".$soin."'";	
		
		/* $payment_and_mode=Yii::$app->db->createCommand('SELECT sales_payment_mode,sales_payment_amt FROM `sales_payment` where `sales_order_invoice_id`='.$soin)
        ->all(); */		

        $query = new \yii\db\Query();			
		$payment_and_mode=$query->select('sales_payment_mode,sales_payment_amt')
		->from('sales_payment')
		->where($where)
        ->all();				
        return $payment_and_mode;
	}
	
	function count_payment($soin)
	{
		$where="`sales_order_invoice_id` ='".$soin."'";	
		
		$query = new \yii\db\Query();			
		$row=$query->select('sales_order_invoice_id')
		->from('sales_payment')
		->where($where)
		->all();

        $command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total_pay = count($rows);		
		
		return $total_pay ;		
	}
	
	if(!empty($report))
	 {
		 $total_due=0;
		 $total_cash_sale=0;
		 //$total_sale=0;
		 $total_discount=0;
		 $total_advance=0;
		 $btotal_sale=0;
		 $total_payment=0;
		 $total_bank_sale=0;		 
				
	 foreach($report as $key=>$data)
	  {  $date=strtotime($data['sales_item_updated_on']);    
	  	  
		 $total_pay=count_payment($data['sales_invoice_id']);
		
		$payment_and_mode=get_payment_and_mode($data['sales_invoice_id']);
	  
	     $spayment=get_total_payment($data['sales_inid']);
		 $total_payment=$spayment['total_payment'];	
		 
		 $cash_payment=get_total_cashpayment($data['sales_inid']);
		 $total_cash_payment=$cash_payment['total_cash_payment'];
		 
		 $total_cash_sale=$total_cash_sale+$total_cash_payment;
		 
		 $cheqe_payment=get_total_cheqepayment($data['sales_inid']); 
		 $total_cheqe_payment=$cheqe_payment['total_cheqe_payment'];
		 
		 $netbank_payment=get_total_netbankpayment($data['sales_inid']);
		 $total_netbank_payment=$netbank_payment['total_netbank_payment'];
		 
		 $totalbank_per_transaction=$total_netbank_payment+$total_cheqe_payment;
		 
		 $total_bank_sale=$total_bank_sale+$totalbank_per_transaction;
			
		 $net_total = $data['sales_order_net_total'];
		 //$total_sale = $total_sale+$net_total;	//Total Sales	 

        // $total_sale = $data['total_sale'];
		 
		 $due=$data['sales_order_net_total']-$total_payment; // Sales Due		 
		 $total_due=$total_due+$due; // Total Sales Due
		 $total_discount=$total_discount+$data['sales_order_discount_amt']; // Total Discount
         $total_advance = $total_advance+$data['sales_order_advance'];// Total Advance	
		
	 ?>	 
	 <tr data-key="1"><td><?php echo $data['sales_order_no'];?></td>
	 <td><?php echo date('d-M,Y',$date);?></td>
	 <td><?php echo $data['customer_name'];?></td>	
	 <td><?php echo $data['item_desc'];?></td>
	 <td><?php echo $data['sales_item_qty'];?></td>	 
	 <td><?php echo $data['sales_item_discount_price_with_tax'];?></td>	 
	 <!--<td><?php echo $data['sales_order_transport_charge'];?></td>
     <td><?php echo $data['sales_order_discount_amt'];?></td> 	 
	 <td><?php echo $net_total;?></td>-->	
     <td><?php echo $total_payment=$data['sales_item_qty']*$data['sales_item_discount_price_with_tax'];?></td>
	 <!--<td><?php    
	 
		foreach($payment_and_mode as $key=>$payment){ 
	     if($payment['sales_payment_mode']=="CASH"){ echo $cash_mode=$payment['sales_payment_amt']; }  
	    }
	?></td>	
     <td><?php foreach($payment_and_mode as $key=>$payment){ if($payment['sales_payment_mode']=="CHEQE"){ echo $payment['sales_payment_amt'];} }?></td>	 
	 <td><?php echo $data['sales_order_advance'];?></td>
	 <td><?php echo $due;?></td>-->
	 <td><?php echo $data['branch_name']; ?></td>
	 </tr>	 	
	 <?php 	   
	 } ?> <?php }else{ 
	 ?>
	  <tr data-key="1"><td colspan="12" align="center">
	 <?php echo "No Record available";}  ?>
	 </td></tr>  
  </tbody></table>
</div>

	
	<?= LinkPager::widget(['pagination' => $pagination])?>	
	
	<?php
	foreach($total_sale as $sale){ $total_sale=$sale['total_sale']; }
	foreach($total_cash as $cash_data){ $total_cashpayment=$cash_data['total_cashpayment']; } 
	foreach($total_bank as $bank_data){ $total_bankpayment=$bank_data['total_bankpayment']; }
	foreach($total_discounts as $disc_data){ $total_discount=$disc_data['total_discount'];}
	foreach($total_expenditure as $exp_data){ $total_expenditure=$exp_data['total_expenditure'];}
	foreach($total_recovery as $rec_data){ $total_recovery=$rec_data['total_recovery'];}
	
	$due=$total_sale-($total_cashpayment+$total_bankpayment);
	$total_dues=$due; //-$total_discount;
	
	$total_cash_sales=$total_recovery+$total_cashpayment;
	?>

<table class="table table-striped table-bordered">
  <tr><td><b>DUE AMOUNT</b></td><td><?php echo $total_dues; //=$total_sale-$total_payment; ?></td>
  <td><b>SALES AMOUNT</b></td><td><?php echo $total_sale; ?></td></tr>
   <tr> <td><b>RECOVERY AMOUNT</b></td><td><?php echo $total_recovery; ?></td>
    <td><b>CASH SALES</b></td><td><?php echo $total_cashpayment; ?></td></tr>
   <tr><td><b>DISCOUNT AMOUNT</b></td><td><?php echo $total_discount; ?></td>
    <td><b>BANK SALES</b></td><td><?php echo $total_bankpayment; ?></td>  
   </tr>
   <tr><td><b>EXPENDITURE AMOUNT</b></td><td><?php echo $total_expenditure; ?></td>
   <td><b>TOTAL CASH AMOUNT</b></td><td><?php echo $total_cash_sales; ?></td>   
   </tr>
</table>



</div>
