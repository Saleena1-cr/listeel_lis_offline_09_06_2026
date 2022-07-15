<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use wbraganca\dynamicform\DynamicFormWidget;
use app\modules\sales\models\Item;
use app\modules\sales\models\Itemuom;
use app\modules\sales\models\Financialyear;
use kartik\select2\Select2;
use yii\helpers\Json;
use app\modules\sales\models\Uom;
use app\modules\sales\models\Branch;
use app\modules\sales\models\Customer;
use app\modules\sales\models\Salespayment;
use app\modules\sales\models\Salesorderinvoice;
use app\modules\sales\models\Salesitem;

/* @var $this yii\web\View */
/* @var $salesorder app\modules\sales\models\Salesorder */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Update Salesorder: ' . ' ' . $salesorder->id;
$this->params['breadcrumbs'][] = ['label' => 'Salesorders', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $salesorder->id, 'url' => ['view', 'id' => $salesorder->id]];
$this->params['breadcrumbs'][] = 'Update';
?>



<?php $invoice=Salesorderinvoice::findOne(['sales_order_id'=>$salesorder->id]);?>


<h2>Sales Order Detail</h2>
<table class="table">
	<tr>
		<th>Branch</th>
		<th>Sales Order No.</th>
		<th>Order Status</th>
		<th>Transport Charge</th>
		<th>Discount Amt</th>
		<th>Net Total</th>
		<th>Net Balance</th>
		<th>Update By</th>
		<th>Update On</th>
	</tr>
	<tr>
		<td><?php $branch=Branch::findOne($salesorder->branch_id); echo $branch->branch_code;?></td>
		<td><?php echo $salesorder->sales_order_no;?></td>
		<td><?php echo $salesorder->sales_order_status;?></td>
		<td><?php echo $salesorder->sales_order_transport_charge;?></td>
		<td><?php echo $salesorder->sales_order_discount_amt;?></td>
		<td><?php echo $salesorder->sales_order_net_total;?></td>
		<td><?php echo $salesorder->sales_order_net_balance;?></td>
		<td><?php echo $salesorder->sales_order_updated_by;?></td>
		<td><?php echo $salesorder->sales_order_updated_on;?></td>
	</tr>
	<tr>
		<td></td>
	</tr>
	<tr>
		<th>Remark</th><td>Remark Goes Here .... </td>
	</tr>

</table>

<div class="salesreturn-form">
<h2>Sales Item</h2>
    <?php $form = ActiveForm::begin([
    	//'id' => 'dynamic-form',
	    'options' => [
	                'class' => 'form',
	                //'enctype' => 'multipart/form-data'
	                ],
	    ]); ?>
<?php $salesitem=Salesitem::findAll(['sales_order_id'=>$salesorder->id]);?>

	<div class="row col-sm-12">
    	<div class="col-sm-2"><label class="control-label">Item Name</label></div>
    	<div class="col-sm-1"><label class="control-label">Uom</label></div>
    	<div class="col-sm-1"><label class="control-label">Qty</label></div>
    	<div class="col-sm-1"><label class="control-label">Item Price</label></div>
    	<div class="col-sm-1"><label class="control-label">Dis Price</label></div>
    	<div class="col-sm-1"><label class="control-label">Sub Total</label></div>
    	<div class="col-sm-1"><label class="control-label">Return Qty</label></div>
    	<div class="col-sm-1"><label class="control-label">Return Amt</label></div>
    </div>

