<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Itemtype */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Itemtypes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="itemtype-view">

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
            'item_type',
            'item_type_active_status',
            'item_type_desc',
            'item_type_updated_by',
            'item_type_updated_on',
            'item_type_update_ops',
            'item_type_remarks',
			'item_igst_value',
        ],
    ]) ?>

</div>
