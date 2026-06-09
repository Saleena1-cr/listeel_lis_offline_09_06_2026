<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\recovery\models\Recovery */

$this->title = 'Update Recovery: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Recoveries', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="recovery-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
