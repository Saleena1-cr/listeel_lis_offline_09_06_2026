<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesorder */

$this->title = 'Update Salesorder: ' . ' ' . $salesorder->id;
$this->params['breadcrumbs'][] = ['label' => 'Salesorders', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $salesorder->id, 'url' => ['view', 'id' => $salesorder->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="salesorder-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
            	    'salesorder' => $salesorder,
            	    'salesitem' => $salesitem,
            	    'salesorderinvoice' => $salesorderinvoice,
            	    'salespayment' => $salespayment,
    ]) ?>

</div>
