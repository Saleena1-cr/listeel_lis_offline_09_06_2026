<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\stockadjust\models\StockReceipt */

$this->title = $modelD->stock_receipt_no;
$this->params['breadcrumbs'][] = ['label' => 'Stock Increased', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>



<p> <?= Html::a('goback', ['index'], ['class' => 'btn btn-primary']) ?> </p>

<?= DetailView::widget([
        'model' => $modelD,
        'attributes' => [
            'stock_receipt_status',
            'stock_receipt_no',
            'branch.branch_name',
            'stock_receipt_updated_by',
            'stock_receipt_updated_on',
            'stock_receipt_remarks',
        ],
    ]) ?>

<?php 
    foreach ($modelDitem as $key ) 
    {

        echo DetailView::widget([
            'model' => $key,
            'attributes' => [
                'warehouse.warehouse_name',
                'item.item_code',
                'itemUom.uom_code',
                'def_item_qty',
                
            ],
            ]);
    } 
?>