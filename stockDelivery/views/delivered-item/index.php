<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\stockdelivery\models\DeliveredItemSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Delivered Items';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="delivered-item-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Delivered Item', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'stock_delivery_id',
            'item_id',
            'warehouse_id',
            'item_uom',
            // 'item_qty',
            // 'delivered_item_updated_by',
            // 'delivered_item_updated_on',
            // 'delivered_item_update_ops',
            // 'alt_item_uom',
            // 'alt_item_qty',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
