<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\WarehouseSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Warehouses';
?>


<div class="warehouse-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'warehouse_code',
            'warehouse_name',
            'warehouse_location',
             /*[
                "attribute" => 'branch_id',
                "value"     => 'branch.branch_name',
                "label"     => 'Branch',
            ],*/
            'warehouse_active_status',

           [
                        'header'=>'Action',
                        'headerOptions' => ['width' => '80'],

                        'content' => function($model, $key, $index, $column){
                                            return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['warehouse/view', 'id' => $model->id])
                                                    . Html::a(' '). Html::a('<span class="glyphicon glyphicon-asterisk"></span>',['warehouse/update', 'id' => $model->id])
                                                        . Html::a(' ');

                                        },
        ],
        ],
    ]); ?>

</div>
