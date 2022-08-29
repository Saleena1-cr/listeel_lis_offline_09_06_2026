<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\PurchasePayment */

$this->title = 'Create Purchase Payment';
$this->params['breadcrumbs'][] = ['label' => 'Purchase Payments', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Payment';
?>
<div class="purchase-payment-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_formPayment', [
    	'model' => $model,
        'modelsPurchasePayment' => $modelsPurchasePayment,
		'balance' => $balance,
    ]) ?>

</div>