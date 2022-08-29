<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesorder */

$this->title = 'Create Salesorder';
$this->params['breadcrumbs'][] = ['label' => 'Salesorders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesorder-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
    	'salesorder' => $salesorder,
		'salesitem' => $salesitem,
    ]) ?>

</div>
