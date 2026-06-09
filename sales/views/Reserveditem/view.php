<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Reserveditem */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Reserveditems', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="reserveditem-view">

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
            'reserved_id',
            'item_id',
            'uom_id',
            'quantity',
            'reserved_item_updated_by',
            'reserved_item_updated_on',
            'reserved_item_update_ops',
        ],
    ]) ?>

</div>
