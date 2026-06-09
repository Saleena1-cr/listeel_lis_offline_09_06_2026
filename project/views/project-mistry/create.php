<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\project\models\ProjectMistry */

$this->title = 'Add Mistry to Project';
$this->params['breadcrumbs'][] = ['label' => 'Project Mistries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="project-mistry-create">



    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
