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
	<div id="test">
<table id="test_table">
	<tr>
		<td>

        <?= $form->field($salesorder, "sales_order_no")->dropDownList(
				ArrayHelper::map(Item::find()->all(),'id','item_code'),
				[
					'prompt'=>'Select Item',
					'onchange'=>'',
				]);
			?>
		</td>
		<td>
        <?= $form->field($salesorder, "sales_order_no")->dropDownList(
				ArrayHelper::map(Item::find()->all(),'id','item_code'),
				[
					'prompt'=>'Select Item',
					'onchange'=>'',
				]);
			?>
		</td>
		<td>
	    	<div class="col-sm-2">
		        <a href="javascript:void(0);" id="addCF">Add</a>
	    	</div>
		</td>
	</tr>	
	</table>
   	</div>
    <?php ActiveForm::end(); ?>
    
    
    <table></table>
</div>
<?php
$script = <<< JS
//below is the fuction
var i = 1;
$("#addCF").click(function(){
$("table tr:first").clone().find("input").each(function() {
    $(this).attr('id',"123");
  }).end().appendTo("table");
});


JS;
$this->registerJs($script);


?>

