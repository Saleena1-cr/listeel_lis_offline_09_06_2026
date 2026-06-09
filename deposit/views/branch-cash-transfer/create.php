<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\BranchCashTransfer */

$this->title = 'Create Branch Cash Transfer';
$this->params['breadcrumbs'][] = ['label' => 'Branch Cash Transfers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="branch-cash-transfer-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
