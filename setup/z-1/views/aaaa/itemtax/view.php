<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\ItemTax */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Item Taxes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="item-tax-view">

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
            'item_tax_active_status',
            'item_type_id',
            'item_tax_id',
            'item_tax_value',
            'item_tax_updated_by',
            'item_tax_updated_on',
            'item_tax_update_ops',
            'item_tax_remarks',
        ],
    ]) ?>

</div>
