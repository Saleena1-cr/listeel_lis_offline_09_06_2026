<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\project\models\ProjectMistry */

$this->title = 'Update Project Mistry: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Project Mistries', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="project-mistry-update">

    <?= $this->render('update_form', [
        'model' => $model,
    ]) ?>

</div>
