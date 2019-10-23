<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper ;
use wbraganca\dynamicform\DynamicFormWidget;
use app\modules\sales\models\Item;
use yii\helpers\Json;


/* @var $this yii\web\View */
/* @var $salesorder app\modules\sales\models\Salesorder */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salesorder-form">

    <?php $form = ActiveForm::begin([
    	'id' => 'dynamic-form',
	    'options' => [
	                'class' => 'form',
	                //'enctype' => 'multipart/form-data'
	                ],
	    ]); ?>
	<div class="row">
    	<div class="col-sm-4">
			<?= $form->field($salesorder, 'sales_order_id')->textInput() ?>
		</div>
		<div class="col-sm-4">
			<?= $form->field($salesorder, 'financial_year_id')->textInput() ?>
		</div>
			<div class="col-sm-4">
			<?= $form->field($salesorder, 'branch_id')->textInput() ?>
		</div>
	</div>
	<div class="row">
    	<div class="col-sm-6">
    		<?= $form->field($salesorder, 'sales_order_no')->textInput(['maxlength' => true]) ?></div>
    		<div class="col-sm-6">
    		<?= $form->field($salesorder, 'sales_order_status')->textInput(['maxlength' => true]) ?>
    		
		</div>
	</div>
	<div class="row">
    	<div class="col-sm-12">
			<?= $form->field($salesorder, 'customer_id')->textInput(['maxlength' => true]) ?>
    		<?= $form->field($salesorder, 'sales_order_show_tax')->textInput(['maxlength' => true]) ?>
		</div>
	</div>
	<div class="row">
    	<div class="col-sm-12">

			<?= $form->field($salesorder, 'sales_order_updated_by')->textInput(['maxlength' => true]) ?>
			<?= $form->field($salesorder, 'sales_order_updated_on')->textInput() ?>
			<?= $form->field($salesorder, 'sales_order_update_ops')->textInput(['maxlength' => true]) ?>
			<?= $form->field($salesorder, 'sales_order_remarks')->textInput(['maxlength' => true]) ?>
    	</div>
	</div>


<div class="row">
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
                    'sales_item_price',
                    'sub_total',
                ],
            ]); ?>

            <div class="container-items"><!-- widgetContainer -->
            <?php foreach ($salesitem as $i => $item): ?>
                <div class="item panel panel-default"><!-- widgetBody -->
                        <?php
                            // necessary for update action.
                            if (! $item->isNewRecord) {
                                echo Html::activeHiddenInput($item, "[{$i}]id");
                            }
                        ?>
                        <div class="row">
                            <div class="col-sm-2">
                                <?= $form->field($item, "[{$i}]item_id")->dropDownList(
													ArrayHelper::map(Item::find()->all(),'item_id','item_code'),
													[
														'prompt'=>'Select Item',
														'onchange'=>'
															$.post("index.php?r=sales/salesorder/getitemdetail&item_id="+$(this).val(), function(data) {
																var j=id.split("-");
																var c=j[1];
																var data = $.parseJSON(data);
																var show_price=String(data.item_def_show_price);
																alert(show_price);
																$("#salesitem-"+c+"-sales_item_price").attr("value",show_price);
																$("#salesitem-"+c+"-sub_total").attr("value",show_price);


															 });
															$.post("index.php?r=sales/salesorder/uomlist&id="+$(this).val(), function(data) {
																var j=id.split("-");
																var c=j[1];
																$("select#salesitem-"+c+"-sales_item_uom").html(data);

															 });'
															 
													]);
								 ?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($item, "[{$i}]sales_item_uom")->dropDownList(
													ArrayHelper::map(Item::find()->all(),'item_id','item_code'),
													[
														'prompt'=>'Select Item',
													]);
								 ?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($item, "[{$i}]sales_item_qty")->textInput(['maxlength' => true, 'class' => 'form-control',]) ?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($item, "[{$i}]sales_item_price")->textInput(['maxlength' => true, 'class' => 'form-control','value'=>"0"]) ?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($item, "[{$i}]sub_total")->textInput(['maxlength' => true, 'class' => 'form-control','readonly'=>true,]) ?>
                            </div>

                        	<div class="col-1" style="margin-top:30px">
                        	    <button type="button" class="add-item btn btn-success btn-xs"><i class="glyphicon glyphicon-plus"></i></button>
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
	
	</div>



	<div class="row">
    	<div class="col-sm-4" style="float:right">
			<?= $form->field($salesorder, 'total')->textInput(['maxlength' => true,'value'=>0]) ?>
		</div>
	</div>
	<div class="row">
    	<div class="col-sm-4" style="float:right">
			<?= $form->field($salesorder, 'sales_order_transport_charge')->textInput(['maxlength' => true]) ?>
		</div>
	</div>
	<div class="row">
    	<div class="col-sm-4" style="float:right">
    		<?= $form->field($salesorder, 'sales_order_discount_amt')->textInput(['maxlength' => true]) ?>
		</div>
	</div>
	<div class="row">
    	<div class="col-sm-4" style="float:right">
			<?= $form->field($salesorder, 'sales_order_net_total')->textInput(['maxlength' => true, 'readonly'=>true,]) ?>
		</div>
	</div>

 	<div class="row">
    	<div class="col-sm-4" style="float:right">
			<?= $form->field($salesorder, 'sales_order_net_balance')->textInput(['maxlength' => true,'readonly'=>true,]) ?>
		</div>
	</div>

    <div class="form-group">
        <?= Html::submitButton($salesorder->isNewRecord ? 'Create' : 'Update', ['class' => $salesorder->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>









<?php
$script = <<< JS
//below is the fuction
//$('.update_data').on("keyup", function(){calculate_total();});
//$(':input').on('input propertychange',function(){calculate_total();});
//$(':text').on('input', function(){ calculate_total(); });
//$(document).on('input', 'input:text', function() {calculate_total();});

function calculate_total(){
	
	var i=0;
	var f=0;
	var total=0;
	var temp=0;

	while(f==0)
		{
		if(temp= $('#salesitem-'+i+'-sub_total').val())
			{
			//temp = parseInt(temp);
			//old= parseInt(total);
			total = parseInt(total)+parseInt(temp);
			//alert(total);
			i=i+1;
			}
		else
			{
			//alert('error');
			f=1;
			//exit();
			}
		}
	$('#salesorder-total').attr('value',total);
	//alert(total);
	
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



//Script to get item details on select an item
/*
$('#salesitem-0-item_id').change(function(){
	
	var id=this.id;
	var j=id.split("-");
	var c=j[1];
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
});

*/
JS;
$this->registerJs($script);
?>


