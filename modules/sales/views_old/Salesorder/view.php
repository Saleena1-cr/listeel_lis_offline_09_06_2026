<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesorder */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Salesorders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesorder-view">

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
            'financial_year_id',
            'branch_id',
            'sales_order_no',
            'sales_order_status',
            'customer_id',
            'sales_order_show_tax',
            'sales_order_transport_charge',
            'sales_order_discount_amt',
            'sales_order_net_total',
            'sales_order_net_balance',
            'sales_order_updated_by',
            'sales_order_updated_on',
            'sales_order_update_ops',
            'sales_order_remarks',
        ],
    ]) ?>

</div>
