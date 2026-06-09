<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $modelsStockDistribution app\modules\distribution\models\StockDistribution */

$this->title = 'Update Stock Distribution: ' . ' ' . $modelsStockDistribution->id;
$this->params['breadcrumbs'][] = ['label' => 'Stock Distributions', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $modelsStockDistribution->id, 'url' => ['view', 'id' => $modelsStockDistribution->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="stock-distribution-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'modelsStockDistribution' => $modelsStockDistribution,
		'modelsDistributedItem' => $modelsDistributedItem,
    ]) ?>

</div>
