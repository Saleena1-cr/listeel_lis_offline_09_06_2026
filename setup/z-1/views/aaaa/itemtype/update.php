<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\ItemType */

$this->title = 'Update Item Type: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Item Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="item-type-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
