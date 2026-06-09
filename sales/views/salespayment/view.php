<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salespayment */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Salespayments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salespayment-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Cancel', ['cancel', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to cancel this item?',
                'method' => 'post',
            ],
        ]) ?>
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
            'sales_order_invoice_id',
            'sales_payment_mode',
            'sales_payment_date',
            'sales_payment_amt',
            'sales_payment_balance',
            'sales_payment_updated_by',
            'sales_payment_updated_on',
            'sales_payment_update_ops',
            'sales_payment_remarks',
        ],
    ]) ?>

</div>
