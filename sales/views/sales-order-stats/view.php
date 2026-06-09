<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\SalesOrderStats */

$this->title = $model->order_id;
$this->params['breadcrumbs'][] = ['label' => 'Sales Order Status', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sales-order-stats-view">

    <h1><?= Html::encode($this->title) ?></h1>

   

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'order_id',
            'status',
            'updated_by',
            'updated_time',
            'old_updated_time',
            'old_status',
        ],
    ]) ?>

</div>
