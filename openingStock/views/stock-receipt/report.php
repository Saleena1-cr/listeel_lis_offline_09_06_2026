<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\data\Sort;
use yii\helpers\ArrayHelper;

use app\modules\setup\models\ItemType;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\stockManual\models\StockReceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Opening Stock Report';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-receipt-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

 <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showPageSummary'=>true,
        'pjax'=>true,
        'striped'=>true,
        'hover'=>true,
        'panel'=>['type'=>'primary', 'heading'=>'Opening Stock'],

        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

            [
                'attribute'=> 'item_type_id',
                'width'=>'250px',
                'value'=>function ($model, $key, $index, $widget) {
                            return $model->itemType->item_type;
                        },
                'filterType'=>GridView::FILTER_SELECT2,
                'filter'=>ArrayHelper::map(ItemType::find()->orderBy('id')->asArray()->all(), 'id', 'item_type'),
                'filterWidgetOptions'=>[
                    'pluginOptions'=>['allowClear'=>true],
                ],
                'filterInputOptions'=>['placeholder'=>'Any category'],
                'group'=>true,  // enable grouping
                'subGroupOf'=>1 // supplier column index is the parent group
            ],

            [
                'attribute'=> 'item_id',
                'width'=>'250px',
                'value'=>function ($model, $key, $index, $widget) {
                            return $model->item->item_code;
                        },
                'filterType'=>GridView::FILTER_SELECT2,
                'filter'=>ArrayHelper::map(Item::find()->orderBy('id')->asArray()->all(), 'id', 'item_code'),
                'filterWidgetOptions'=>[
                    'pluginOptions'=>['allowClear'=>true],
                ],
                'filterInputOptions'=>['placeholder'=>'Any category'],
                'group'=>true,  // enable grouping
                'subGroupOf'=>1 // supplier column index is the parent group
            ],

            [
                'attribute'=> 'def_item_uom',
                'width'=>'100px',
                'value'=>function ($model, $key, $index, $widget) {
                            return $model->uom->uom_code;
                        },
                'filterType'=>GridView::FILTER_SELECT2,
                'filter'=>ArrayHelper::map(Uom::find()->orderBy('id')->asArray()->all(), 'id', 'uom_code'),
                'filterWidgetOptions'=>[
                    'pluginOptions'=>['allowClear'=>true],
                ],
                'filterInputOptions'=>['placeholder'=>'Any category'],
                'group'=>true,  // enable grouping
                'subGroupOf'=>1 // supplier column index is the parent group
            ],

            'Total_Qty',

            'Total_AMOUNT',

            
                            [
                                'class' => '\kartik\grid\DataColumn',
                                'attribute' => 'Total_AMOUNT',
                                'pageSummary' => true
                            ],

            
        ],
    ]); ?>

</div>
