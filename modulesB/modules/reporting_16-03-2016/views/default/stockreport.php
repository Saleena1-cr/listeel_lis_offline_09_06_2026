<?php
error_reporting(0);
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;
use app\modules\setup\models\Item;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $searchModel app\models\StockreceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Stock Receipt and Delivery Reports';
$this->params['breadcrumbs'][] = $this->title;

$request = Yii::$app->request; 
$host=$request->hostInfo;
$root=$request->scriptUrl; 
?>

 <script type="text/javascript">
 
 function getrange(v)
  {	  	 
     var itemid= document.getElementById('itemlist').value;
	 window.location.href="<?php echo $host.$root;?>?r=reporting/default/stockreport&action=fix&range="+v+"&itemid="+itemid;	 
  }
  function getdata()
  {	
     var action=document.querySelector('input[name="range"]:checked').value;	 
     if(action=="fix")
	  {
		var v= document.getElementById('fix').value;
		var itemid= document.getElementById('itemlist').value;
	    window.location.href="<?php echo $host.$root;?>?r=reporting/default/stockreport&action=fix&range="+v+"&itemid="+itemid;		
	  }if(action=="custom")
	  { 
  
     var itemid= document.getElementById('itemlist').value;
  
	 var endd= document.getElementById('endDate').value;
	 var endm= document.getElementById('endMonth').value;
	 var endy= document.getElementById('endYear').value;
	 
	 var startd= document.getElementById('startDate').value;
	 var startm= document.getElementById('startMonth').value;
	 var starty= document.getElementById('startYear').value;
	 
	 var end=endy+"-"+endm+"-"+endd;
	 var start=starty+"-"+startm+"-"+startd;
	 window.location.href="<?php echo $host.$root;?>?r=reporting/default/stockreport&action=custom&startdate="+start+"&enddate="+end+"&itemid="+itemid;
	}
 }
 </script>
 
<div class="stock-receipt-index">
<h1><?= Html::encode($this->title) ?></h1>
 
<div class="row" style="padding-bottom:15px">       
<div class="col-sm-2">
 Item Description
