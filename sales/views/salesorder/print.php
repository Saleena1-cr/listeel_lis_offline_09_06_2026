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
use app\modules\sales\models\Item;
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
if($model->online_client_id!=NULL)
{
	$sales = Yii::$app->db2->createCommand('select name from client_details where id = "'.$model->online_client_id.'"');
	$test = $sales->queryOne();
	$customer->customer_name=$test['name'];
	//echo"<pre>";print_r($test);die();
}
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
		<td><b>GSTIN/UIN.</b> 14DKAPS1680D1ZE<br><b>CST No.</b> 14922811214<br/> <b>Tin No.</b> 14922944182</td>
		<td colspan="1" width="700px" align="center" style="font-weight:bold;font-size:19px">
			<img src="../images/li-logo.jpg" height="32px"> <br/> BILL
		</td>
		<td>
			<b>Invoice No. :</b> <?php echo $model->invoice;?><br/>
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
		<th>Buyer :</th>
	</tr>
	<tr>
		<th>Customer Name</th>
		<th> : </th>
		<td> <?php echo $customer->customer_name;?></td>
	</tr>
	<tr>
		<th>Customer ID</th>
		<th> : </th>
		<td> <?php echo $customer->id;?></td>
	</tr>
	<tr>
		<th>Address</th>
		<th> : </th>
		<td><span id='address'> <?php echo $customer->customer_address;?></span></td>
	</tr>
	<?php if(!$customer->hide_phone_no) { ?>
	<tr>
		<th>Mobile</th>
		<th> : </th>
		<td><span id='mobile'> <?php echo $customer->customer_phone;?></span></td>
	</tr>
	<?php } ?>
	<tr>
		<th>GSTIN</th>
		<th> : </th>
		<td><span id='gstin'> <?php echo $customer->gstin;?></span></td>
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
			<?php if($model->reward_point_discount > 0) { ?>
				<tr>
					<th style="text-align:right" colspan="2">Reward Point Discount =</th>
					<th><?php echo $model->reward_point_discount;?></th>
				</tr>
			<?php } ?>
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
				<th>HSN/SAC</th>
				<th>Qty</th>
				<th>Rate</th>
				<th>per</th>
				<th>Price</th>
				<th>Sub Total</th>
			</tr>
		<?php
		$i=0;
		$total_subtotal=0;
		$sales_order_item = Salesitem::findAll(['sales_order_id'=>$model->id]);
		$tempGST = 0;
        foreach($sales_order_item as $item)
			{
				$itemID = $item->item_id;
				$itemDetail = Item::findOne($itemID);
				$itemTypeID = $itemDetail->item_type_id;
				$itemType = Itemtype::findOne(['id' => $itemTypeID]);
			?>
			<tr>
				<td><?php echo $i+=1;?></td>
				<td><?php echo $item->item->item_code;?></td>
				<td><?= $itemType->hsn ?></td>
				<td><?php echo $item->sales_item_qty;?></td>
				<td><?php echo $item->sales_item_discount_price;?></td>
				<td><?php echo $item->salesItemUom->uom_code;;?></td>
				<td><?php echo $price=$item->sales_item_discount_price_with_tax;?></td>
				<td><?php //$subtotal=$item->sales_item_discount_price_with_tax * $item->sales_item_qty;
				$subtotal = $item->sales_item_discount_price *	$item->sales_item_qty;
				echo $subtotal;
				$total_subtotal=$total_subtotal+$subtotal;
				$totalSale=$item->sales_item_discount_price_with_tax * $item->sales_item_qty;
				$tempTotal = $totalSale - $subtotal;
				$tempTotal = $tempTotal / 2;
				$tempGST = $tempGST + $tempTotal;
				?>
				</td>
			</tr>
			<?php
			}
			?>
			<tr>
				<td colspan="5" rowspan="9">
					<br/>
					<?php /* $tax_items=Itemtax::find()->all();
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
						} */
						?>
				</td>
				<th style="text-align:right" colspan="2">Sub Total =</th>
				<th><?php echo $total_subtotal;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">Transport =</th>
				<th><?php echo $model->sales_order_transport_charge;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">CGST =</th>
				<th><?php echo $tempGST ?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">SGST =</th>
				<th><?php echo $tempGST;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">Rounded Off (+/-) =</th>
				<th><?php echo $model->sales_order_discount_amt;?></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">Discount =</th>
				<th><?php echo $model->sales_order_discount_amt;?></th>
			</tr>
			<?php if($model->reward_point_discount > 0) { ?>
				<tr>
					<th style="text-align:right" colspan="2">Reward Point Discount =</th>
					<th><?php echo $model->reward_point_discount;?></th>
				</tr>
			<?php } ?>
			<tr>
				<th style="text-align:right" colspan="2">Net Total =</th>
				<th><div id='net'><?php echo $net_total = $model->sales_order_net_total;?></div></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2">Payment =</th>
				<th><div id='payment'><?php echo $payment = $model->sales_order_net_total - $model->netBalanceInt;?></div></th>
			</tr>
			<tr>
				<th style="text-align:right" colspan="2"><?php if($payment<$net_total) echo "Due ="; else echo "Advance ="?></th>
				<th><?php echo $model->netBalanceInt;?></th>
			</tr>
		</table>
		
				<table class='table table-bordered table-striped'>
			<tr>
				<td colspan='6'>
					Amount (in words)<br>
					<h4 style='margin-bottom:5px;'>INR <?= convert_number_to_words($model->sales_order_net_total) ?></div> Only</h4>
				</td>
			</tr>
		
			<tr>
				<th rowspan='2'>HSN/SAC</th>
				<th rowspan='2'>Taxable Value</th>
				<th colspan='2'>Central Tax</th>
				<th colspan='2'>State Tax</th>
			</tr>
			<tr>
				<th width='12%'>Rate</th>
				<th>Amount</th>
				<th>Rate</th>
				<th>Amount</th>
			</tr>
