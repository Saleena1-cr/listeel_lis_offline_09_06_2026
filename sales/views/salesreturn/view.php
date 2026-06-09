<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesreturn */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Salesreturns', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesreturn-view">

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
            'sales_order_id',
            'sales_return_amount',
            'sales_return_updated_on',
            'sales_return_updated_by',
            'sales_return_update_ops',
            'sales_return_remarks',
        ],
    ]) ?>

</div>
