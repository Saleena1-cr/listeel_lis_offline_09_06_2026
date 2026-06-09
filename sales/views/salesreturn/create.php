<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesreturn */

$this->title = 'Create Salesreturn';
$this->params['breadcrumbs'][] = ['label' => 'Salesreturns', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesreturn-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
    				'salesorder' => $salesorder,
    				'salesitem' => $salesitem,
            	    'salesreturn' => $salesreturn,
            	    'salesreturnitem' => $salesreturnitem,
            	    //'salesorderinvoice' => $salesorderinvoice,
            	    //'salespayment' => $salespayment,
    ]) ?>


</div>
