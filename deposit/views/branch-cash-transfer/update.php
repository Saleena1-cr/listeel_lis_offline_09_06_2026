<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\BranchCashTransfer */

$this->title = 'Update Branch Cash Transfer: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Branch Cash Transfers', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="branch-cash-transfer-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
