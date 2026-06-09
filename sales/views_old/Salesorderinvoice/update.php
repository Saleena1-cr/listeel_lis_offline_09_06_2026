<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesorderinvoice */

$this->title = 'Update Salesorderinvoice: ' . ' ' . $model->sales_order_invoice_id;
$this->params['breadcrumbs'][] = ['label' => 'Salesorderinvoices', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->sales_order_invoice_id, 'url' => ['view', 'id' => $model->sales_order_invoice_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="salesorderinvoice-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
