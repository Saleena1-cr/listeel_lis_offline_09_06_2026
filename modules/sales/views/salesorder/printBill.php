<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use app\modules\sales\models\Salesorder;
use app\modules\sales\models\Branch;
use app\modules\sales\models\Salesorderinvoice;
use app\modules\sales\models\Salespayment;
use app\modules\sales\models\SalespaymentSearch;
use app\modules\sales\models\Salesitem;
use app\modules\sales\models\SalesitemSearch;
use app\modules\sales\models\Itemtype;
use app\modules\sales\models\Itemtax;
use app\modules\sales\models\Tax;
use app\modules\sales\models\Customer;
use yii\bootstrap\Modal;
use yii\grid\GridView;


/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesorder */

if($model->sales_order_status=="RSV")
	$status = "Reserve";
else 
	$status = "Sales";
	
$customer=Customer::findOne($model->customer_id);
?>
<script type="text/javascript">
	function change_show_hide(c) {
		document.getElementById("warehouse_page_break").style.display='none';
		document.getElementById("gatepass_page_break").style.display='none';
	
		if(document.getElementById("warehouse_check").checked == true) {
			document.getElementById("warehouse_div").style.display='block';
		} else {
			document.getElementById("warehouse_div").style.display='none';
		}

		if(document.getElementById("gatepass_check").checked == true) {
			document.getElementById("gatepass_div").style.display='block';
		} else {
			document.getElementById("gatepass_div").style.display='none';
		}

		if(document.getElementById("warehouse_check").checked == true && document.getElementById("gatepass_check").checked == true) {
			document.getElementById("gatepass_page_break").style.display='block';
		}
	}
	
	function print_bills() {
		document.getElementById("only_show").style.display='none';
		window.print();
		document.getElementById("only_show").style.display='block';
	}
</script>

<div id="only_show">
	<table>
		<tr>
			<td><input name="Button1" type="button" value="Print" onclick="print_bills()" /></td>
			
			<td style=" padding:10px"><input type="checkbox" id="warehouse_check" name="warehouse[]" value="2" checked="checked" onclick="change_show_hide(this.value)">Warehouse </td>
			
			<td><input type="checkbox" id="gatepass_check" name="gatepass[]" value="3" checked="checked" onclick="change_show_hide(this.value)">Gatepass </td>
		</tr>
	</table>
</div>

<div id='printArea'>

<div id="warehouse_div" style="display:block">
<div id="warehouse_page_break" style="display:block"></div>
<div id="warehouse_copy">
	<br/>
	<h1><center>Warehouse Copy</center></h1>
	<h4><center><?= 'L.I. & SONS ENTERPRISES, Khurai Branch' ?></center></h4>
	<table style="float:left">
		<tr>
			<th>Customer Name</th>
			<td> : </td>
			<td><?php echo $customer->customer_name;?></td>
		</tr>
		<tr>
			<th>Customer ID</th>
			<th> : </th>
			<td><?php echo $customer->id;?></td>
		</tr>
		<tr>
			<th>Address</th>
			<td> : </td>
			<td><?php echo $customer->customer_address;?></td>
		</tr>
	</table>
	<table style="float:right">
		<tr>
			<th>Order No.</th>
			<td>:</td>
			<td><?php echo $model->sales_order_no;?></td>
		</tr>
		<tr>
			<th>Date</th>
			<td>:</td>
			<td><?php echo date('d-m-Y',strtotime($model->sales_order_updated_on));?></td>
		</tr>
		<tr>
			<th>Time</th>
			<td>:</td>
			<td><?php echo date('h:i a',strtotime($model->sales_order_updated_on));?></td>
		</tr>
	</table>
	
	<div class="salesitem-index" style="margin-top:100px">
	<h3>Items</h3>
		<table class="table">
			<tr>
				<th>Sl</th>
				<th>Item</th>
				<th>Uom</th>
				<th>Qty</th>
				<th>Price</th>
				<th>Sub Total</th>
			</tr>
		<?php
		$i=0;
		$total_subtotal=0;
		$sales_order_item = Salesitem::findAll(['sales_order_id'=>$model->id]);
        foreach($sales_order_item as $item)
			{
			?>
			<tr>
				<td><?php echo $i+=1;?></td>
				<td><?php echo $item->item->item_code;?></td>
				<td><?php echo $item->salesItemUom->uom_code;?></td>
				<td><?php echo $item->sales_item_qty;?></td>
				<td><?php echo $price=$item->sales_item_discount_price_with_tax;?></td>
				<td><?php echo $subtotal=$item->sales_item_discount_price_with_tax * $item->sales_item_qty; $total_subtotal=$total_subtotal+$subtotal;?></td>
			</tr>
			<?php
			}
			?>
		</table>
		<span><span style="font-weight:bold;">Remark : </span><span style="font-style:italic;"><?php echo $model->netBalance; ?></span></span>
	</div>
