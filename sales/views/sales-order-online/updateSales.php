<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use wbraganca\dynamicform\DynamicFormWidget;

use app\modules\sales\models\Item;
use app\modules\sales\models\Itemuom;
use app\modules\sales\models\Uom;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesOrderOnline */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="sales-item-online-confirm">
	<div class='col-sm-12'>
	
		<div class='' style='padding-top:15px; padding-bottom:15px;'>
			
			<h4 class="modal-title" id="exampleModalLabel">Update Negotiation Price <span style='color:red'>&#42;</span><small><button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button></small></h4>
			
			
		</div>
		<?php $form = ActiveForm::begin(); ?>
		<?= $form->field($model, 'remark')->hiddenInput(['maxlength' => true])->label(false) ?>
		
		
		<div class="panel panel-default">
        <div class="panel-heading" style='padding: 0 15px;'><h4><i class="glyphicon glyphicon-envelope"></i> Sales Item</h4></div>
        <div class="panel-body" style='padding: 10px 15px 0 15px;'>
             <?php DynamicFormWidget::begin([
                'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                'widgetBody' => '.container-items', // required: css class selector
                'widgetItem' => '.item', // required: css class
                'limit' => 4, // the maximum times, an element can be cloned (default 999)
                'min' => 1, // 0 or 1 (default 1)
                'insertButton' => '.add-item', // css class
                'deleteButton' => '.remove-item', // css class
                'model' => $modelsItems[0],
                'formId' => 'dynamic-form',
                'formFields' => [
                    'product_id',
                    'price',
                    'amount',
                    'quantity',
                ],
            ]); ?>

            <div class="container-items"><!-- widgetContainer -->
				<div class="panel-body" style='padding: 0 10px 10px 10px;'>
					<div class="row">
						<div class="col-sm-1">
							<strong>Sl. No.</strong>
						</div>
						<div class="col-sm-3">
							<strong>Product Name</strong>
						</div>
						
						<div class="col-sm-2">
							<strong>Product Price</strong>
						</div>
						
						<div class="col-sm-2">
							<strong>Negotiated Amount</strong>
						</div>
						
						<div class="col-sm-2">
							<strong>Quantity</strong>
						</div>
						
					</div>
				</div>
            <?php 
			$x = 0;
			foreach ($modelsItems as $i => $modelItem): ?>
                <div class="item panel panel-default"><!-- widgetBody -->
                    
                    <div class="panel-body" style='padding: 10px 10px 0 10px;'>
						
                        <?php
                            // necessary for update action.
                            if (! $modelItem->isNewRecord) {
                                echo Html::activeHiddenInput($modelItem, "[{$i}]id");
                            }
                        ?>
                        
                        <div class="row">
							<div class="col-sm-1">
								<?php $x++ ?>
								<input type='text' class='form-control' value='<?= $x ?>' readonly=true>
							</div>
							<div class="col-sm-3">
							<?php 
								$item = Item::find()->where(['id' => $modelItem->product_id ])->one();
								$product_id = $item->id;
								
								/* $uom_id = $item->item_def_uom;
								$uom = Uom::findOne(['id' => $uom_id ]);
								if( $uom_id == 0 || $uom_id == "0" ) {
									$uom_id = $item->item_def_uom;
								} */
								$uom_id = $item->item_def_uom;
								$itemuom = Itemuom::findOne(['item_id' =>$product_id, 'uom_id'=> $uom_id]); 
								$sales_price = $itemuom->item_sales_price;
								
								
								$modelItem->product_name = $item->item_code ;
								echo $form->field($modelItem, "[{$i}]product_name")->textInput(['maxlength' => true, 'readonly' => true])->label(false);
							?>
							<?= $form->field($modelItem, "[{$i}]product_id")->hiddenInput(['maxlength' => true])->label(false) ?>
							</div>
                            <div class="col-sm-2">
                                <?= $form->field($modelItem, "[{$i}]price")->textInput(['maxlength' => true, 'readonly' => true])->label(false) ?>
                            </div>
                            <div class="col-sm-2">
                                <?= $form->field($modelItem, "[{$i}]amount")->textInput(['maxlength' => true])->label(false) ?>
                            </div>
							<div class="col-sm-2">
                                <?= $form->field($modelItem, "[{$i}]quantity")->textInput(['maxlength' => true, 'readonly' => true])->label(false) ?>
                            </div>
                        </div><!-- .row -->
                      
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
            <?php DynamicFormWidget::end(); ?>
        </div>
		</div>
		
		<div class="form-group">
			<?= Html::submitButton($model->isNewRecord ? 'Create' : 'Submit', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
		</div>

    <?php ActiveForm::end(); ?>
	</div>
	<div class='clearfix'></div>
</div>