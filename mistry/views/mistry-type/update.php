<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\MistryType */

$this->title = 'Update Mistry Type: ' . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Mistry Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="mistry-type-update">

    <!-- <h2><?//= Html::encode($this->title) ?></h2> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
