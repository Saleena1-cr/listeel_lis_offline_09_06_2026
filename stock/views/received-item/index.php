<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\stock\models\ReceivedItemSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Received Items';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="received-item-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Received Item', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'stock_receipt_id',
            'item_id',
            'warehouse_id',
            'def_item_uom',
            // 'def_item_qty',
            // 'received_item_updated_by',
            // 'received_item_updated_on',
            // 'received_item_update_ops',
            // 'alt_item_uom',
            // 'alt_item_qty',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
