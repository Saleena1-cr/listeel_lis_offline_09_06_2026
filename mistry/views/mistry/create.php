<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\Mistry */

$this->title = 'Create Mistry';
$this->params['breadcrumbs'][] = ['label' => 'Mistries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-create">

    <!-- <h1><?//= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
