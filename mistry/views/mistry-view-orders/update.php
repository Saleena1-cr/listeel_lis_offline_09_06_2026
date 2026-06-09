<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\MistryViewOrders */

$this->title = 'Approve : ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Mistry View Orders Request', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="mistry-view-orders-update">

    <!-- <h3><?//= Html::encode($this->title) ?></h3> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
