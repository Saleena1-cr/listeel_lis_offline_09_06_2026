<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\data\Sort;
use yii\helpers\ArrayHelper;

use app\modules\Distribution\models\Branch;
use app\modules\distribution\models\Warehouse;
use app\modules\setup\models\Item;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\stock\models\StockSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Stocks';
?>
<div class="stock-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showPageSummary'=>true,
        'pjax'=>true,
        'striped'=>true,
        'hover'=>true,
        'panel'=>['type'=>'primary', 'heading'=>'Stock item'],
        'exportConfig' => [
            GridView::CSV => [
                'filename' => 'Stock View',
                'mime' => 'application/csv',
            ],
            GridView::EXCEL => [
                'filename' => 'Stock View',
                'mime' => 'application/vnd.ms-excel',
            ],
            GridView::PDF => [
                'filename' => 'Stock View',
                'config' => [
                    'format' => 'A4',
                ]
            ],
        ],
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

            
            'id',

                [
                    'attribute'=>'warehouse_id',
                    'width'=>'250px',
                    'value'=>function ($model, $key, $index, $widget) {
                        return $model->warehouse->warehouse_name;
                    },
                    'filterType'=>GridView::FILTER_SELECT2,
                    'filter'=>ArrayHelper::map(Warehouse::find()->orderBy('warehouse_name')->asArray()->all(), 'id', 'warehouse_name'),
                    'filterWidgetOptions'=>[
                        'pluginOptions'=>['allowClear'=>true],
                    ],
                    'filterInputOptions'=>['placeholder'=>'Any category'],
                    // 'group'=>true,  // enable grouping
                    // 'subGroupOf'=>1 // supplier column index is the parent group
                ],
                [
                    'attribute'=>'item_id',
                    'width'=>'250px',
                    'value'=>function ($model, $key, $index, $widget) {
                        return $model->item->item_code;
                    },
                    'filterType'=>GridView::FILTER_SELECT2,
                    'filter'=>ArrayHelper::map(Item::find()->orderBy('item_code')->asArray()->all(), 'id', 'item_code'),
                    'filterWidgetOptions'=>[
                        'pluginOptions'=>['allowClear'=>true],
                    ],
                    'filterInputOptions'=>['placeholder'=>'Any category'],
                    // 'group'=>true,  // enable grouping
                    // 'subGroupOf'=>1 // supplier column index is the parent group
                ],
                [
                    "attribute" => 'uom.uom_code',
                    "label"     => 'Unit',
                ],
                
                [
                    'class' => '\kartik\grid\DataColumn',
                    'attribute' => 'quantity',
                    'pageSummary' => true
                ],
                [
                    'class' => '\kartik\grid\DataColumn',
                    'label' => 'Item Cost Price',
                    'value'=>function ($model, $key, $index, $widget) {
                        return $model->itemCost->item_cost_price;
                    },
                ],
                [
                    'label' => 'Total Value',
                    'value' => function($model) { 
                        return $model->quantity * $model->itemCost->item_cost_price ;
                    },
                    'pageSummary' => true
                ],

        ],
    ]); ?>

</div>
