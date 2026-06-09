<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Itemtax */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Itemtaxes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="itemtax-view">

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

        <?= Html::a('Go Back', ['index'], ['class' => 'btn btn-info']) ?>

    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'item_tax_active_status',
            'itemType.item_type',
            'item_tax_id',
            'item_tax_value',
            'item_tax_updated_by',
            'item_tax_updated_on',
            'item_tax_update_ops',
            'item_tax_remarks',
        ],
    ]) ?>

</div>
