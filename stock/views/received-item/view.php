<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\stock\models\ReceivedItem */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Received Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="received-item-view">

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
            'stock_receipt_id',
            'item_id',
            'warehouse_id',
            'def_item_uom',
            'def_item_qty',
            'received_item_updated_by',
            'received_item_updated_on',
            'received_item_update_ops',
            'alt_item_uom',
            'alt_item_qty',
        ],
    ]) ?>

</div>