<?php
		$tempGST = 0;
		$total_subtotal = 0;
		foreach($sales_order_item as $data) {
			$itemID = $data->item_id;
			$itemdetail = Item::findOne($itemID);
			$taxes = Itemtax::findOne(['item_type_id' => $itemdetail->item_type_id]);
			
			$itemTypeID = $itemdetail->item_type_id;
			$itemType = Itemtype::findOne(['id' => $itemTypeID]);
?>
			<tr>
				<td><?= $itemType->hsn ?></td>
				<td><?php $subtotal = $data->sales_item_discount_price * $data->sales_item_qty;
				echo $subtotal;
				$total_subtotal = $total_subtotal + $subtotal;
				$totalSale = $data->sales_item_discount_price_with_tax * $data->sales_item_qty;
				$tempTotal = $totalSale - $subtotal;
				echo "<input type='hidden' id='tax' value='".$tempTotal."'>";
				$tempTotal = $tempTotal / 2;
				$tempGST = $tempGST + $tempTotal;
				$taxTotal = $tempGST * 2;
				?>
				</td>
				<td><?= $taxes->item_tax_value ?>%</td>
				<td><?= $tempTotal ?></td>
				<td><?= $taxes->item_tax_value ?>%</td>
				<td><?= $tempTotal ?></td>
			<tr>
		
<?php
		}
