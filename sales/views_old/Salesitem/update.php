<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesitem */

$this->title = 'Update Salesitem: ' . ' ' . $model->sales_item_id;
$this->params['breadcrumbs'][] = ['label' => 'Salesitems', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->sales_item_id, 'url' => ['view', 'id' => $model->sales_item_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="salesitem-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
