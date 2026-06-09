<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\MistryGrade */

$this->title = 'Create Mistry Grade';
$this->params['breadcrumbs'][] = ['label' => 'Mistry Grades', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-grade-create">

    <!-- <h1><?//= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
