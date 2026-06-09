<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesOrderOnline */

$this->title = 'Create Sales Order Online';
$this->params['breadcrumbs'][] = ['label' => 'Sales Order Onlines', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sales-order-online-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
