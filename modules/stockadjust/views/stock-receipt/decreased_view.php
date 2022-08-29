<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\stockadjust\models\StockReceipt */

$this->title = $modelD->adjust_no;
$this->params['breadcrumbs'][] = ['label' => 'Stock Decreased', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>



<p> <?= Html::a('goback', ['index'], ['class' => 'btn btn-primary']) ?> </p>

<?= DetailView::widget([
        'model' => $modelD,
        'attributes' => [
            'id',
            'stock_delivery_status',
            'adjust_no',
            'branch.branch_name',
            'stock_delivery_updated_by',
            'stock_delivery_updated_on',
            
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
                'item_qty',
                
            ],
            ]);
    } 
?>