</div>
</div>



<div id="gatepass_div" style="display:block">
<div id="gatepass_page_break" style="page-break-after:always;display:block"></div>

<div id="gatepass_copy">
	<br/>
	<h1><center>Gatepass Copy</center></h1>
	<h4><center><?= 'L.I. & SONS ENTERPRISES, Khurai Branch' ?></center></h4>
	<table style="float:left">
		<tr>
			<th>Customer Name</th>
			<td> : </td>
			<td><?php echo $customer->customer_name;?></td>
		</tr>
		<tr>
			<th>Customer ID</th>
			<th> : </th>
			<td><?php echo $customer->id;?></td>
		</tr>
		<tr>
			<th>Address</th>
			<td> : </td>
			<td><?php echo $customer->customer_address;?></td>
		</tr>
	</table>
	<table style="float:right">
		<tr>
			<th>Order No.</th>
			<td>:</td>
			<td><?php echo $model->sales_order_no;?></td>
		</tr>
		<tr>
			<th>Date</th>
			<td>:</td>
			<td><?php echo date('d-m-Y',strtotime($model->sales_order_updated_on));?></td>
		</tr>
		<tr>
			<th>Time</th>
			<td>:</td>
			<td><?php echo date('h:i a',strtotime($model->sales_order_updated_on));?></td>
		</tr>
	</table>
	
	<div class="salesitem-index" style="margin-top:100px">
	<h3>Items</h3>
		<table class="table">
			<tr>
				<th>Sl</th>
				<th>Item</th>
				<th>Uom</th>
				<th>Qty</th>
				<th>Price</th>
				<th>Sub Total</th>
			</tr>
		<?php
		$i=0;
		$total_subtotal=0;
		$sales_order_item = Salesitem::findAll(['sales_order_id'=>$model->id]);
        foreach($sales_order_item as $item)
			{
			?>
			<tr>
				<td><?php echo $i+=1;?></td>
				<td><?php echo $item->item->item_code;?></td>
				<td><?php echo $item->salesItemUom->uom_code;?></td>
				<td><?php echo $item->sales_item_qty;?></td>
				<td><?php echo $price=$item->sales_item_discount_price_with_tax;?></td>
				<td><?php echo $subtotal=$item->sales_item_discount_price_with_tax * $item->sales_item_qty; $total_subtotal=$total_subtotal+$subtotal;?></td>
			</tr>
			<?php
			}
			?>
		</table>
		<span><span style="font-weight:bold;">Remark : </span><span style="font-style:italic;"><?php echo $model->netBalance; ?></span></span>
	</div>
</div>
</div>

</div>

<?php
$script = <<< JS
//below is the fuction

function item_detail(c)
{
	//var id=this.id;
	//alert(id);
	//var j=id.split("-");
	//var c=j[1];
	alert(c);
	var itemid='#salesitem-'+c+'-item_id';
	var showprice='#salesitem-'+c+'-sales_item_price_with_tax';
	//var item_value = $(itemid).val();
	var item_value = this.value;
	if(item_value=="")
		{
		$(showprice).attr('value',0);
		exit();
		}
	//alert(showprice);
	$.get('index.php?r=sales/salesorder/get-item-detail',{ item_id : item_value }, function(data){
		var data = $.parseJSON(data);
		//alert(data.item_def_show_price);
		$(showprice).attr('value',data.item_def_show_price);
		});
calculate_total();
}
//window.onload=calculate_sub_total();
//window.onload=defaulvalue();
//window.onload=calculate_total();

JS;
$this->registerJs($script);
?>
