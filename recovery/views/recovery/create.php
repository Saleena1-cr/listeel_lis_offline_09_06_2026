<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\recovery\models\Recovery */

$this->title = 'Create Recovery';
$this->params['breadcrumbs'][] = ['label' => 'Recoveries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="recovery-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'query' => $query,
    ]) ?>

</div>
