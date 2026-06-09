<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\ItemTax */

$this->title = 'Update Item Tax: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Item Taxes', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="item-tax-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
