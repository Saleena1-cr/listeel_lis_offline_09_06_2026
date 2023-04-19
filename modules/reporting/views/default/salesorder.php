<?php
error_reporting(0);
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\LinkPager;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\modules\sales\models\SalesClosingDenomination;

$this->title = 'Sales Order Detailed Reports';
$this->params['breadcrumbs'][] = $this->title;

$request = Yii::$app->request; 

$host=$request->hostInfo;
$root=$request->scriptUrl;

$customer_list = ArrayHelper::map(Yii::$app->db->createCommand("SELECT DISTINCT customer_name FROM daily_sales_report_detail")->queryAll(), 'customer_name', 'customer_name');
$cust_name = isset($_GET['cust_name']) ? $_GET['cust_name'] : null;

$user_list = ArrayHelper::map(Yii::$app->db->createCommand("SELECT username FROM user")->queryAll(), 'username', 'username');
$updated_by = isset($_GET['updated_by']) ? $_GET['updated_by'] : null;

$user_branch = Yii::$app->db->createCommand("SELECT branch_id FROM user_branch WHERE user_id=" . Yii::$app->user->id)->queryOne();
if ($user_branch) $cash_closed = SalesClosingDenomination::find()->where(['closing_date' => date('Y-m-d'), 'branch_id' => $user_branch['branch_id']])->exists();
else $cash_closed = false;

?>
<script type="text/javascript">

  function getrange(v)
  {	  	 
     var itemid= document.getElementById('itemlist').value;	
     var bid= document.getElementById('branch').value;	 	 
     var cust_name= document.getElementById('cust_name').value;
     var updated_by= document.getElementById('updated_by').value;
     window.location.href="<?php echo $host.$root;?>?r=reporting/default/salesorder&action=fix&range="+v+"&itemid="+itemid+"&branch="+bid+"&cust_name="+cust_name+"&updated_by="+updated_by;
  }

  function getdata()
  {	 
    var action=document.querySelector('input[name="range"]:checked').value;	 
     if(action=="fix")
	  {
		var v= document.getElementById('fix').value;
		  
	   var itemid= document.getElementById('itemlist').value
       var bid= document.getElementById('branch').value;
       var cust_name= document.getElementById('cust_name').value;
       var updated_by= document.getElementById('updated_by').value;
       window.location.href="<?php echo $host.$root;?>?r=reporting/default/salesorder&action=fix&range="+v+"&itemid="+itemid+"&branch="+bid+"&cust_name="+cust_name+"&updated_by="+updated_by;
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

		 var cust_name= document.getElementById('cust_name').value;
		 var updated_by= document.getElementById('updated_by').value;
		 
		 var end=endy+"-"+endm+"-"+endd;
		 var start=starty+"-"+startm+"-"+startd;
		 window.location.href="<?php echo $host.$root;?>?r=reporting/default/salesorder&action=custom&startdate="+start+"&enddate="+end+"&itemid="+itemid+"&branch="+bid+"&cust_name="+cust_name+"&updated_by="+updated_by; 
	  }
  }  
 </script>
 <h1><?= Html::encode($this->title) ?></h1>
 
<div class="stock-receipt-index">

<div class="row" style="padding-bottom:15px">

 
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
 <div class="col-sm-2" style="display:none;">
 Item Description
