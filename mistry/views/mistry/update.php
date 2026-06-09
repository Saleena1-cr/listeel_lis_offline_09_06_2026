<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\Mistry */

$this->title = 'Update Mistry: ' . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Mistries', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="mistry-update">

    <!-- <h1><?//= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
