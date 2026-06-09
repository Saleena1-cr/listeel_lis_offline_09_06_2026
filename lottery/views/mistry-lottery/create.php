<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\lottery\models\MistryLottery */

$this->title = 'Create Mistry Lottery';
$this->params['breadcrumbs'][] = ['label' => 'Mistry Lotteries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-lottery-create">

    <!-- <h1><?//= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
