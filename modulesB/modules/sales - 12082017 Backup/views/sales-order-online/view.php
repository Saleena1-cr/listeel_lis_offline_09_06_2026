<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;

use app\modules\sales\models\Branch;
use app\modules\sales\models\Customer;
use app\modules\sales\models\Item;
use app\modules\sales\models\Itemuom;
use wbraganca\dynamicform\DynamicFormWidget;
use app\modules\sales\models\Paymentoption;
use kartik\popover\PopoverX;
/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesOrderOnline */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Sales Order Onlines', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sales-order-online-view">

    <?php // Html::encode($this->title) ?>
<?php
	echo '<input type="hidden" id="salesOrder" value="'.$model->id.'">';
?>
    <p>
        <?php // Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php /*  Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) */ ?>
    </p>
	<section style='border: 1px solid #ccc;padding-top: 10px; border-radius:4px; margin-bottom:10px;'>
	<div class='col-md-6'>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'client_id',
            'date',
            'description',
            'created_by',
            'updated_by',
            'status',
        ],
    ]) ?>
	</div>
	
	<div class='col-md-6'>
<?php
		foreach ( $salesItemDetail as $sales ) {
?>
		<table class='table table-bordered table-striped'>
			<tr>
				<th>product id</th>
				<td><?= $sales->product_id ?></td>
			</tr>
			
			<tr>
				<th>price</th>
				<td><?= $sales->price ?></td>
			</tr>
			
			<tr>
				<th>amount</th>
				<td><?= $sales->amount ?></td>
			</tr>
			
			<tr>
				<th>quantity</th>
				<td><?= $sales->quantity ?></td>
			</tr>
		</table>
<?php	
		}
?>
	</div>
		<div class='clearfix'></div>
	</section>
	
	<div class='clearfix'></div>
	
	<section style='border: 1px solid #ccc;padding-top: 8px; border-radius:4px;'>
	<?php $form = ActiveForm::begin(); ?>

    <div class="col-sm-2">
            <?php if (Yii::$app->user->can('admin')) {
				if ( isset($_GET['status']) ) {
					$salesorder->branch_id = $_GET['status'];
				}
             echo $form->field($salesorder, 'branch_id')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Branch::find()->all(),'id','branch_name'),
				
                'language' => 'en',
                'options' => [
					'placeholder' => 'Branch',
					'onchange'=>'
									var branch_id = $("#salesorder-branch_id").val();
									var salesOrder = $("#salesOrder").val();
									window.location="index.php?r=sales/sales-order-online/view&id="+salesOrder+"&status="+branch_id;
								'
				],
                'pluginOptions' => [
                    'allowClear' => true
                ],
                ]);
            } else {
				
                $branch = Branch::findOne(['id' => Yii::$app->user->identity->branchs]);
                  echo $form->field($branch,'branch_name')->textInput(['readonly'=>true]);
                  $salesorder->branch_id = $branch->id;
                  echo $form->field($salesorder, 'branch_id')->hiddenInput()->label(false);
            }
            ?>
    </div>

    
<?php
	$salesorder->customer_id = $model->client_id;
	$salesorder->customer_name = $model->client_id;
