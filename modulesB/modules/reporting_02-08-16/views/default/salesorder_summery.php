<?php
error_reporting(0);
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;   
/* @var $this yii\web\View */
/* @var $searchModel app\models\StockreceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Sales Order Summery Reports';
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
     window.location.href="<?php echo $host.$root;?>?r=reporting/default/sordersummery&action=fix&range="+v+"&itemid="+itemid+"&branch="+bid;
  }

  function getdata()
  {	
    var action=document.querySelector('input[name="range"]:checked').value;	 
     if(action=="fix")
	  {
		var v= document.getElementById('fix').value;	 	  
		  
	   var itemid= document.getElementById('itemlist').value;	
       var bid= document.getElementById('branch').value;	 	 
       window.location.href="<?php echo $host.$root;?>?r=reporting/default/sordersummery&action=fix&range="+v+"&branch="+bid;
	  }
	 if(action=="custom")
	  {
		
		 var bid= document.getElementById('branch').value;	 
		 var endd= document.getElementById('endDate').value;
		 var endm= document.getElementById('endMonth').value;
		 var endy= document.getElementById('endYear').value;
		 
		 var startd= document.getElementById('startDate').value;
		 var startm= document.getElementById('startMonth').value;
		 var starty= document.getElementById('startYear').value;
		 
		 var end=endy+"-"+endm+"-"+endd;
		 var start=starty+"-"+startm+"-"+startd;
		 window.location.href="<?php echo $host.$root;?>?r=reporting/default/sordersummery&action=custom&startdate="+start+"&enddate="+end+"&branch="+bid; 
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
 
 
 </div> 

<div class="row">  
<div class="col-sm-2">
<div class="radio">
    <label>     
	 <input type="radio" name="range" id="frange" value="fix" <?php if($_REQUEST['action']=="fix"){?> checked <?php }?>> Fixed Range      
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
	 <input type="radio" name="range" id="crange" value="custom" <?php if($_REQUEST['action']=="custom"){?> checked <?php }else{ echo "checked";}?>> Custom Range      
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
	 if(isset($_GET['action']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
			$params="&startdate=".$stdate."&enddate=".$endate."&action=".$_GET['action']."&range=".$_GET['range']."&itemid=".$_GET['itemid']."&branch=".$_GET['branch'];
		}else{ $params=""; }
     
	   /*  if(isset($_GET['action']) && isset($_GET['range']))
		{
			$params="&action=".$_GET['action']."&range=".$_GET['range']."&itemid=".$_GET['itemid']."&branch=".$_GET['branch'];
		} */
		
	?></b>
	<div class="container" style="float:right;width: 126px">  
  <a href="<?php echo $host.$root."?r=reporting/default/salesorder".$params;?>" class="btn btn-primary" role="button" target="_blank">Detail Reports</a>
</div>
	<div style="float:right">
	<a href="<?php echo '?r=reporting/default/sordersummery'.$params.'&type=pdf';?>"><img src="../images/pdf.png
" width="25px;"/> PDF</a></div><div style="float:right;padding-right:10px;"><a href="<?php echo '?r=reporting/default/sordersummery'.$params.'&type=excel';?>"><img src="../images/excel.png
" width="25px;"/> Excel</a></div>
	</div> 
	
<table class="table table-striped table-bordered"><thead>
<tr>
<th><a data-sort="stock_receipt_id" href="#">SALES ORDER NO.</a></th>
<th><a data-sort="financial_year" href="#">DATE</a></th>
<th><a data-sort="stock_receipt_status" href="#">DEBIT</a></th>
<th><a data-sort="stock_receipt_status" href="#">CREDIT</a></th>
<th><a data-sort="stock_receipt_status" href="#">BRANCH</a></th>
</tr>
</thead>
<tbody>

<?php 	
//echo "<pre>";
//print_r($report);

   if(!empty($report))
	{	 
			$old_branch = "";	
			$old_so="";
			$old_date="";
	 		
	   foreach($report as $key=>$data)
	    {  
	     $date=strtotime($data['sales_item_updated_on']); 
         $odate=date('d-M,Y',$date);
         $n_branch=$data['branch_name'];		 
	   
			 ?>	 
			 <tr data-key="1"><td ><?php if($old_so != $data['sales_order_no']){ echo $data['sales_order_no'];} ?></td>
			 <td ><?php if($old_date!=$odate) echo $odate=date('d-M,Y',$date);?></td>
			 <td><?php //echo $data['customer_name'];?></td>	
			 <td><?php echo number_format($data['total_amount'],2);?></td>
             <td><?php if($n_branch!=$old_branch) {echo $data['branch_name'];}?></td>			 
			 </tr>	 	
			 <?php 	$old_branch = $data['branch_name']; 
					$old_so = $data['sales_order_no']; 
					$old_date = $odate; 
	    } 
	}else{ 
	 ?>
	  <tr data-key="1"><td colspan="12" align="center">
	 <?php echo "No Record available";}  ?>
	 </td></tr>  
  </tbody></table>
</div>
	
	<?= LinkPager::widget(['pagination' => $pagination])?>	
	
	<?php
	
 	  $total_sales=0;
	 
	  foreach($total_amount as $data)
	  { $total_sales=$total_sales+$data['total_amount']; }	
		
	?>	
	
<table class="table table-striped table-bordered">
  <tr><td colspan="3" width="17%"></td>
  <td width="5%"><b>TOTAL SALES AMOUNT</b></td><td width="14%"><b><?php echo number_format($total_sales,2); ?></b></td></tr>
   
</table>
</div>
