<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\MistryGradeSetting */

$this->title = 'Create Mistry Grade Setting';
$this->params['breadcrumbs'][] = ['label' => 'Mistry Grade Settings', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-grade-setting-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
