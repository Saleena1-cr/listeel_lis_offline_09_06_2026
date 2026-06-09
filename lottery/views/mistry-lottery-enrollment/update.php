<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\lottery\models\MistryLotteryEnrollment */

$this->title = 'Update Mistry Lottery Enrollment: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Mistry Lottery Enrollments', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="mistry-lottery-enrollment-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
