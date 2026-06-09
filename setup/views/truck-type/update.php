<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\TruckType */

$this->title = 'Update Truck Type: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Truck Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="truck-type-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
