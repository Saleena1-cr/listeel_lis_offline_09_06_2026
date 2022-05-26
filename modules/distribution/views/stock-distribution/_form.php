<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

use wbraganca\dynamicform\DynamicFormWidget;
use kartik\select2\Select2;
use kartik\depdrop\Depdrop;

use app\modules\distribution\models\Warehouse;
use app\modules\distribution\models\Branch;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;
use app\modules\setup\models\Itemuom;
use app\modules\setup\models\Itemtype;
use app\modules\sales\models\Salesorder;

/* @var $this yii\web\View */
/* @var $modelsStockDistribution app\modules\distribution\models\StockDistribution */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="stock-distribution-form">

    <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>
    <br>
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($modelsStockDistribution, 'sales_related')->checkBox() ?>
        </div>
        <div class="col-md-4" id="s_order_no">
            <?= $form->field($modelsStockDistribution, 'sales_order_no')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Salesorder::find()->where(['sales_order_status'=>['NEW', 'SUB']])->all(),'sales_order_no','sales_order_no'),
                'options' => [
                    'placeholder' => 'Sales Order No.',
                ],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]) ?>
        </div>
    </div>
    <br>
	<div class = "row">
	<div class = "col-sm-4">
    <?= $form->field($modelsStockDistribution, 'distribution_no')->textInput(['maxlength' => true, 'placeholder' => "Keep blank for auto generation"])?>
	</div>
    <div class = "col-sm-4">
    <?php //if(Yii::$app->user->can('admin')){
	       echo $form->field($modelsStockDistribution, 'source_branch')->dropDownList(
					ArrayHelper :: map(Branch::find()->where(['branch_active_status' => "y"])->all(),'id','branch_name'),
						 [
						          'prompt' => 'Source Branch',
								  'onchange'=>'$.post("index.php?r=distribution/stock-distribution/warehouses&id="+$(this).val()+"&wid=0", function(data) {
																$("select#stockdistribution-source_warehouse_id").html(data);
																 });
											  '

							]);
					/*}else{
                 $branch = Branch::findOne(['id' => Yii::$app->user->identity->branchs]);
                  echo $form->field($branch,'branch_name')->textInput(['readonly'=>true]);
                  $modelsStockDistribution->source_branch = $branch->id;
                  echo $form->field($modelsStockDistribution, 'source_branch')->hiddenInput()->label(false);

              }*/
				?>

    <?php //if(Yii::$app->user->can('admin')){
				echo $form->field($modelsStockDistribution, 'source_warehouse_id')->dropDownList(
					ArrayHelper :: map(Warehouse::find()->where(['warehouse_active_status' => "y"])->all(),'id','warehouse_name'),
						[
						          'prompt' => 'select warehouse',
								  'onchange'=>'$("select#stockdistribution-target_branch").val(" ");'

						])->label("source warehouse");
			/*}else{
				echo $form->field($modelsStockDistribution, 'source_warehouse_id')->dropDownList(
					ArrayHelper :: map(Warehouse::findAll(['branch_id' => $modelsStockDistribution->source_branch, 'warehouse_active_status' => "y"]),'id','warehouse_name'),
						[
						          'prompt' => 'select warehouse',
								  'onchange'=>'$("select#stockdistribution-target_branch").val(" ");'

						])->label("source warehouse");
			}*/?>
    </div>
    <div class = "col-sm-4" style = " float: right">
    <?= $form->field($modelsStockDistribution, 'target_branch')->dropDownList(
					ArrayHelper :: map(Branch::find()->where(['branch_active_status' => "y"])->all(),'id','branch_name'),
						 [
						          'prompt' => 'Target Branch',
								  'onchange'=>'$.post("index.php?r=distribution/stock-distribution/warehouses&id="+$(this).val()+"&wid="+$("#stockdistribution-source_warehouse_id").val(), function(data) {
																$("select#stockdistribution-target_warehouse_id").html(data);
																 });
											  '

				]); ?>
    <?= $form->field($modelsStockDistribution, 'target_warehouse_id')->dropDownList(
					ArrayHelper :: map(Warehouse::find()->where(['warehouse_active_status' => "y"])->all(),'id','warehouse_name'),
						[
						          'prompt' => 'select warehouse',

						])->label("target warehouse"); ?>
    </div>
    </div>

