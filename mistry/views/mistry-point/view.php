<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\MistryPoint */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Mistry Points', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-point-view">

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
            'mistry_id',
            'client_details_project_id',
            'sales_order_id',
            'point',
            'original_point',
            'approval',
            'approval_taken_by',
            'approval_taken_date',
            'redeemed',
            'redeemed_date',
            'created_at',
            'updated_at',
        ],
    ]) ?>

</div>
