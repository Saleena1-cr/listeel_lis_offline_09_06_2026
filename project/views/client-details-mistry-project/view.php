<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\project\models\ClientDetailsMistryProject */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Client Details Mistry Projects', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="client-details-mistry-project-view">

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
            'client_details_id',
            'name',
            'start_date',
            'end_date',
            'project_status',
            'status',
            'created_at',
            'updated_at',
        ],
    ]) ?>

</div>
