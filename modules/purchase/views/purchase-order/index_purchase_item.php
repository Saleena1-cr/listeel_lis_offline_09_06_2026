<?php

use yii\helpers\Html;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\purchase\models\PurchaseOrderItemSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Purchase Order Items';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="purchase-order-item-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Purchase Order Item', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'purchase_order_id',
            'item_id',
            'purchase_order_item_uom',
            'purchase_order_item_qty',
            // 'purchase_order_item_rate',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
