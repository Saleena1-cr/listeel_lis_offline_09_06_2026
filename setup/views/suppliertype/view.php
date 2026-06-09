<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Suppliertype */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Suppliertypes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="suppliertype-view">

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
            'supplier_type_active_status',
            'supplier_type',
            'supplier_type_desc',
            'supplier_type_updated_by',
            'supplier_type_updated_on',
            'supplier_type_update_ops',
            'supplier_type_remarks',
        ],
    ]) ?>

</div>
