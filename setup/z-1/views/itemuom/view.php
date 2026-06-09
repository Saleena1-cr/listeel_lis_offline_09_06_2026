<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Itemuom */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Itemuoms', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="itemuom-view">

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
            'item_id',
            'uom_id',
            'item_reorder_qty',
            'item_sales_price',
            'item_show_price',
            'item_cost_price',
            'item_updated_by',
            'item_updated_on',
            'item_update_ops',
            'item_remarks',
        ],
    ]) ?>

</div>
