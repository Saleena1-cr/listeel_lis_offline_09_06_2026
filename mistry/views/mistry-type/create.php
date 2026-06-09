<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\MistryType */

$this->title = 'Create Mistry Type';
$this->params['breadcrumbs'][] = ['label' => 'Mistry Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-type-create">

    <!-- <h2><?//= Html::encode($this->title) ?></h2> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
