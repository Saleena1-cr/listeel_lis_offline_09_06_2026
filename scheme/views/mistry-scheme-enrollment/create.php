<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\scheme\models\MistrySchemeEnrollment */

$this->title = 'Add Mistry to Scheme';
$this->params['breadcrumbs'][] = ['label' => 'Mistry Scheme Enrollments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-scheme-enrollment-create">

    <!-- <h1><?//= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
