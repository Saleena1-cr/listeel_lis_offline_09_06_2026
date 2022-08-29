<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

use app\modules\sales\models\Item;
use app\modules\sales\models\Itemuom;
use app\modules\sales\models\Uom;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesOrderOnline */

$this->title = $model->id;

?>
<div class="sales-order-online-view">

    <h1><?= Html::encode($this->title) ?></h1>

	<div class=''>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'client_id',
            'date',
            'description',
        ],
    ]) ?>
	</div>
	
	<div class='col-sm-offset-2 col-sm-8'>
		<table class='table table-bordered table-striped'>
			<tr>
				<th>Sl. No.</th>
				<th>Product Name</th>
				<th>Product Price</th>
				<th>Negotiate Price</th>
				<th>Quantity</th>
			</tr>
			
		<?php
		$i = 1;
		foreach ( $salesItemDetail as $sales ) {
?>
		
			<tr>
				<td><?= $i ?></td>
				<td>
				<?php 
				$item = Item::find()->where(['id' => $sales->product_id ])->one();
				$product_id = $item->id;
				
				/* $uom_id = $item->item_def_uom;
				$uom = Uom::findOne(['id' => $uom_id ]);
				if( $uom_id == 0 || $uom_id == "0" ) {
					$uom_id = $item->item_def_uom;
				} */
				$uom_id = $item->item_def_uom;
				$itemuom = Itemuom::findOne(['item_id' =>$product_id, 'uom_id'=> $uom_id]); 
				$sales_price = $itemuom->item_sales_price;
				
				
				echo $item->item_code ;
				?>
				</td>
		
			
			
				
				<td><?= $sales_price ?></td>
		
			
			
				<td>
				<?php 
				echo $sales->price;
				echo '<span style="margin-left:10px;">';
				echo Html::a('Update Price', ['price-update', 'id' => $sales->id], ['class' => 'btn btn-info',  'data-toggle' => "modal", 'data-target' => "#updateModal"]);
				echo '</span>';
				?>
				<!-- Modal -->
					<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-sm" role="document">
							<div class="modal-content">
						  
								<div class="modal-body">
								<?php
								echo "<div id='modalContent'><div style='text-align:center'><img src='".Yii::$app->request->baseUrl ."/img/loader.gif' width='100'></div></div>";
								?>
								</div>
							</div>
						</div>
					</div>
				</td>
			
				<td><?= $sales->quantity ?></td>
		
		
<?php	
			$i++;
		}
?>
			<tr>
				<td colspan='3'></td>
				<td>
				<?php
					echo Html::a('Submit Updated Price', ['update-sales', 'id' => $sales->id], ['class' => 'btn btn-danger']);
				?>
					<!-- Modal -->
					<div class="modal fade" id="submitModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
						  
								<div class="modal-body">
								<?php
								echo "<div id='modalContent'><div style='text-align:center'><img src='".Yii::$app->request->baseUrl ."/img/loader.gif' width='100'></div></div>";
								?>
								</div>
							</div>
						</div>
					</div>
				</td>
				<td></td>
			</tr>
		</table>
	</div>

</div>