?>
    
	<?php echo $form->field($salesorder, 'customer_id')->hiddenInput()->label(false); ?>
	<div class="col-sm-3">
		 
         <?=
            $form->field($salesorder, 'customer_name')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Customer::find()->all(),'id','customer_name'),
                'language' => 'en',
                'options' => ['placeholder' => 'Customer','id' => 'CusName', 'disabled' => 'true'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]);
            ?>
    </div>
		
	<div class="col-sm-4">
		<?= $form->field($salesorder, 'customeraddress')->textInput(['maxlength' => true, 'readonly'=>true]) ?>
	</div>
	
	<?php $salesorder->sales_order_show_tax = 'Y' ?>
	<div class="col-sm-2">
		<?= $form->field($salesorder, 'sales_order_show_tax')->dropDownList(['N' => 'No', 'Y' => 'Yes',]) ?>
	</div>
	
	<div class='clearfix'></div>
	<!-- dynamic part -->
	
	<div class="panel panel-default">
        <div class="panel-heading"><h4><i class="glyphicon glyphicon-envelope"></i> Sale Items</h4></div>
        <div class="panel-body">
            <?php DynamicFormWidget::begin([
                'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                'widgetBody' => '.container-items', // required: css class selector
                'widgetItem' => '.item', // required: css class
                'limit' => 20, // the maximum times, an element can be cloned (default 999)
                'min' => 1, // 0 or 1 (default 1)
                'insertButton' => '.add-item', // css class
                'deleteButton' => '.remove-item', // css class
                'model' => $salesitem[0],
                'formId' => 'dynamic-form',
                'formFields' => [
                    'item_id',
                    'sales_item_uom',
                    'sales_item_qty',
                    'sales_item_discount_price',
                    'sub_total',
                ],
            ]); ?>

            <div class="container-items"><!-- widgetContainer -->
                <div class="row">
                    <div class="col-sm-2"><label class="control-label">Item Name</label></div>
                    <div class="col-sm-1"><label class="control-label">Uom</label></div>
                    <div class="col-sm-1" style='min-width:120px;'><label class="control-label">Stock</label></div>
                    <div class="col-sm-1" style='min-width:120px;'><label class="control-label">Reserve</label></div>
                    <div class="col-sm-1"><label class="control-label">Qty</label></div>
                    <div class="col-sm-1"><label class="control-label">Price</label></div>
                    <div class="col-sm-1"><label class="control-label">Dis Price</label></div>
                    <div class="col-sm-2"><label class="control-label">Sub-Total</label></div>
                </div>

            <?php foreach ($salesitem as $i => $item): ?>
                <div class="item panel panel-default"><!-- widgetBody -->
					<?php
						// necessary for update action.
						if (! $item->isNewRecord) {
							echo Html::activeHiddenInput($item, "[{$i}]id");
						}
					?>
					<?= $form->field($item, "[{$i}]item_id")->hiddenInput()->label(false) ?>
					<?= $form->field($item, "[{$i}]sales_item_uom")->hiddenInput()->label(false) ?>
                    <div class="row">
                        <div class="col-sm-2">
							<?= $form->field($item, "[{$i}]item_name")->dropDownList(
								ArrayHelper::map(Item::find()->where(['item_active_status' => 'y'])->all(),'id','item_code'),
								[
									'disabled' => 'true',
								])->label(false);
                            ?>
                            </div>
						<div class="col-sm-1">
					
							<?= $form->field($item, "[{$i}]sales_uom")->dropDownList(
								ArrayHelper::map(Itemuom::findAll(['item_id'=>$item->item_id]),'uom_id','uom.uom_code'),
								[
									'disabled' => 'true',
									'title'=>'salesitem-0-item_id',
									'placeholder'=>'Select Uom',
									])->label(false);

							?>
						</div>
						<div class="col-sm-1" style='min-width:120px;'>
							<?= $form->field($item, "[{$i}]stock")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Stock','readonly'=>true])->label(false) ?>
						</div>
						<div class="col-sm-1" style='min-width:120px;'>
							<?= $form->field($item, "[{$i}]reserve")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Reserve','readonly'=>true])->label(false) ?>
						</div>
						<div class="col-sm-1">
							<?= $form->field($item, "[{$i}]sales_item_qty")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Qty'])->label(false) ?>
						</div>
						<div class="col-sm-1">
							<?= $form->field($item, "[{$i}]sales_item_price_with_tax")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Unit Price'])->label(false) ?>
							
						</div>


						<div class="col-sm-1">
							<?= $form->field($item, "[{$i}]sales_item_discount_price_with_tax")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Discount Price',])->label(false) ?>
						</div>
						<div class="col-sm-2">
							<?= $form->field($item, "[{$i}]sub_total")->textInput(['maxlength' => true, 'class' => 'form-control','placeholder'=>'Sub-Total',])->label(false) ?>
						</div>
						<div class="col-1" style="margin-top:5px">
							<button type="button" class="remove-item btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
						</div>
                    </div><!-- .row -->
                    <!--
                    </div>
                    -->
                </div>
            <?php endforeach; ?>
            </div>
            <?php DynamicFormWidget::end(); ?>
        </div>
    </div>

	
	<!-- -->
	
	<div class="col-sm-5" style="float:left">
        <?= $form->field($salesorder, 'sales_order_remarks')->textArea(['rows' => '6','maxlength' => true]) ?>
    </div>

	<div class="col-sm-offset-3 col-sm-4">
    <div class="">
		 <div class="col-sm-6">
            <label class="control-label">Transport Charge</label>
        </div>
        <div class="col-sm-6">
            <?= $form->field($salesorder, 'sales_order_transport_charge')->textInput(['maxlength' => true])->label(false) ?>
        </div>
       
    </div>

    <div class="">
		<div class="col-sm-6">
            <label class="control-label">Discount Amount</label>
        </div>
        <div class="col-sm-6">
            <?= $form->field($salesorder, 'sales_order_discount_amt')->textInput(['maxlength' => true])->label(false) ?>
        </div>
        
    </div>

    <div class="">
		<div class="col-sm-6">
            <label class="control-label">Net-Total</label>
        </div>
        <div class="col-sm-6">
            <?= $form->field($salesorder, 'sales_order_net_total')->textInput(['maxlength' => true])->label(false) ?>
        </div>
        
    </div>
	
	<div class="">
		<div class="col-sm-6">
            <label class="control-label">Payment Mode</label>
        </div>
        <div class="col-sm-6">
            <?=
             $form->field($salespayment, 'sales_payment_mode')->label(false)->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Paymentoption::find()->all(),'id','payment_option'),
                'language' => 'en',
                'options' => ['placeholder' => 'Payment Mode', 'id' => 'payment_mode'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]);
            ?>
        </div>
        
    </div>

    <div class="">
		<div class="col-sm-6">
            <label class="control-label">Payment Amount</label>
        </div>
        <div class="col-sm-6">
            <?= $form->field($salespayment, 'sales_payment_amt')->textInput(['maxlength' => true,'oninput' => 'if(($("#payment_mode").select2("val") == "")){
                alert("slect the payment mode")}'])->label(false) ?>
        </div>
        
    </div>
	
	<div class="">
		<div class="col-sm-6">
            <label class="control-label">Due</label>
        </div>
        <div class="col-sm-6">
            <?= $form->field($salesorder, 'sales_order_due')->textInput(['maxlength' => true])->label(false) ?>
        </div>
        
    </div>

    <div class="">
		<div class="col-sm-6">
            <label class="control-label">Advance</label>
        </div>
        <div class="col-sm-6">
            <?= $form->field($salesorder, 'sales_order_advance')->textInput(['maxlength' => true])->label(false) ?>
        </div>
        
    </div>
	</div>
	
    <div class="col-sm-6" style='margin-top:-50px;'>
        <div class="form-group">
            <?php

            $content = "<p><table>
                          <tr> <td>DUE : </td> <td><input type='text' id='due' readonly></td></tr>
                          <tr> <td>Advance :</td><td> <input type='text' id='advance' readonly></td></tr>
                          </table>
                         <h3><font color='red'> <p id = 'message'></p></font></h2>
                        </p>";
            echo PopoverX::widget([
			'header' => 'Message',
			'type' => PopoverX::TYPE_INFO,
			'size' => PopoverX::SIZE_LARGE,
			'placement' => PopoverX::ALIGN_RIGHT_BOTTOM,
			'content' => $content,
			'footer' => Html::submitButton($salesorder->isNewRecord ? 'Create' : 'Submit', ['class' => $salesorder->isNewRecord ? 'btn btn-success' : 'btn btn-primary']),
			'toggleButton' => ['label'=>'  Save  ', 'class'=>'btn btn-info'],
    ]);
    ?>
        </div>
    </div>

	<div class='clearfix'></div>
    

    <?php ActiveForm::end(); ?>
	</section>

</div>

<?php 
	$this->registerJs("
		var id = $('#salesorder-customer_id').val();
		$.get('index.php?r=sales/salesorder/customer',{ id : id}, function(data){
            var data = $.parseJSON(data);
            $('#salesorder-customeraddress').val(data.customer_address);
		});
		
		
	");
?>