<!-------------------start dynamic form--------------------------------->
    <div class="panel panel-default">
        <div class="panel-heading"><h4><i class="glyphicon glyphicon-envelope"></i>Item</h4></div>
        <div class="panel-body">
             <?php DynamicFormWidget::begin([
                'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                'widgetBody' => '.container-items', // required: css class selector
                'widgetItem' => '.item', // required: css class
                'limit' => 4, // the maximum times, an element can be cloned (default 999)
                'min' => 1, // 0 or 1 (default 1)
                'insertButton' => '.add-item', // css class
                'deleteButton' => '.remove-item', // css class
                'model' => $modelsDistributedItem[0],
                'formId' => 'dynamic-form',
                'formFields' => [
                    'id',
		            'stock_distribution_id',
		            'item_id',
		            'item_uom',
		            'item_qty',
                ],
            ]); ?>

            <div class="container-items"><!-- widgetContainer -->
            	<div class="row">
            				<div class="col-sm-2"><label class="control-label">Item type</label></div>
                        	<div class="col-sm-2"><label class="control-label">Item name</label></div>
                        	<div class="col-sm-2"><label class="control-label">Uom</label></div>
                        	<div class="col-sm-1"></div>
                        	<div class="col-sm-2"><label class="control-label">Quantity</label></div>
                  </div>
            <?php foreach ($modelsDistributedItem as $i => $modelsDistributedItem): ?>
                <div class="item panel panel-default"><!-- widgetBody -->

                        <?php
                            // necessary for update action.
                            if (! $modelsDistributedItem->isNewRecord) {
                                echo Html::activeHiddenInput($modelsDistributedItem, "[{$i}]id");
                            }
                        ?>
                        <div class="row">

                        	<div class="col-sm-2">
                                <?php
                                 echo $form->field($modelsDistributedItem, "[{$i}]itemtype")->dropDownList(
								ArrayHelper :: map(ItemType::find()->all(),'id','item_type'),

								['prompt' => 'Select Item type',
								 'onchange' =>  '
                                                var itemid;


								 				$.post("index.php?r=distribution/stock-distribution/itemselect&id="+$(this).val(), function(data) {
																var j=id.split("-");
																var c=j[1];
                                                                flag = 1;

                                                            $("select#distributeditem-"+c+"-item_id").html(data);
                                                                itemid = $("#distributeditem-"+c+"-item_id").val();


                                                                for(count = 0; count < c ; count++){
                                                    if($("#distributeditem-"+c+"-item_id").val() == $("#distributeditem-"+count+"-item_id").val()){
                                                        flag = 0;
                                                        $("#distributeditem-"+c+"-item_id").val("select new one");
                                                    }
                                                }//to avoid item repetation

                                                        if(flag == 1){

								 								$.post("index.php?r=distribution/stock-distribution/uomdef&id="+itemid, function(data) {
																var j=id.split("-");
																var c=j[1];
																$("select#distributeditem-"+c+"-def_uom").html(data);

                                                        	$.post("index.php?r=distribution/stock-distribution/uomalt&id="+itemid,function(data) {
																var j=id.split("-");
																var c=j[1];
																$("select#distributeditem-"+c+"-alt_uom").html(data);
																});

																});
                                                        }
															 });


											 '
								])->label(false) ?>
                            </div>
                        <div class="col-sm-2">
                        <?= $form->field($modelsDistributedItem, "[{$i}]item_id")->dropDownList(
					     ArrayHelper :: map(Item::find()->where(['item_active_status' => "y"])->all(),'id','item_code'),
						 [
						          'prompt' => 'Select Items',
								  'onchange'=>'
                                            var j=id.split("-");
                                                   var c=j[1];
                                                   flag = 1;
                                                for(count = 0; count < c ; count++){
                                                    if($(this).val() == $("#distributeditem-"+count+"-item_id").val()){
                                                        alert("item is already present, select another one");
                                                        flag = 0;
                                                        $(this).val("select new one");
                                                    }
                                                }
                                        if(flag == 1)
                                        {
                                                    $.post("index.php?r=distribution/stock-distribution/uomalt&id="+$(this).val(), function(data) {
																var j=id.split("-");
																var c=j[1];
																$("select#distributeditem-"+c+"-alt_uom").html(data);
																});

											         $.post("index.php?r=distribution/stock-distribution/uomdef&id="+$(this).val(), function(data) {
																var j=id.split("-");
																var c=j[1];
																$("select#distributeditem-"+c+"-def_uom").html(data);
																});
                                        }
											  '

				]) ->label(false); ?>
                        </div>

                       <div class="col-sm-2">
                            <div class="row">
                                <?= $form->field($modelsDistributedItem, "[{$i}]def_uom")->dropDownList(
										ArrayHelper::map(Itemuom::findAll(['item_id'=>$modelsDistributedItem->item_id]),'uom_id','uom.uom_code'),
												[
													'prompt' => 'Select Uom',
												])->label(false); ?>
                            </div>
                            <div class="row">
                                <?= $form->field($modelsDistributedItem, "[{$i}]alt_uom")->dropDownList(
										ArrayHelper::map(Itemuom::findAll(['item_id'=>$modelsDistributedItem->item_id]),'uom_id','uom.uom_code'),
												[
													 'prompt' => 'Select Uom',
												])->label(false); ?>
                            </div>
						</div>

						<div class="col-sm-1">
							</div>

						<div class="col-sm-2">
                             <div class="row">
                                <?= $form->field($modelsDistributedItem, "[{$i}]def_qty")->textInput(['maxlength' => true])->label(false) ?>
                            </div>
                            <div class="row">
                                <?= $form->field($modelsDistributedItem, "[{$i}]alt_qty")->textInput(['maxlength' => true])->label(false) ?>
                            </div>
              			</div>



                        <div class="col-sm-2">
                            <button type="button" class="add-item btn btn-success btn-xs"><i class="glyphicon glyphicon-plus"></i></button>
                            <button type="button" class="remove-item btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
                        </div>
                        </div><!-- .row -->
                </div>
            <?php endforeach; ?>
            </div>
            <?php DynamicFormWidget::end(); ?>
        </div>
    </div>
<!-------------------end of dynamic form-------------------------------->




    <div class = "row">
    <div class = "col-sm-4" style = " float: right">
    <?= $form->field($modelsStockDistribution, 'stock_distribution_reason')->textArea(['maxlength' => true,'rows' => '6']) ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton($modelsStockDistribution->isNewRecord ? 'Create' : 'Update', ['class' => $modelsStockDistribution->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php if(!$modelsStockDistribution->sales_related) { ?>
<style type="text/css">
#s_order_no {
    display: none;
}
</style>
<?php } ?>


<?php
$script = <<< JS

$("#stockdistribution-sales_related").change(function() {
    if($(this).is(":checked")) {
        $("#s_order_no").show();
    } else {
        $("#s_order_no").hide();
    }
});

$("#dynamic-form").on("beforeSubmit", function() {
    if($("#stockdistribution-sales_related").is(":checked")) {
        if(!$("#stockdistribution-sales_order_no").val().length) {
            alert("Please enter Sales Order No.");
            return false;
        }
    }
});

JS;
$this->registerJs($script);
?>
