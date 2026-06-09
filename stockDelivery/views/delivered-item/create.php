<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\stockdelivery\models\DeliveredItem */

$this->title = 'Create Delivered Item';
$this->params['breadcrumbs'][] = ['label' => 'Delivered Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="delivered-item-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
