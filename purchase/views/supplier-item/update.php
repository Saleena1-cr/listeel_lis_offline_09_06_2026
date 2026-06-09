<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\SupplierItem */

$this->title = 'Update Supplier Item: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Supplier Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="supplier-item-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
