<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $modelsStockReceipt app\modules\stock\models\StockReceipt */

$this->title = 'Update Stock Receipt: ' . ' ' . $modelsStockReceipt->id;
$this->params['breadcrumbs'][] = ['label' => 'Stock Receipts', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $modelsStockReceipt->id, 'url' => ['view', 'id' => $modelsStockReceipt->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="stock-receipt-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'modelsStockReceipt' => $modelsStockReceipt,
		'modelPurchaseOrder' => $modelPurchaseOrder,
		'modelsReceivedItem' =>  $modelsReceivedItem, 
		'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
        
    ]) ?>

</div>
