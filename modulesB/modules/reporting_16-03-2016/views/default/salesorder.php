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
<th><a data-sort="stock_receipt_status" href="#">PARTICULARS</a></th>
<th><a data-sort="stock_receipt_status" href="#">QUANTITY</a></th>
<th><a data-sort="stock_receipt_status" href="#">RATE</a></th>
<th><a data-sort="stock_receipt_status" href="#">AMOUNT</a></th>
<th><a data-sort="stock_receipt_status" href="#">DISCOUNT</a></th>
<th><a data-sort="stock_receipt_status" href="#">PAYMENT AMOUNT</a></th>
<th><a data-sort="stock_receipt_status" href="#">PAYMENT MODE</a></th>
<th><a data-sort="stock_receipt_status" href="#">ADVANCE</a></th>
<th><a data-sort="stock_receipt_status" href="#">DUE</a></th>
<th><a data-sort="stock_receipt_status" href="#">Branch</a></th>
</tr>
</thead>
<tbody>

<?php 
     
    function getdue($soin) // Get sales payment amount and mode
	{ 
	    $query = new \yii\db\Query();
		$spayment=$query->select('`sales_payment_amt`,`sales_payment_mode`')
		->FROM('`sales_payment`')
		->where("`sales_order_invoice_id`=".$soin." GROUP BY sales_order_invoice_id")
		->orderby('`id` desc')
		->limit(1)
		->all(); 		
      return $spayment;		
	 } 
	
	 if(!empty($report))
	 {
		 $total_due=0;
		 $total_cash_sale=0;
		 $total_sale=0;
		 $total_discount=0;
		 $total_advance=0;
		 $btotal_sale=0;
		 $total_payment=0;
		 $total_bank_sale=0;
		 
	 foreach($report as $data)
	  {  $date=strtotime($data['sales_order_updated_on']);         
	     $spayment=getdue($data['sales_inid']);
		 foreach($spayment as $duedata)
		 { 
			$payment=$duedata['sales_payment_amt'];
			$paymentmode=$duedata['sales_payment_mode'];
			if($paymentmode=="CASH")
			 { $total_cash_sale=$total_cash_sale+$payment;} // Total Cash sales
			 if($paymentmode=="BANK")
			 { $total_bank_sale=$total_bank_sale+$payment;} // Total Bank sales
	     }
	     $net_total=$data['sales_item_qty']*$data['sales_item_discount_price_with_tax'];
		 
		 $total_sale=$total_sale+$net_total;		 
		 //$total_sale=$total_sale+$data['sales_order_net_total']; //Total Sales
		 $due=$data['sales_order_net_total']-$payment; // Sales Due		 
		 $total_due=$total_due+$due; // Total Sales Due
		 $total_discount=$total_discount+$data['sales_order_discount_amt']; // Total Discount
         $total_advance = $total_advance+$data['sales_order_advance'];// Total Advance	

		 $total_payment=$total_payment+$payment;		
	 ?>	 
	 <tr data-key="1"><td><?php echo $data['sales_order_no'];?></td>
	 <td><?php echo date('d-M,Y',$date);?></td>
	 <td><?php echo $data['customer_name'];?></td>
	 <td><?php echo $data['item_desc'];?></td>
	 <td><?php echo $data['sales_item_qty'];?></td>	 
	 <td><?php echo $data['sales_item_discount_price_with_tax'];?></td>
	 <td><?php echo $net_total;?></td>
	 <td><?php echo $data['sales_order_discount_amt'];?></td> 
     <td><?php echo $payment;?></td>	 
	 <td><?php echo $paymentmode;?></td>	  
	 <td><?php echo $data['sales_order_advance'];?></td>
	 <td><?php echo $due;?></td>
	 <td><?php echo $data['branch_name'];?></td>
	 </tr>	 	
	 <?php 	   
	 }?> <?php }else{ 
	 ?>
	  <tr data-key="1"><td colspan="12" align="center">
	 <?php echo "No Record available";}  ?>
	 </td></tr>  
  </tbody></table>
</div>
	
	<?= LinkPager::widget(['pagination' => $pagination])?>	
	
 <table class="table table-striped table-bordered">
  <tr><td><b>DUE</b></td><td><?php echo $total_due=$total_sale-$total_payment; ?></td>
  <td><b>TOTAL SALES</b></td><td><?php echo $total_sale;?></td></tr>
   <tr><td><b>CASH SALES</b></td><td><?php echo $total_cash_sale; ?></td>
   <td><b>BANK</b></td><td><?php echo $total_bank_sale; ?></td></tr>
   <tr><td><b>ADVANCE</b></td><td><?php echo $total_advance; ?></td>
   <td><b>DISCOUNT</b></td><td><?php echo $total_discount; ?></td>   
   </tr>
</table>

</div>
