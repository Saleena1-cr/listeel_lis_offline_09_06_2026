<?php
error_reporting(0);
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;

/* @var $this yii\web\View */
/* @var $searchModel app\models\StockreceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Tax Reports';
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
     //alert(v);	   	
     window.location.href="<?php echo $host.$root;?>?r=reporting/default/saletax&action=fix&range="+v;	 
  }

  function getdata()
  {	  
	 var endd= document.getElementById('endDate').value;
	 var endm= document.getElementById('endMonth').value;
	 var endy= document.getElementById('endYear').value;
	 
	 var startd= document.getElementById('startDate').value;
	 var startm= document.getElementById('startMonth').value;
	 var starty= document.getElementById('startYear').value;
	 
	 var end=endy+"-"+endm+"-"+endd;
	 var start=starty+"-"+startm+"-"+startd;
	 window.location.href="<?php echo $host.$root;?>?r=reporting/default/saletax&startdate="+start+"&enddate="+end;
 }  
 </script>
 <h1><?= Html::encode($this->title) ?></h1>
<div class="stock-receipt-index">

<div class="row"> 
<div class="col-sm-2">
<div class="radio">
    <label>     
	 <input type="radio" name="gridRadios" id="gridRadios1" value="option1" checked> Fixed Range      
    </label>
  </div>
</div>


 <div class="col-sm-2">
 <select id="fix" name="fix" class="form-control" onchange="getrange(this.value);">
 <option value="0" >-- Select --</option>
 <option value="1" <?php if($_REQUEST['range']==1){?> selected <?php } ?>>Today</option>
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
	 <input type="radio" name="gridRadios" id="gridRadios1" value="option1"> Custom Range      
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
    
	<div class="grid-view" id="w0"><div class="summary" style="margin-bottom:10px;">Total Record: 
	<?php echo $total;  
	 if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
			$date="&startdate=".$stdate."&enddate=".$endate;
		}else{ $date=""; }
     
	    if(isset($_GET['action']) && isset($_GET['range']))
		{
			$date="&action=".$_GET['action']."&range=".$_GET['range'];
		}		
	?>
	<div style="float:right">
	<a href="<?php echo '?r=reporting/default/saletaxpdf'.$date;?>"><img src="../images/pdf.png
" width="25px;"/> PDF</a></div><div style="float:right;padding-right:10px;"><a href="<?php echo '?r=reporting/default/saletaxexcel'.$date;?>"><img src="../images/excel.png
" width="25px;"/> Excel</a></div>
	</div> 
	
<table class="table table-striped table-bordered"><thead>
<tr>
<th><a data-sort="stock_receipt_status" href="#">SALES ORDER NO.</a></th>
<th><a data-sort="stock_receipt_id" href="#">ITEM NAME</a></th>
<th><a data-sort="financial_year" href="#">TAX DESC</a></th>
<th><a data-sort="stock_receipt_status" href="#">TAX AMOUNT</a></th>
<th><a data-sort="stock_receipt_status" href="#">BRANCH NAME</a></th>
<th><a data-sort="stock_receipt_status" href="#">SALES ON</a></th>
</tr>
</thead>
<tbody>

<?php 
   
   //echo "<pre>";
   //print_r($total_tax); exit();

	if(!empty($report)) {
		foreach($report as $key => $data) { ?>	 
	<tr data-key="1">
		<td>
		<?php 
		echo $data['sales_order_no']. ' ' .$key;
		?>
		</td>
		<td><?php echo $data['item_desc'];?></td>
		<td><?php echo $data['tax_desc'];?></td>	 
		<td><?php echo $data['tax_amount'];?></td>	 
		<td><?php echo $data['branch_name'];?></td>
		<td><?php echo $data['sales_order_updated_on'];?></td>		 
	</tr>	 
	<?php }
		foreach($total_tax as $data){ 
			$total_tax=$data['total_tax'];
		}?>	 
    <tr data-key="1">	 
		<td colspan="3" align="right"><b><?php echo "TOTAL TAX (for selected date range)";?></b></td>	 
		<td colspan="3" align="left"><b><?php echo $total_tax;?></b></td>	 
		 
	</tr> 
	 
	<?php } else { 
	?>
	  <tr data-key="1"><td colspan="10" align="center">
	 <?php echo "No Record available";}  ?>
	 </td></tr>  
  </tbody></table>
</div>
	
	<?= LinkPager::widget(['pagination' => $pagination])?> 

</div>
