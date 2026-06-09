<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\lottery\models\MistryLotteryEnrollment */

$this->title = 'Create Mistry Lottery Enrollment';
$this->params['breadcrumbs'][] = ['label' => 'Mistry Lottery Enrollments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-lottery-enrollment-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
