<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;

/* @var $this yii\web\View */
/* @var $searchModel app\models\StockreceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Stock Delivery Reports';
$this->params['breadcrumbs'][] = $this->title;

$request = Yii::$app->request; 
 $host=$request->hostInfo;
 $root=$request->scriptUrl; 
?>

 <script type="text/javascript">
  function getdata()
  {	  
	 var itemid= document.getElementById('itemlist').value;
	 var branchcode= document.getElementById('branchlist').value;
	 var warecode= document.getElementById('warelist').value;
	 
	 var endd= document.getElementById('endDate').value;
	 var endm= document.getElementById('endMonth').value;
	 var endy= document.getElementById('endYear').value;
	 
	 var startd= document.getElementById('startDate').value;
	 var startm= document.getElementById('startMonth').value;
	 var starty= document.getElementById('startYear').value;
	 
	 var end=endy+"-"+endm+"-"+endd;
	 var start=starty+"-"+startm+"-"+startd;
	 window.location.href="<?php echo $host.$root;?>?r=reporting/default/stockdelivery&startdate="+start+"&enddate="+end+"&itemid="+itemid+'&branchcode='+branchcode+'&warecode='+warecode;
 }
 </script>
 
<div class="stock-receipt-index">

<h1><?= Html::encode($this->title) ?></h1>

<div class="row" style="padding-bottom:15px">       
<div class="col-sm-2">
 Item Code
</div>
 <div class="col-sm-2">
 <select id="itemlist" name="itemlist" class="form-control">
 
 <?php foreach($itemlist as $data) { ?>
 <option value="<?php echo $data['id'];?>" <?php if($_REQUEST['itemid']==$data['id']){?> selected <?php } ?>><?php echo $data['item_code'];?></option>
 <?php }?>
 </select>
 </div>
 <div class="col-sm-2">
 Branch Name
</div>
 <div class="col-sm-2">
 <select id="branchlist" name="branchlist" class="form-control">
 
 <?php 
 print_r($branchlist);
 foreach($branchlist as $data) { ?>
 <option value="<?php echo $data['branch_code'];?>" <?php if($_REQUEST['branchcode']==$data['branch_code']){?> selected <?php } ?>><?php echo $data['branch_name'];?></option>
 <?php }?>
 </select>
 </div>
 <div class="col-sm-2">
 Warehouse Name
</div>
 <div class="col-sm-2">
 <select id="warelist" name="warelist" class="form-control">
 
 <?php foreach($warelist as $data) { ?>
 <option value="<?php echo $data['warehouse_code'];?>" <?php if($_REQUEST['warecode']==$data['warehouse_code']){?> selected <?php } ?>><?php echo $data['warehouse_name'];?></option>
 <?php }?>
 </select>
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
			$date="&startdate=".$stdate."&enddate=".$endate."&itemid=".$_GET['itemid']."&branchcode=".$_GET['branchcode']."&warecode=".$_GET['warecode'];
		}else{ $date=""; }	
	?>
	<div style="float:right">
	<a href="<?php echo '?r=reporting/default/stockdeliverypdf'.$date;?>"><img src="../images/pdf.png
" width="25px;"/> PDF</a></div><div style="float:right;padding-right:10px;"><a href="<?php echo '?r=reporting/default/stockdeliveryexcel'.$date;?>"><img src="../images/excel.png
" width="25px;"/> Excel</a></div>
	</div> 
	
<table id="report-table" class="table table-striped table-bordered"><thead>
<tr>
<th><a data-sort="stock_receipt_id" href="#">Order No.</a></th>
<th><a data-sort="stock_receipt_status" href="#">Delivery Date</a></th>
<th><a data-sort="financial_year" href="#">Item Name</a></th><th><a data-sort="stock_receipt_status" href="#">Item Quantity</a></th>
<th><a data-sort="stock_receipt_status" href="#">Price</a></th>
<th><a data-sort="stock_receipt_id" href="#">Customer</a></th>
<th><a data-sort="stock_receipt_id" href="#">Truck No.</a></th>
<th><a data-sort="stock_receipt_status" href="#">Branch</a></th>
<th><a data-sort="stock_receipt_status" href="#">Warehouse</a></th>



</tr>
</thead>
<tbody>

<?php 
		 
	 foreach($report as $data)
	  { ?>
	 
	 <tr data-key="1">
	 <td><?php echo $data['sales_order_no'];?></td>	 
	 <td><?php echo $data['stock_delivery_updated_on'];?></td>
	 <td><?php echo $data['item_desc'];?></td>
	 <td><?php echo $data['sales_item_qty'];?></td>
	 <td><?php echo $data['sales_item_price_with_tax'];?></td>
     <td><?php echo $data['customer_name'];?></td>
	 <td><?php echo $data['delivery_truck_no'];?></td>	 
	 <td><?php echo $data['branch_name'];?></td>
	 <td><?php echo $data['warehouse_name'];?></td>	
	 </tr>
	 
  <?php } ?>
  
  </tbody></table>
</div>
	
	<?= LinkPager::widget(['pagination' => $pagination]) ?>

</div>


<?php
$this->registerJs(<<<JS
$("#report-table").DataTable({
	"paging": false,
	"order": []
});
JS
);
