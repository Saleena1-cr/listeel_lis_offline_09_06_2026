<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\data\Sort;
use yii\helpers\ArrayHelper;
use yii\widgets\Pjax;

use app\modules\setup\models\Branch;
use app\modules\setup\models\Warehouse;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;


/* @var $this yii\web\View */
/* @var $searchModel app\modules\lowstock\models\LowstockSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Stocks in Low';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-index">

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showPageSummary'=>true,
        'pjax'=>true,
        'striped'=>true,
        'hover'=>true,
        'panel'=>['type'=>'primary', 'heading'=>'Stock item'],

        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

            //'id',
            //'branch',
              [
            'attribute'=>'branch_id',
            'width'=>'250px',
            'value'=>function ($model, $key, $index, $widget) {
                return $model->branch->branch_name;
            },
            'filterType'=>GridView::FILTER_SELECT2,
            'filter'=>ArrayHelper::map(Branch::find()->orderBy('Branch_name')->asArray()->all(), 'id', 'branch_name'),
            'filterWidgetOptions'=>[
                'pluginOptions'=>['allowClear'=>true],
            ],
            'filterInputOptions'=>['placeholder'=>'Any category'],
            'group'=>true,  // enable grouping
            'subGroupOf'=>1 // supplier column index is the parent group
        ],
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
            'group'=>true,  // enable grouping
            'subGroupOf'=>1 // supplier column index is the parent group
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
            'group'=>true,  // enable grouping
            'subGroupOf'=>1 // supplier column index is the parent group
        ],
            [
                "attribute" => 'uom.uom_code',
                "label"     => 'Unit',
            ],
            'quantity',
            'item_reorder_qty',

        ],
    ]); ?>

</div>
