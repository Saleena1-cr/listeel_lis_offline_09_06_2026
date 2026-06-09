<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\OnlineSalesComplete */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Online Sales Completes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="online-sales-complete-view">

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
            'sales_order_id',
            'truck_id',
            'driver_id',
            'status',
            'remark',
            'created_by',
            'created_date',
            'updated_on',
        ],
    ]) ?>

</div>
