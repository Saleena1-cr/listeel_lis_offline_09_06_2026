<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\PurchaseOrderInvoice */

$this->title = 'Create Purchase Order Invoice';
$this->params['breadcrumbs'][] = ['label' => 'Purchase Order Invoices', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="purchase-order-invoice-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