?>
			<tr>
				<th>total</th>
				<th><?= $total_subtotal ?></th>
				<th></th>
				<th><?= $tempGST ?></th>
				<th></th>
				<th><?= $tempGST ?></th>
			</tr>
			<tr>
				<td colspan='6'>
					Tax Amount (in words) : <strong>INR <?= convert_number_to_words($taxTotal) ?> Only</strong>
				</td>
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
function convert_number_to_words($number) {
	$hyphen      = '-';
    $conjunction = ' and ';
    $separator   = ', ';
    $negative    = 'negative ';
    $decimal     = ' and ';
    $dictionary  = array(
        0                   => 'zero',
        1                   => 'One',
        2                   => 'Two',
        3                   => 'Three',
        4                   => 'Four',
        5                   => 'Five',
        6                   => 'Six',
        7                   => 'Seven',
        8                   => 'Eight',
        9                   => 'Nine',
        10                  => 'Ten',
        11                  => 'Eleven',
        12                  => 'Twelve',
        13                  => 'Thirteen',
        14                  => 'Fourteen',
        15                  => 'Fifteen',
        16                  => 'Sixteen',
        17                  => 'Seventeen',
        18                  => 'Eighteen',
        19                  => 'Nineteen',
        20                  => 'Twenty',
        30                  => 'Thirty',
        40                  => 'Fourty',
        50                  => 'Fifty',
        60                  => 'Sixty',
        70                  => 'Seventy',
        80                  => 'Eighty',
        90                  => 'Ninety',
        100                 => 'Hundred',
        1000                => 'Thousand',
		100000				=> 'Lakhs',
        10000000             => 'Crore',
    );

    if (!is_numeric($number)) {
        return false;
    }

    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
        // overflow
        trigger_error(
            'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
            E_USER_WARNING
        );
        return false;
    }

    if ($number < 0) {
        return $negative . convert_number_to_words(abs($number));
    }

    $string = $fraction = null;

    if (strpos($number, '.') !== false) {
        list($number, $fraction) = explode('.', $number);
    }

    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens   = ((int) ($number / 10)) * 10;
            $units  = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds  = $number / 100;
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= ' '. convert_number_to_words($remainder);
            }
            break;
		case $number < 100000:
            $hundreds  = $number / 1000;
            $remainder = $number % 1000;
			if ( $hundreds > 10 ) {
				$temp = explode(".",$hundreds);
				$string = convert_number_to_words($temp[0]) . ' ' . $dictionary[1000];
			} else {
            $string = $dictionary[$hundreds] . ' ' . $dictionary[1000];
			}
            if ($remainder) {
                $string .= ' ' . convert_number_to_words($remainder);
            }
            break;
		case $number < 10000000:
            $hundreds  = $number / 100000;
            $remainder = $number % 100000;
			if ( $hundreds > 10 ) {
				$temp = explode(".",$hundreds);
				$string = convert_number_to_words($temp[0]) . ' ' . $dictionary[100000];
			} else { 
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100000];
			}
            if ($remainder) {
                $string .= ' ' . convert_number_to_words($remainder);
            }
            break;
		default:
			$hundreds  = $number / 10000000;
            $remainder = $number % 10000000;
			if ( $hundreds > 10 ) {
				$temp = explode(".",$hundreds);
				$string = convert_number_to_words($temp[0]) . ' ' . $dictionary[10000000];
			} else { 
            $string = $dictionary[$hundreds] . ' ' . $dictionary[10000000];
			}
            if ($remainder) {
                $string .= ' ' . convert_number_to_words($remainder);
            }
            break;
        /* default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            $string = convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= convert_number_to_words($remainder);
            }
            break; */
    }

    if (null !== $fraction && is_numeric($fraction)) {
        $string .= $decimal;
        $words = array();
        foreach (str_split((string) $fraction) as $number) {
            $words[] = $dictionary[$number];
        }
        $string .= implode(' ', $words);
		$string = $string . ' paise';
    }

    return $string;
}
?>
<?php
	$this->registerJs("
		$.get('index.php?r=sales/salesorder/customer-detail',{ id : ".$model->online_client_id."}, function(data){
			if ( data ) {
				var data = $.parseJSON(data);
				//alert(data[0]);
				//$('#name').html(data[0]);
				//alert(html(data[1]);
				$('#address').html(data[1]);
				$('#mobile').html(data[2]);
				//$('#email').html(data[3]);
				//$('#geo').html(data[4]);
			}
		});
	");
?>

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

