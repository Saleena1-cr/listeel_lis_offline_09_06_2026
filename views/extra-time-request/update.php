<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ExtraTimeRequest */

$this->title = 'Update Extra Time Request: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Extra Time Requests', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="extra-time-request-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