</div>
 <div class="col-sm-2">
 <select id="itemlist" name="itemlist" class="form-control">
 
 <?php foreach($itemlist as $data) { ?>
 <option value="<?php echo $data['id'];?>" <?php if($_REQUEST['itemid']==$data['id']){?> selected <?php } ?>><?php echo $data['item_desc'];?></option>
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
 <option value="0">-- Select Range --</option>
 <option value="1" <?php if($_REQUEST['range']==1){?> selected <?php }elseif($_REQUEST['range']==""){ echo "selected";} ?>>Today</option>
 <option value="7" <?php if($_REQUEST['range']==7){?> selected <?php } ?>>Last 7 days</option>
 <option value="14" <?php if($_REQUEST['range']==14){?> selected <?php } ?>>Last 14 days</option>
 <option value="30" <?php if($_REQUEST['range']==30){?> selected <?php } ?>>Last 30 days</option>
 <option value="60" <?php if($_REQUEST['range']==60){?> selected <?php } ?>>Last two Months</option>
 <option value="365" <?php if($_REQUEST['range']==365){?> selected <?php }?>>This Year</option>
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
 
 $startdate=explode("-",$_GET['startdate']);
 $stdate=$startdate[2];
 $stmonth=$startdate[1];
 $styear=$startdate[0];
 
 $enddate=explode("-",$_GET['enddate']);
 $endate=$enddate[2];
 $enmonth=$enddate[1];
 $enyear=$enddate[0];
 
 $month=array("01"=>"January","02"=>"February","03"=>"March","04"=>"April","05"=>"May","06"=>"June","07"=>"July","08"=>"August","09"=>"September","10"=>"October","11"=>"November","12"=>"December");?>
 
 <div class="row"> 
 <div class="col-sm-1">
<select id="startDate" name="startDate" class="form-control">
  <?php for($i=1;$i<=31;$i++){?>
  <option value="<?php echo $i;?>" 
  <?php if($_GET['startdate']){ if($stdate==$i){ echo "selected";}}else if($curDate==$i){ echo "selected";}?>>
  <?php echo $i;?></option>
  <?php }?>
  </select>
</div>
<div class="col-sm-2">
<select id="startMonth" name="startMonth" class="form-control">
 <?php foreach($month as $key=>$value){?>
 <option value="<?php echo $key;?>" 
 <?php if($_GET['startdate']){if($stmonth==$key){ echo "selected";} }else if($curMonth==$value){ echo "selected";}?>><?php echo $value;?></option>
 <?php }?>
 </select>
</div>
<div class="col-sm-2">
<select id="startYear" name="startYear" class="form-control">
  <?php for($i=2006;$i<=$curYear;$i++){?>
  <option value="<?php echo $i;?>" 
  <?php if($_GET['startdate']){ if($styear==$i){ echo "selected";} }else if($curYear==$i){ echo "selected";}?>><?php echo $i;?></option>
  <?php }?>
  </select>
</div>
<div class="col-sm-1" style="text-align:center">To</div>
<div class="col-sm-1"> 
  <select id="endDate" name="endDate" class="form-control">
  <?php for($i=1;$i<=31;$i++){?>
  <option value="<?php echo $i;?>" 
  <?php if($_GET['enddate']){ if($endate==$i){ echo "selected";} }else if($curDate==$i){ echo "selected";}?>><?php echo $i;?></option>
  <?php }?>
  </select>
  </div> 
 <div class="col-sm-2"> 
 <select id="endMonth" name="endMonth" class="form-control">
 <?php foreach($month as $key=>$value){?>
 <option value="<?php echo $key;?>" 
 <?php if($_GET['enddate']){ if($enmonth==$key){ echo "selected";}}else if($curMonth==$value){ echo "selected";}?>><?php echo $value;?></option>
 <?php }?>
 </select>
 </div> 
 <div class="col-sm-2">  
  <select id="endYear" name="endYear" class="form-control">
  <?php for($i=2006;$i<=$curYear;$i++){?>
  <option value="<?php echo $i;?>" 
  <?php if($_GET['enddate']){ if($enyear==$i){ echo "selected";}}else if($curYear==$i){ echo "selected";}?>><?php echo $i;?></option>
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
    
	<div class="grid-view" id="w0">
	<div class="summary" style="margin-bottom:10px; float:left;width: 1120px"><b>Total Record: 
	<?php echo $total;
	  if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
			$date="&startdate=".$stdate."&enddate=".$endate."&action=".$_GET['action']."&itemid=".$_GET['itemid'];
		}else{ $date=""; }
     
	    if(isset($_GET['action']) && isset($_GET['range']))
		{
			$date="&action=".$_GET['action']."&range=".$_GET['range']."&itemid=".$_GET['itemid'];
		}
	 //Opening balance
	 $opbalance=0;
	 foreach($opening_balance as $data)
	  { 
	    
		if($data['Action']=="+")
		{
		  $opbalance=$opbalance+$data['quantity'];			
		}
		if($data['Action']=="-")
		{
		  $opbalance=$opbalance-$data['quantity'];			
		}	
	  }
	?></b>	
	<div style="float:right">
	<a href="<?php echo '?r=reporting/default/stockreportpdf'.$date;?>"><img src="../images/pdf.png
" width="25px;"/> PDF</a></div><div style="float:right;padding-right:10px;"><a href="<?php echo '?r=reporting/default/stockreportexcel'.$date;?>"><img src="../images/excel.png
" width="25px;"/> Excel</a></div>
<div style="float:right; margin:0px 300px 0px 0px;width: 202px"><b>Opening Balance:</b> <div style="margin-left:30px;float: right"><b><?php echo $opbalance;?></b></div></div>
	</div> 
	
<table class="table table-striped table-bordered"><thead>
<tr>
<th><a data-sort="stock_receipt_id" href="#">Item</a></th>
<th><a data-sort="stock_receipt_id" href="#">Quantity</a></th>
<th><a data-sort="stock_receipt_id" href="#">Action</a></th>
<th><a data-sort="stock_receipt_id" href="#">Receipt / Sales Order No</a></th>
<th><a data-sort="financial_year" href="#">Date</a></th>
<th><a data-sort="stock_receipt_status" href="#">Balance</a></th>
</tr>
</thead>
<tbody>

<?php 
     
	   /*  echo "<pre>";
	    print_r($report); exit();   */
	$opbalance=0;
	 foreach($opening_balance as $data)
	  { 
	    
		if($data['Action']=="+")
		{
		  $opbalance=$opbalance+$data['quantity'];			
		}
		if($data['Action']=="-")
		{
		  $opbalance=$opbalance-$data['quantity'];			
		}	
	  } //echo  $opbalance."</br>";
	
	$balance=0;
		
     if(!empty($report))
	 {
		
	 foreach($report as $data)
	  {   
	    if($data['Action']=="+")
		{
		  $balance=$balance+$data['quantity'];	   		
		}
		if($data['Action']=="-")
		{
		  $balance=$balance-$data['quantity'];			
		}
	  
	  ?>
	 
	 <tr data-key="1"><td><?php echo $data['item_desc'];?></td>
	  <td><?php echo $data['quantity'];?></td>
	 <td><?php echo $data['Action'];?></td>
	 <td><?php echo $data['number'];?></td>	 
	 <td><?php echo $data['date'];?></td>
	 <td><?php echo $balance;?></td>	
	 </tr>
	 
	 <?php } }else{ ?>
	  <tr data-key="1">
	  <td colspan="6" align="center">No Record Available</td>	 	
	 </tr>
	 <?php } ?>

  
  </tbody></table>
</div>
	
	<?= LinkPager::widget(['pagination' => $pagination]) ?>

</div>
