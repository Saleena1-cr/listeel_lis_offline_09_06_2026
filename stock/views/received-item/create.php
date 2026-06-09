<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\stock\models\ReceivedItem */

$this->title = 'Create Received Item';
$this->params['breadcrumbs'][] = ['label' => 'Received Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="received-item-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
