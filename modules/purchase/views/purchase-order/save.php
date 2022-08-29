<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $modelsPurchaseOrderInvoice app\modules\purchase\models\PurchaseOrderInvoice */

$this->title = $modelsPurchaseOrderInvoice->id;
$this->params['breadcrumbs'][] = ['label' => 'Purchase Order Invoices', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="purchase-order-invoice-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $modelsPurchaseOrderInvoice->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $modelsPurchaseOrderInvoice->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>
    
    

    <?= DetailView::widget([
        'modelsPurchaseOrderInvoice' => $modelsPurchaseOrderInvoice,
        'attributes' => [
            'id',
            'purchase_order_id',
            'account_id',
            'purchase_order_invoice_amount',
        ],
    ]) ?>

</div>