<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesorder */

if($salesorder->sales_order_status == "RSV")
	$this->title = "Create Reserve";
else {
	$this->title = 'Create Salesorder';
}


$this->params['breadcrumbs'][] = ['label' => 'Salesorders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
//$this->params['breadcrumbs'][] = $status;
?>
<div class="salesorder-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
            	    'salesorder' => $salesorder,
            	    'salesitem' => $salesitem,
            	    'salesorderinvoice' => $salesorderinvoice,
            	    'salespayment' => $salespayment,
    ]) ?>

</div>
