<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $modelsStockReceipt app\modules\stock\models\StockReceipt */

$this->title = 'Add Opening Stock';
$this->params['breadcrumbs'][] = ['label' => 'Stock Receipts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-receipt-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'modelsStockReceipt' => $modelsStockReceipt,
		'modelsReceivedItem' =>  $modelsReceivedItem, 
    ]) ?>

</div>
