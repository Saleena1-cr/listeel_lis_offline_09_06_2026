<?php
error_reporting(0);
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;

/* @var $this yii\web\View */
/* @var $searchModel app\models\StockreceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Branch Summary Sales';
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
		  
	   //var itemid= document.getElementById('itemlist').value;	
       var bid= document.getElementById('branch').value;	 	 
       window.location.href="<?php echo $host.$root;?>?r=reporting/default/branchsummerysales&action=fix&range="+v+"&branch="+bid;
	  }
	 if(action=="custom")
	  {
		 //var itemid= document.getElementById('itemlist').value;
		 var bid= document.getElementById('branch').value;	 
		 var endd= document.getElementById('endDate').value;
		 var endm= document.getElementById('endMonth').value;
		 var endy= document.getElementById('endYear').value;
		 
		 var startd= document.getElementById('startDate').value;
		 var startm= document.getElementById('startMonth').value;
		 var starty= document.getElementById('startYear').value;
		 
		 var end=endy+"-"+endm+"-"+endd;
		 var start=starty+"-"+startm+"-"+startd;
		 window.location.href="<?php echo $host.$root;?>?r=reporting/default/branchsummerysales&action=custom&startdate="+start+"&enddate="+end+"&branch="+bid; 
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

<div class="row" style="display:none;">  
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
<div class="row" style="display:none;"> 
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
 
<div class="stock-receipt-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <!--<?= Html::a('Create Stock Receipt', ['create'], ['class' => 'btn btn-success']) ?>-->
    </p>
    
	<div class="grid-view" id="w0"><div class="summary" style="margin-bottom:10px;">Total Branch: 
	
	<?php echo $total;  
	  if(isset($_GET['action']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
			$params="&startdate=".$stdate."&enddate=".$endate."&action=".$_GET['action']."&range=".$_GET['range']."&itemid=all&branch=".$_GET['branch'];
		}else{ $params=""; } 		
	?></b>
	<div style="float:right">
	<a href="<?php echo '?r=reporting/default/branchsummerysales'.$params.'&type=pdf';?>"><img src="../images/pdf.png
" width="25px;"/> PDF</a></div><div style="float:right;padding-right:10px;"><a href="<?php echo '?r=reporting/default/branchsummerysales'.$params.'&type=excel';?>"><img src="../images/excel.png
" width="25px;"/> Excel</a></div>
	</div> 
	
<table class="table table-striped table-bordered"><thead>
<tr>
<th width="25%"><a data-sort="stock_receipt_status" href="#">DATE</a></th>
<th><a data-sort="stock_receipt_id" href="#">BRANCH NAME</a></th>
<th><a data-sort="financial_year" href="#">DEBIT</a></th>
<th><a data-sort="stock_receipt_status" href="#">CREDIT</a></th>
<th><a data-sort="stock_receipt_status" href="#">BALANCE</a></th>
</tr>
</thead>
<tbody>

<?php    
  
	 if(!empty($report))
	 { 
        $balance=0;
		if($_GET['startdate']){
        $sdate=date('M d, Y',strtotime($_GET['startdate']));
		$ndate=date('M d, Y',strtotime($_GET['enddate'])); }else{
		$normal_sdate=date('M d, Y');
		$normal_ndate=date('M d, Y');	
		}
   $count=1;
	 foreach($report as $data)
	  {  ?>	 
	 <tr data-key="1">
	 <td><?php if($_GET['startdate']!=$old_date){echo $sdate." TO ".$ndate;}
	 if($_GET['startdate']=="" && $count==1){ echo $normal_sdate." TO ".$normal_ndate; }?></td>
	 <td><b><a href="<?php echo $host.$root."?r=reporting/default/salesorder".$params."&branch=".$data['id'];?>"  target="_blank" title="Click here for detail"><?php echo $data['branch_name'];?></a></b></td>
	 <td></td>
	 <?php if($data['total_sale']!=""){ ?><td><?php echo number_format($data['total_sale'],2);?></td><?php } else{ ?> <td style="color:red">No Sales</td> <?php }?>
	 <td><?php $balance=$balance+$data['total_sale']; echo number_format($balance,2);?></td>     	 
	 </tr>	 
	 <?php $old_date = $_GET['startdate'];  $count++; }
     }else{ 
	 ?>
	  <tr data-key="1"><td colspan="10" align="center">
	 <?php echo "No Record available";}  ?>
	 </td></tr>  
  </tbody></table>
</div>
	
	<?= LinkPager::widget(['pagination' => $pagination])?> 

</div>
