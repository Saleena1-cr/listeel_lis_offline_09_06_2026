<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\openingStock\models\StockReceipt */

$this->title = 'Update Stock Receipt: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Stock Receipts', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="stock-receipt-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
