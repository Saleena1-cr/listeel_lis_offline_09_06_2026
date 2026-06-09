<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\project\models\ClientDetailsMistryProject */

$this->title = 'Create Client Details Mistry Project';
$this->params['breadcrumbs'][] = ['label' => 'Client Details Mistry Projects', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="client-details-mistry-project-create">

    <!-- <h1><?//= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
