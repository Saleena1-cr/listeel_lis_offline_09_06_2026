<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\ExtraTimeRequest */

$this->title = 'Create Extra Time Request';
$this->params['breadcrumbs'][] = ['label' => 'Extra Time Requests', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="extra-time-request-create">

    <!-- <h1><?//= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
