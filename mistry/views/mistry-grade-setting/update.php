<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\MistryGradeSetting */

$this->title = 'Update Mistry Grade Setting: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Mistry Grade Settings', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="mistry-grade-setting-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
