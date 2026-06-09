<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\scheme\models\MistrySchemeEnrollment */

$this->title = 'Update Mistry Scheme Enrollment: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Mistry Scheme Enrollments', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="mistry-scheme-enrollment-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
