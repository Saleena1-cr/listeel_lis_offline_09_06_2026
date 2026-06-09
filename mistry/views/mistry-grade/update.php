<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\MistryGrade */

$this->title = 'Update Mistry Grade: ' . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Mistry Grades', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="mistry-grade-update">

    <!-- <h1><?//= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
