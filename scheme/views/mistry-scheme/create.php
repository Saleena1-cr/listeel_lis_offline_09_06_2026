<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\scheme\models\MistryScheme */

$this->title = 'Create Scheme';
$this->params['breadcrumbs'][] = ['label' => 'Mistry Schemes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-scheme-create">

    <!-- <h1><?//= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
        'modelSchemePrizes' => $modelSchemePrizes
    ]) ?>

</div>
