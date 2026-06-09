<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\PurchasePayment */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Purchase Payments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="purchase-payment-view">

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
            'purchase_invoice_id',
            'financial_year_id',
            'purchase_payment_mode',
            'purchase_payment_date',
            'purchase_payment_amt',
            'purchase_payment_balance',
            'purchase_payment_updated_by',
            'purchase_payment_updated_on',
            'purchase_payment_update_ops',
            'purchase_payment_remarks',
        ],
    ]) ?>

</div>
