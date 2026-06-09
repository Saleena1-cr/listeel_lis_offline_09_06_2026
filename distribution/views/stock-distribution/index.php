<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\data\Sort;
use yii\helpers\ArrayHelper;

use app\modules\setup\models\Branch;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\distribution\models\StockDistributionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Stock Distributions';
?>
<div class="stock-distribution-index">

    <h1><?= Html::encode($this->title) ?></h1>
   <div>
    <div class="row">
    <p>
        <?= Html::a('Create Stock Distribution', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    </div>

	<div class="row">
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
		'rowOptions'=>function($model){
        						if($model->status == "CAN")
								  {
								  	return ['class' => 'danger'];
								  }
								  else if($model->status != "CAN" && $model->status != "NEW")
                                  {
                                    return ['style' => 'background-color:#09F763'];
                                  }
          			},
         'showPageSummary'=>true,
        'pjax'=>true,
        'striped'=>true,
        'hover'=>true,
        'panel'=>['type'=>'primary', 'heading'=>'Stock item'],

        'columns' => [
            //['class' => 'kartik\grid\SerialColumn'],

            // 'id',
            //'financialYear.financial_year_name',
			//'status',
            [
            'attribute'=>'source_branch',
            'width'=>'210px',
            'value'=>function ($model, $key, $index, $widget) {
                return $model->sourceBranch ? $model->sourceBranch->branch_name : '-';
            },
            'filterType'=>GridView::FILTER_SELECT2,
            'filter'=>ArrayHelper::map(Branch::find()->orderBy('branch_name')->asArray()->all(), 'id', 'branch_name'),
            'filterWidgetOptions'=>[
                'pluginOptions'=>['allowClear'=>true],
            ],
            'filterInputOptions'=>['placeholder'=>'Any category'],
            'group'=>true,  // enable grouping
             'group'=>true,  // enable grouping
            'subGroupOf'=>1 // supplier column index is the parent group
            ],

            [
            'attribute'=>'target_branch',
            'width'=>'210px',
            'value'=>function ($model, $key, $index, $widget) {
                return $model->targetBranch->branch_name;
            },
            'filterType'=>GridView::FILTER_SELECT2,
            'filter'=>ArrayHelper::map(Branch::find()->orderBy('branch_name')->asArray()->all(), 'id', 'branch_name'),
            'filterWidgetOptions'=>[
                'pluginOptions'=>['allowClear'=>true],
            ],
            'filterInputOptions'=>['placeholder'=>'Any category'],
            'group'=>true,  // enable grouping
             'group'=>true,  // enable grouping
            'subGroupOf'=>1 // supplier column index is the parent group
            ],

			'distribution_no',
			[
				'attribute'=>'status',
				'filter' =>['REQ'=>'Request','PRO'=>'Process','SUB'=>'Submit','TFR'=>'Transfer','AKW'=>'Aknowledge','REJ'=>'Rejected'],
			],

			 /*[
			    'attribute'=> 'sourceWarehouse.warehouse_name',
	            'label'=>'Source Warehouse',
			 ],*/
			 /*[
			    'attribute'=>'targetWarehouse.warehouse_name',
	            'label'=>'Target Warehouse',
			 ],*/

           // 'stock_distribution_updated_by',
           // 'stock_distribution_updated_on',
           // 'stock_distribution_update_ops',
           // 'stock_distribution_reason',


             [
	            'header'=>'Action',
	            'headerOptions' => ['width' => '80'],

				'content' => function($model, $key, $index, $column){
        						if($model->status == "CAN"||"REJ")
								  {
									return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]);
								  }else if($model->status == "NEW"){
									  return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id])
									  . Html::a(' '). Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['cancel', 'id' => $model->id],['data' => [
									'confirm' => 'Are you sure you want to cancel this item?',
									'method' => 'post',
									],]);
									}else if($model->status == "REQ"||"PRO"||"SUB"){
                                      return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id])
									  . Html::a(' '). Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['rejected', 'id' => $model->id],['data' => [
									'confirm' => 'Are you sure you want to rejected this item?',
									'method' => 'post',
									],]);
                                    }else
										  {

										  }

								},
	         ],
        ],
    ]); ?>
    </div>
    </div>

</div>
