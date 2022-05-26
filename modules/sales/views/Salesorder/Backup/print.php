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
	var st = document.getElementById("statusV").value;
	document.getElementById("warehouse_page_break").style.display='none';
	document.getElementById("gatepass_page_break").style.display='none';
	
	if ( st != 'NEW' ) {
		if(document.getElementById("bill_check").checked == true) {
			document.getElementById("bill_div").style.display='block';
		} else {
			document.getElementById("bill_div").style.display='none';
		}
	}
	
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

	if ( st != 'NEW' ) {
		if(document.getElementById("bill_check").checked == true && document.getElementById("warehouse_check").checked == true)	{
			document.getElementById("warehouse_page_break").style.display='block';
		}
		if(document.getElementById("bill_check").checked == true && document.getElementById("gatepass_check").checked == true) {
			document.getElementById("gatepass_page_break").style.display='block';
		}
	}
	
	if(document.getElementById("warehouse_check").checked == true && document.getElementById("gatepass_check").checked == true)	{
		document.getElementById("gatepass_page_break").style.display='block';
	}
	
}

function print_bills() {
	document.getElementById("only_show").style.display='none';
	window.print();
	document.getElementById("only_show").style.display='block';
}
</script>
<input type='hidden' id='statusV' value='<?= $status = $model->sales_order_status; ?>'>
<div id="only_show">
<?php $status = $model->sales_order_status; ?>
	<table>
		<tr>
			<td><input name="Button1" type="button" value="Print" onclick="print_bills()" /></td>
			<?php 
				if ( $status != 'NEW' ) {
			?>
			<td style=" padding:10px">
				<input type="checkbox" id="bill_check" name="bill[]" value="1" onclick="change_show_hide(this.value)" checked>Bill
			</td>
			<?php
				} 
			?>
			<td style=" padding:10px"><input type="checkbox" id="warehouse_check" name="warehouse[]" value="2" checked="checked" onclick="change_show_hide(this.value)">Warehouse </td>
			<td><input type="checkbox" id="gatepass_check" name="gatepass[]" value="3" checked="checked" onclick="change_show_hide(this.value)">Gatepass </td>
		</tr>
	</table>
</div>

<div id='printArea'>
<?php if ( $status != 'NEW' ) { ?>
<div id="bill_div" style="display:block">

<div id="" style="float:left">
<table>
	<tr>
		<td><b>CST No.</b> 14922811214<br/> <b>Tin No.</b> 14922944182</td>
		<td colspan="1" width="700px" align="center" style="font-weight:bold;font-size:19px">
			<img src="../images/li-logo.jpg" height="32px"> <br/> BILL
		</td>
		<td>
			<b>Order No. :</b> <?php echo $model->sales_order_no;?><br/>
			<b>Date :</b> <?php echo date('d-m-Y',strtotime($model->sales_order_updated_on));?><br/>
			<b>Time :</b> <?php echo date('h:i a',strtotime($model->sales_order_updated_on));?><br/>
			<b>Seller Name :</b> <?php echo Yii::$app->user->identity->username;?>
		</td>
	</tr>
	<tr>
		<td></td>
		<td align="center"><span style="font-size:27px;font-weight:bold">L.I. & SONS ENTERPRISES</span><br/><?php echo $model->branch->branch_address ?></td>
		<td></td>
	</tr>
</table>
<table>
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
	<tr>
		<th>Mobile</th>
		<td> : </td>
		<td><?php echo $customer->customer_phone;?></td>
	</tr>
</table>
</div>

<div style="clear:both"></div>

<div class="salesitem-index" style="margin-top:30px">

    <h3>Sale Items</h3>
	<?php
	if($model->sales_order_show_tax == "N" || $model->sales_order_show_tax == "n")
		{
		?>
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
			<tr>
				<td colspan="3" rowspan="6">
				</td>
				<th style="text-align:right" colspan="2">Total =</th>
				<th><?php echo $total_subtotal;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">Transport =</th>
				<th><?php echo $model->sales_order_transport_charge;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">Discount =</th>
				<th><?php echo $model->sales_order_discount_amt;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">Net Total =</th>
				<th><?php echo $net_total = $model->sales_order_net_total;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">Payment =</th>
				<th><?php echo $payment = $model->sales_order_net_total - $model->netBalanceInt;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2"><?php if($payment<$net_total) echo "Due ="; else echo "Advance ="?></th>
				<th><?php echo $model->netBalanceInt;?></th>
			</tr>
		</table>
		<?php
		}
	else
		{
		?>
		<table class="table">
			<tr>
				<th>Sl</th>
				<th>Item</th>
				<th>Uom</th>
				<th>Qty</th>
				<th>Sale Price</th>
				<th>Tax</th>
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
				<td><?php echo $item->sales_item_discount_price;?></td>
				<td><?php echo $tax=$item->sales_item_discount_price_with_tax - $item->sales_item_discount_price;?></td>
				<td><?php echo $price=$item->sales_item_discount_price_with_tax;?></td>
				<td><?php echo $subtotal=$item->sales_item_discount_price_with_tax * $item->sales_item_qty; $total_subtotal=$total_subtotal+$subtotal;?></td>
			</tr>
			<?php
			}
			?>
			<tr>
				<td colspan="5" rowspan="6">
					<br/>
					<h4>Tax Details</h4>
					<?php $tax_items=Itemtax::find()->all();
					foreach($tax_items as $tax_item)
						{
						$tax_detail=Tax::findOne($tax_item->item_tax_id);
						$item_detail=Itemtype::findOne($tax_item->item_type_id);
						echo $item_detail->item_type;
						echo " ";
						echo $tax_detail->tax_desc;
						echo " @ ";
						echo $tax_item->item_tax_value;
						echo "%";
						echo "<br/>";	
						}
						?>
				</td>
				<th style="text-align:right" colspan="2">Total =</th>
				<th><?php echo $total_subtotal;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">Transport =</th>
				<th><?php echo $model->sales_order_transport_charge;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">Discount =</th>
				<th><?php echo $model->sales_order_discount_amt;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">Net Total =</th>
				<th><?php echo $net_total = $model->sales_order_net_total;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">Payment =</th>
				<th><?php echo $payment = $model->sales_order_net_total - $model->netBalanceInt;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2"><?php if($payment<$net_total) echo "Due ="; else echo "Advance ="?></th>
				<th><?php echo $model->netBalanceInt;?></th>
			</tr>
		</table>
		<?php
    	}
    	?>
</div>

</div>
<?php }?>

<div id="warehouse_div" style="display:block">
<div id="warehouse_page_break" style="display:block;page-break-after:always;"></div>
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

