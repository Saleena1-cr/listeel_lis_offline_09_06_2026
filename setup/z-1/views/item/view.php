<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Item */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="item-view">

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
            'item_code',
            'item_active_status',
            'item_desc',
            'item_manufacturer',
            'supplier_id',
            'item_brand',
            'item_type_id',
            'item_def_uom',
            'item_is_packed',
            'item_pcs_per_pack',
            'item_taxable_ind',
            'item_updated_by',
            'item_updated_on',
            'item_update_ops',
            'item_remarks',
        ],
    ]) ?>

</div>
