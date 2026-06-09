<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salespayment */

$this->title = 'Update Salespayment: ' . ' ' . $model->sales_payment_id;
$this->params['breadcrumbs'][] = ['label' => 'Salespayments', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->sales_payment_id, 'url' => ['view', 'id' => $model->sales_payment_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="salespayment-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
