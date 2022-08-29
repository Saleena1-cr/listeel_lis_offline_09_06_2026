<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\data\Sort;
use yii\helpers\ArrayHelper;

use app\modules\setup\models\Branch;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\stockDelivery\models\StockDeliverySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Stock Decreased';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-delivery-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax'=>true,
        'striped'=>true,
        'hover'=>true,
        'condensed' => true,
        'panel'=>['type'=>'primary', 'heading'=>'Stock item'],

        'columns' => [
            //['class' => 'kartik\grid\SerialColumn'],
            //'financialYear.financial_year_name',
            [
            'attribute'=>'branch_id',
            'width'=>'210px',
            'value'=>function ($model, $key, $index, $widget) {
                return $model->branch->branch_name;
            },
            'filterType'=>GridView::FILTER_SELECT2,
            'filter'=>ArrayHelper::map(Branch::find()->orderBy('branch_name')->asArray()->all(), 'id', 'branch_name'),
            'filterWidgetOptions'=>[
                'pluginOptions'=>['allowClear'=>true],
            ],
            'filterInputOptions'=>['placeholder'=>'Any category'],
            'group'=>true,  // enable grouping
            'subGroupOf'=>1 // supplier column index is the parent group
            ],

            'adjust_no',

            [
                        'header'=>'Action',
                        'headerOptions' => ['width' => '80'],

                        'content' => function($model, $key, $index, $column){
                                        
                                            return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['decreased_view', 'id' => $model->id]);
                                                   
                                        },
            ],
        ],
    ]); ?>