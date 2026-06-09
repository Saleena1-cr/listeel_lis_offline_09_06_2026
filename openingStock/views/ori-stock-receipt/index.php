<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\openingStock\models\StockReceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Stock Receipts';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-receipt-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Stock Receipt', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'financial_year',
            'stock_receipt_status',
            'stock_receipt_no',
            'purchase_order_id',
            // 'stock_receipt_truck_no',
            // 'branch_id',
            // 'stock_receipt_updated_by',
            // 'stock_receipt_updated_on',
            // 'stock_receipt_update_ops',
            // 'stock_receipt_remarks',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
