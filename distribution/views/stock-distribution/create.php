<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $modelsStockDistribution app\modules\distribution\models\StockDistribution */

$this->title = 'Create Stock Distribution';
$this->params['breadcrumbs'][] = ['label' => 'Stock Distributions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-distribution-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'modelsStockDistribution' => $modelsStockDistribution,
        'modelsDistributedItem' => $modelsDistributedItem,
    ]) ?>

</div>
