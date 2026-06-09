<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\stock\models\StockReceipt */

$this->title = $modelsStockReceipt->id;
$this->params['breadcrumbs'][] = ['label' => 'Stock Receipts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-receipt-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $modelsStockReceipt->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $modelsStockReceipt->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $modelsStockReceipt,
        'attributes' => [
            'id',
            'financial_year',
            'stock_receipt_status',
            'stock_receipt_no',
            'purchase_order_id',
            'stock_receipt_truck_no',
            'branch_id',
            'stock_receipt_updated_by',
            'stock_receipt_updated_on',
            'stock_receipt_update_ops',
            'stock_receipt_remarks',
        ],
    ]) ?>

</div>
