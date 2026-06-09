<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\SalesOrderStatsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Sales Order Status';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sales-order-stats-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            [
                'attribute'=>'order_id',
                'group'=>true,
            ],
            'old_status',
            'old_updated_time',
            [
                'attribute'=>'status',
                'label'=>'New Status',
            ],
            [
                'attribute'=>'updated_time',
                'label'=>'New Updated Time',
            ],
            'updated_by',

            //['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
