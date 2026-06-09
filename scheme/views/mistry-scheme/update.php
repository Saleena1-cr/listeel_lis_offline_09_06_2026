<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\scheme\models\MistryScheme */

$this->title = 'Update Scheme: ' . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Mistry Schemes', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="mistry-scheme-update">

    <?= $this->render('_form', [
        'model' => $model,
        'modelSchemePrizes' => $modelSchemePrizes
    ]) ?>

</div>
