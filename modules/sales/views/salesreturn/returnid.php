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
/* @var $this yii\web\View */
/* @var $salesorder app\modules\sales\models\Salesorder */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="salesorder-form" style="margin: 50px auto auto 50px;">

    <?php $form = ActiveForm::begin([
    	//'id' => 'dynamic-form',
	    'options' => [
	                'class' => 'form',
	                //'enctype' => 'multipart/form-data'
	                ],
	    ]); ?>
	<div class="row">
		<div class="col-sm-2">
			Sales Order No. :
		</div>
    	<div class="col-sm-2">
  			<?= $form->field($salesorder, 'sales_order_no')->textInput(['maxlength' => true])->label(false) ?>
    	</div>
    	<div class="col-sm-1">
        	<?= Html::submitButton($salesorder->isNewRecord ? 'Submit' : 'Submit', ['class' => $salesorder->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    	</div>
    	<div class="col-sm-4" style="color: red">
        	<?php if(isset($salesorder->sales_order_no)) echo $salesorder->sales_order_no." Sorry, Sales Order No. doesn't exist !"; ?>
    	</div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
