<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\lottery\models\MistryLottery */

$this->title = 'Update Lottery: ' . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Mistry Lotteries', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="mistry-lottery-update">

    <!-- <h1><?//= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
