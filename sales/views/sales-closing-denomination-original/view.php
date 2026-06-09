<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesClosingDenomination */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Sales Closing Denominations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sales-closing-denomination-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'amount',
            'closed_by',
            'closing_date',
            'handover_to',
            'remark',
            'status',
            'accepted_by',
            'accepted_time',
            'escalated_to_accounts_time',
            'accounts_approved_by',
            'accounts_approved_time',
            'created_by',
            'created_date',
            'record_status',
        ],
    ]) ?>

</div>