</div>
 <div class="col-sm-2" style="display:none;">
 <select id="itemlist" name="itemlist" class="form-control">
 <option value="all" <?php if($_REQUEST['itemid']==$data['id']){?> selected <?php }else{ echo "selected";} ?>>All</option>
 <?php foreach($itemlist as $data) { ?>
 <option value="<?php echo $data['id'];?>" <?php if($_REQUEST['itemid']==$data['id']){?> selected <?php } ?>><?php echo $data['item_code'];?></option>
 <?php }?>
 </select>
 </div>
 <div class="col-sm-2">Customer Name</div>
	 <div class="col-sm-3">
	 	<?= Select2::widget([
		    'name' => 'cust_name',
		    'value' => $cust_name,
		    'data' => $customer_list,
		    'options' => ['id'=>'cust_name', 'placeholder' => 'Filter By Customer'],
		    'pluginOptions' => ['allowClear'=>true]
		]); ?>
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
 <div class="col-sm-2">
 	Updated By
 </div>
 <div class="col-sm-3">
 	<?= Select2::widget([
	    'name' => 'updated_by',
	    'value' => $updated_by,
	    'data' => $user_list,
	    'options' => ['id'=>'updated_by', 'placeholder' => 'Filter Updated By'],
	    'pluginOptions' => ['allowClear'=>true]
	]); ?>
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
 $curMonth=isset($_GET['startdate']) ? date('F', strtotime($_GET['startdate'])) : date('F');
 $curDate= isset($_GET['startdate']) ? date('d', strtotime($_GET['startdate'])) : date('d');
 $curYear=isset($_GET['startdate']) ? date('Y', strtotime($_GET['startdate'])) : date('Y');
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
<?php
$curMonth=isset($_GET['enddate']) ? date('F', strtotime($_GET['enddate'])) : date('F');
$curDate= isset($_GET['enddate']) ? date('d', strtotime($_GET['enddate'])) : date('d');
$curYear=isset($_GET['enddate']) ? date('Y', strtotime($_GET['enddate'])) : date('Y');
?>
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
	 if(isset($_GET['action']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
			$params="&startdate=".$stdate."&enddate=".$endate."&action=".$_GET['action']."&range=".$_GET['range']."&itemid=".$_GET['itemid']."&branch=".$_GET['branch']."&cust_name=".$_GET['cust_name']."&updated_by=".$_GET['updated_by'];
		}else{ $params=""; }
     
	    /* if(isset($_GET['action']) && isset($_GET['range']))
		{
			$params="&action=".$_GET['action']."&range=".$_GET['range']."&itemid=".$_GET['itemid']."&branch=".$_GET['branch'];
		}	 */	
	?></b>
	<div class="container" style="float:right;width: 126px">  
  <!--<a href="<?php echo $host.$root.'?r=reporting/default/sordersummery'.$params?>" class="btn btn-primary" role="button" target="_blank">Summery Report</a>-->
</div>
<div style="float:right">
	<?php if ($cash_closed || Yii::$app->user->can('admin')) { ?>
			<a href="<?php echo '?r=reporting/default/salesorderpdf'.$params;?>"><img src="../images/pdf.png
		" width="25px;"/> PDF</a></div><div style="float:right;padding-right:10px;"><a href="<?php echo '?r=reporting/default/salesorderexcel'.$params;?>"><img src="../images/excel.png
		" width="25px;"/> Excel</a></div>
	<?php } else {
		echo '<b class="text-danger">Create <a href="#cash_table">"Cash Closing"</a> for today to export to excel/pdf</b>';
	} ?>
</div>

<table id="report-table" class="table table-striped table-bordered"><thead>
<tr>
<th><a data-sort="stock_receipt_id" href="#">CHALLAN</a></th>
<th><a data-sort="financial_year" href="#">DATE</a></th>
<th><a data-sort="stock_receipt_status" href="#">TO</a></th>
<th><a data-sort="stock_receipt_status" href="#">PARTICULAR</a></th>
<th><a data-sort="stock_receipt_status" href="#">QUANTITY</a></th>
<th><a data-sort="stock_receipt_status" href="#">RATE</a></th>
<th><a data-sort="stock_receipt_status" href="#">AMOUNT</a></th>
<th><a data-sort="stock_receipt_status" href="#">BRANCH</a></th>
</tr>
</thead>
<tbody>

<?php 	

   if(!empty($report))
	{	 
			$old_branch = "";	
			$old_so="";
			$old_date="";
	 		
	   foreach($report as $key=>$data)
	    {  
	     $date=strtotime($data['sales_item_updated_on']); 
         $odate=date('d-M,Y',$date);	  
	   
			 ?>	 
			 <tr data-key="1"><td ><?php if($old_so != $data['sales_order_no']){ echo $data['sales_order_no'];} else echo'<div class="hidden">'.$old_so.'</div>'; // to enable datatable sorting} ?></td>
			 <td ><?php if($old_date!=$odate) echo $odate=date('d-M,Y',$date); else echo'<div class="hidden">'.$old_date.'</div>'; // to enable datatable sorting};?></td>
			 <td><?php echo $data['customer_name'];?></td>	
			 <td><?php echo $data['item_desc'];?></td>
			 <td><?php echo $data['sales_item_qty'];?></td>	 
			 <td><?php echo $data['sales_item_discount_price_with_tax'];?></td>	 	
			 <td><?php echo $total_payment=$data['sales_item_qty']*$data['sales_item_discount_price_with_tax'];?></td>	
			 <td><?php if($old_branch!=$data['branch_name']) echo $data['branch_name']; else echo'<div class="hidden">'.$old_branch.'</div>'; // to enable datatable sorting}; ?></td>
			 </tr>
			 <?php 	$old_branch = $data['branch_name']; 
					$old_so = $data['sales_order_no']; 
					$old_date = $odate; 
	    } 
	} ?>
	 </td></tr>  
  </tbody></table>
</div>
	
	<?= LinkPager::widget(['pagination' => $pagination])?>	
	
	<?php
	
	 //echo "<pre>";
	 //print_r($total_cash); //exit();
	 
	 $total_cashpayment=0;
	
	foreach($total_sale as $sale){ $total_sale=$sale['total_sale']; }
	foreach($total_cash_sale as $cash_data){ $total_cashpayment=$cash_data['total_cash_sale'];} 
	foreach($total_bank_sale as $bank_data){ $total_bankpayment=$bank_data['total_bank_sale']; }
	foreach($total_discounts as $disc_data){ $total_discount=$disc_data['total_discount'];}
	foreach($total_expenditure as $exp_data){ $total_expenditure=$exp_data['total_expenditure'];}
	foreach($total_recovery as $rec_data){ $total_recovery=$rec_data['total_recovery'];}

	foreach($total_cash_recovery as $rec_data){ $total_cash_recovery=$rec_data['total_cash_recovery'];}

	foreach($total_bank_recovery as $rec_data){ $total_bank_recovery=$rec_data['total_bank_recovery'];}

	foreach($total_depo as $deposite_data){ $total_deposite=$deposite_data['total_deposite'];}

	foreach($total_transport as $transport){ $total_transport=$transport['total_transport'];}

	foreach($cash_depo as $deposite_data){ $total_cash_deposite=$deposite_data['cash_deposite'];}
	foreach($bank_depo as $deposite_data){ $total_bank_deposite=$deposite_data['bank_deposite'];}
	
	foreach($branch_cash_transfer as $transfer_data){ $total_transfer=$transfer_data['branch_cash_transfer'];}
	foreach($branch_cash_receive as $receive_data){ $total_receive=$receive_data['branch_cash_receive'];}	
	/*$due=$total_sale-($total_cashpayment+$total_bankpayment);
	
	branch_cash_receive
	if($due>$total_discount){
		$total_dues=$due-$total_discount;		
	}else{ $total_dues=$due+$total_discount; }
	if($total_dues<=0)
	{
		$total_dues=0;
		
	}	*/
	//$total_cash_sales=($total_recovery+$total_cashpayment)-$total_expenditure;

	$total_cash_sales=($total_bankpayment+$total_cashpayment);
	/*echo "<pre>";
	print_r($total_cash_recovery);
	echo "<br>";
	print_r($total_bank_recovery);
	die();*/

	?>	
	<?php if ($_REQUEST['action']=="custom") { ?>
		<p class="text-right">
			<?= Html::button('Create Cash Closing', ['url' => Url::to(['/sales/sales-closing-denomination/create']), 'class' => 'btn btn-success customOpenModal', 'size' => 'modal-lg', 'header' => 'Cash Closing']) ?>
		</p>
	<?php } else { ?>
		<div class="text-right"><b class="text-danger">Filter by custom date to create Cash Closing</b></div>
		<div class="text-right"><?= Html::button('Create Cash Closing', ['class' => 'btn btn-success disabled']) ?></div>
		<br>
	<?php } ?>

	<table id="cash_table" class="table table-striped table-bordered">
		<tr>
			<td rowspan="2"><b>TOTAL SALES AMOUNT</b></td><td rowspan="2"><?php echo number_format($total_sale+$total_transport,2); ?></td>
			<td><b><a href="<?php echo $host.$root."?r=reporting/default/cashsales/".$params; ?>" target="_blank" title="Click here for detail"><i class="fa fa-bars" aria-hidden="true"></i>
		CASH SALES</a></b></td><td><?php echo number_format($total_cashpayment,2); ?>
			</td>
		</tr>
		<tr>
			
			<td ><b><a href="<?php echo $host.$root."?r=reporting/default/banksales/".$params; ?>" target="_blank" title="Click here for detail">BANK SALES</a></b></td><td><?php echo number_format($total_bankpayment,2); ?>    		
			</td>
		</tr>
		<tr>
			<td><b><a href="<?php echo $host.$root."?r=reporting/default/discount/".$params; ?>" target="_blank" title="Click here for detail">DISCOUNT AMOUNT</a></b></td><td><?php echo number_format($total_discount,2); ?>  	 	
			</td>
			<td><b><a href="<?php echo $host.$root."?r=reporting/default/duedetails/".$params; ?>" target="_blank" title="Click here for detail">DUE AMOUNT</a></b></td><td><?php echo number_format($due,2); //=$total_sale-$total_payment; ?></td>
		</tr>
		<tr>
			<td><b>TOTAL ADVANCE AMOUNT</b></td><td><?php echo number_format(($advance),2); ?></td>
			<!--td><b>CASH ADVANCE AMOUNT</b></td><td><?php echo number_format(($advance),2); ?></td-->
		</tr>
		<!--tr>
			<td><b>BANK ADVANCE AMOUNT</b></td><td><?php echo number_format(($advance),2); ?></td>
		</tr-->
		<tr> 
			<td rowspan="2"><b><a href="<?php echo $host.$root."?r=reporting/default/recovery&startdate=".$_GET['startdate']."&enddate=".$_GET['enddate']."&branch=".$_GET['branch']."&cust_name=".$_GET['cust_name']."&updated_by=".$_GET['updated_by']; ?>" target="_blank" title="Click here for detail">TOTAL RECOVERY AMOUNT</a></b></td><td rowspan="2"><?php echo number_format($total_recovery,2); ?></td>
			<td><b>CASH RECOVERY AMOUNT</b></td><td><?php echo number_format($total_cash_recovery,2); ?></td>
		</tr>
		<tr> 
			<td><b>BANK RECOVERY AMOUNT</b></td><td><?php echo number_format($total_bank_recovery,2); ?></td>
		</tr>
		<tr>
			<td ><b><a href="<?php echo $host.$root."?r=reporting/default/expenditure&startdate=".$_GET['startdate']."&enddate=".$_GET['enddate']."&branch=".$_GET['branch']."&cust_name=".$_GET['cust_name']."&updated_by=".$_GET['updated_by']; ?>" target="_blank" title="Click here for detail">EXPENDITURE AMOUNT</a></b></td><td><?php echo number_format($total_expenditure,2); ?></td>
		</tr>
		<tr>
			<td rowspan="2"><b>TOTAL DEPOSITE AMOUNT</b></td><td rowspan="2"><?php  echo number_format($total_cash_deposite+$total_bank_deposite,2); ?></td>
			<td><b>CASH DEPOSITE AMOUNT</b></td><td><?php  echo number_format($total_cash_deposite,2); ?></td>
		</tr>
		<tr>
			<td><b>BANK DEPOSITE AMOUNT</b></td><td><?php  echo number_format($total_bank_deposite,2); ?></td>
		</tr>
		<tr>
			<td><b>BRANCH CASH TRANSFER</b></td><td><?php  echo number_format($total_transfer,2); ?></td>
			<td><b>BRANCH CASH RECEIVED</b></td><td><?php  echo number_format($total_receive,2); ?></td>
			
		</tr>
		<tr>
			<td><b>TOTAL BANK BALANCE</b></td><td><?php echo number_format(($total_b=($total_bank_recovery+$total_bankpayment-$total_bank_deposite)),2); ?></td>
			<td ><b>TOTAL CASH BALANCE</b></td><td id="cash_balance"><?php echo number_format(($total_c=($total_cash_recovery+$total_cashpayment-$total_cash_deposite-$total_expenditure+$total_receive-$total_transfer)),2); ?></td>
		</tr>
	</table>
</div>

<?php
$url = urlencode(Yii::$app->request->url . '#cash_table');
$this->registerJs(<<<JS
$("#report-table").DataTable({
	"paging": false,
	"order": []
});

$('.customOpenModal').click(function(){
	const cash_balance = $("#cash_balance").text();
	const url = '$url';
	$('#modal_custom').modal('show').find('#modalContent').load($(this).attr('url') + '&cash_balance=' + cash_balance + '&url=' + url);
	$('#modal_custom').find('.modal-header > h3').text($(this).attr('header')).end();
	$('#modal_custom').children('div').addClass($(this).attr('size'));
	return false;
});
JS
);
