<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesitem */

$this->title = $model->sales_item_id;
$this->params['breadcrumbs'][] = ['label' => 'Salesitems', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesitem-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->sales_item_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->sales_item_id], [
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
            'sales_item_id',
            'sales_order_id',
            'item_id',
            'sales_item_uom',
            'sales_item_qty',
            'sales_item_price',
            'discount_type',
            'sales_item_discount_value',
            'sales_item_updated_by',
            'sales_item_updated_on',
            'sales_item_update_ops',
            'sales_item_tax',
        ],
    ]) ?>

</div>
