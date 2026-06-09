<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\stockDelivery\models\StockDelivery */

$this->title = 'Create Stock Delivery';
$this->params['breadcrumbs'][] = ['label' => 'Stock Deliveries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-delivery-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
                'modelsStockDelivery' => $modelsStockDelivery,
				'modelSalesOrder' => $modelSalesOrder,
                'modelsSalesItem' => $modelsSalesItem,
				'modelsDeliveredItem' =>   $modelsDeliveredItem,
    ]) ?>

</div>
