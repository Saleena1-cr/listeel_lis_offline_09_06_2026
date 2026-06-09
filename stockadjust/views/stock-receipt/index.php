<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\data\Sort;
use yii\helpers\ArrayHelper;

use app\modules\setup\models\Branch;
use app\modules\stockadjust\models\StockDeliverySearch;
use app\modules\stockadjust\models\StockDelivery;
use app\modules\stockadjust\models\ReceivedItem;
use app\modules\stockadjust\models\StockReceiptSearch;
use app\modules\stockadjust\models\StockReceipt;


/* @var $this yii\web\View */
/* @var $searchModel app\modules\stockadjust\models\StockReceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Stock Increased';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="stock-receipt-index">
    <div class = "row">

        <p>
            <?= Html::a('Add Stock', ['increased'], ['class' => 'btn btn-success']) ?>
            <?= Html::a('Remove Stock', ['decreased'], ['class' => 'btn btn-danger']) ?>
        </p>
    </div>
    <div class="row">
        <div class = "col-sm-6">
            <h1><?= Html::encode($this->title) ?></h1>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'pjax'=>true,
                'striped'=>true,
                'condensed' => true,
                'hover'=>true,
                'panel'=>['type'=>'primary', 'heading'=>'Stock item'],

                'columns' => [
                   ['class' => 'kartik\grid\SerialColumn'],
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
                    'stock_receipt_no',

                    [
                        'header'=>'Action',
                        'headerOptions' => ['width' => '80'],

                        'content' => function($model, $key, $index, $column){
                                        
                                            return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['increased_view', 'id' => $model->id]);
                                                   
                                        },
                    ],
                ],
            ]); ?>
        </div>

        <div class = "col-sm-6"> 

            
        <h1><?php $this->title = 'Stock Decreased';
                  echo Html::encode($this->title) 
                  ?>
        </h1>
        <?= GridView::widget([
            'dataProvider' => $dataProviderDel,
            'filterModel' => $searchModelDel,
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
        </div>
    </div>
</div>