<?php
foreach($salesitem as $item)
{
?>
	<div class="row col-sm-12">
    	<div class="col-sm-2">
    			<?php $itemdetail=Item::findOne(['id'=>$item->item_id]); echo $itemdetail->item_code;?>
    	</div>
    	<div class="col-sm-1">
    			<?php $uomdetail=Uom::findOne(['id'=>$item->sales_item_uom]); echo $uomdetail->uom_code;?>
    	</div>
    	<div class="col-sm-1">
    			<?php echo $item->sales_item_qty;?>
    	</div>
    	<div class="col-sm-1">
    			<?php echo $item->sales_item_price;?>
    	</div>
    	<div class="col-sm-1">
    			<?php echo $item->sales_item_discount_price;?>
    	</div>

    	<div class="col-sm-1">
    			<?php echo $item->subtotal;?>
    	</div>
    	<div class="col-sm-1">
    			<?= $form->field($item, 'sales_return_qty')->textInput(['maxlength' => true,])->label(false); ?>
    	</div>
    	<div class="col-sm-1">
    			<?php echo $item->returnamount;?>
    	</div>
    </div>
    
<?php
}
?>
	
		<div class="row col-sm-12">
	    	<div class="form-group">
	        	<?= Html::submitButton($salesorder->isNewRecord ? 'Return' : 'Return', ['class' => $salesorder->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
	    	</div>
	    </div>
	    <?php ActiveForm::end(); ?>
	</div>



<?php
$script = <<< JS
//below is the fuction
$(document).on('input', 'input:text', function() {calculate_sub_total(); calculate_total();});



function calculate_total(){
	var i=0;
	var f=0;
	var total=0;
	var temp=0;
	var net=0;
	while(f==0)
		{
		if(temp= $('#salesitem-'+i+'-sub_total').attr("placeholder"))
			{
			if(isNaN(temp))
				temp=0;
			
			if(temp=="" || temp==null)
				temp=0;
			total = parseInt(total)+parseInt(temp);
			i=i+1;
			}
		else
			{
			f=1;
			}
		}
	transport = $('#salesorder-sales_order_transport_charge').val();
	if(transport=="")
		transport=0;
	discount = $('#salesorder-sales_order_discount_amt').val();
	if(discount=="")
		discount=0;
	total = parseInt(transport)+total;
	total = total - parseInt(discount);
	$('#salesorder-sales_order_net_total').attr('value',total);


	payment_amount = $('#salespayment-sales_payment_amt').val();
	if(payment_amount=="")
		payment_amount=0;
	net_balance = total-parseInt(payment_amount);
	
	if(paid=$('#salesorder-total_paid').val())
		{
		net_balance=net_balance-paid;
		}
	$('#salesorder-sales_order_net_balance').attr('value',net_balance);

}

function calculate_sub_total()
{
	var i=0;
	var f=0;
	while(f==0)
		{
		if($('#salesitem-'+i+'-item_id').val())
			{
			if($('#salesitem-'+i+'-sales_item_qty').val()=="" || $('#salesitem-'+i+'-sales_item_qty').val()==null)
				var quantity = $('#salesitem-'+i+'-sales_item_qty').attr("placeholder");
			else
				{
				var quantity = $('#salesitem-'+i+'-sales_item_qty').val();
				}
			if(isNaN(quantity))
				quantity=0;
			if($('#salesitem-'+i+'-sales_item_discount_price').val()=="" && $('#salesitem-'+i+'-sales_item_discount_price').val()==null)
				var price = $('#salesitem-'+i+'-sales_item_price').attr("placeholder");
			else if($('#salesitem-'+i+'-sales_item_discount_price').val())
				var price = $('#salesitem-'+i+'-sales_item_discount_price').val();
			else
				var price = $('#salesitem-'+i+'-sales_item_discount_price').attr("placeholder");

				
			if(isNaN(price))
				price=0;
			var sub_total = parseInt(price)*parseInt(quantity);
			//$('#salesitem-'+i+'-sub_total').attr("value",sub_total);
			$('#salesitem-'+i+'-sub_total').attr("placeholder",sub_total);

			// discount price placeholder value changes to default price value						
			var dis_price = $('#salesitem-'+i+'-sales_item_price').attr("placeholder");
			if(dis_price!=="")
				$('#salesitem-'+i+'-sales_item_discount_price').attr("placeholder",dis_price);
			//else
				//$('#salesitem-'+i+'-sales_item_discount_price').attr("placeholder",dis_price);
			i=i+1;
			}
		else
			{
			f=1;
			}
		}
}

function item_detail(c)
{
	//var id=this.id;
	//alert(id);
	//var j=id.split("-");
	//var c=j[1];
	alert(c);
	var itemid='#salesitem-'+c+'-item_id';
	var showprice='#salesitem-'+c+'-sales_item_price';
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
window.onload=calculate_sub_total();
window.onload=defaulvalue();
window.onload=calculate_total();

JS;
$this->registerJs($script);
?>

