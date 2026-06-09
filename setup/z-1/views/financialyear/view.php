<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Financialyear */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Financialyears', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="financialyear-view">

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
            'financial_year_name',
            'financial_year_start_date',
            'financial_year_end_date',
            'financial_year_updated_by',
            'financial_year_updated_on',
            'financial_year_update_ops',
        ],
    ]) ?>

</div>
