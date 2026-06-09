<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\ReserveditemSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Reserveditems';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="reserveditem-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Reserveditem', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'reserved_id',
            'item_id',
            'uom_id',
            'quantity',
            // 'reserved_item_updated_by',
            // 'reserved_item_updated_on',
            // 'reserved_item_update_ops',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
