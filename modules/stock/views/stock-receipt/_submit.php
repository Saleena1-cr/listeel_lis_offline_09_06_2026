
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\stock\models\PurchaseOrderSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="purchase-order-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>



	
	<div class="row">
		<div class="col-sm-2">
			Purchase Order No. :
		</div>
    	<div class="col-sm-2">
  			<?= $form->field($model, 'purchase_order_no') ->textInput(['maxlength' => true])->label(false) ?>
    	</div>
    	<div class="col-sm-1">
        	<?= Html::submitButton($model->isNewRecord ? 'Submit' : 'Submit', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    	</div>
    	<div class="col-sm-4" style="color: red">
        	<?php if(isset($model->purchase_order_no)) echo $model->purchase_order_no." Sorry, Purchase Order No. doesn't exist !"; ?>
    	</div>
    </div>



    <?php ActiveForm::end(); ?>

</div>
