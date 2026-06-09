<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\stockdelivery\models\DeliveredItem */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Delivered Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="delivered-item-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'stock_delivery_id',
            'item_id',
            'warehouse_id',
            'item_uom',
            'item_qty',
            'delivered_item_updated_by',
            'delivered_item_updated_on',
            'delivered_item_update_ops',
            'alt_item_uom',
            'alt_item_qty',
        ],
    ]) ?>

</div>
