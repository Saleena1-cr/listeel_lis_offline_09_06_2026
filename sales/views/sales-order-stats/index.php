<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\models\SalesOrderStatsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$count = sizeof($dataProvider->models);
$i = 0;
$list = "";
foreach ($dataProvider->models as $key => $value) 
{
$i = $i+1;
if($i<=$count)
    {
    if($list == "" || $list == NULL)
        $list = $value->order_id;
    else
        $list = $list.','.$value->order_id;
    }
}    

$this->title = 'Sales Order Status';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sales-order-stats-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
     

<div>
    <p>
        
        <!--?= Html::a('PDF', ['pdf','list'=>$list], ['class' => 'btn btn-success']) ?-->
        <?= Html::a('PDF', Url::to(['sales-order-stats/pdf']), ['data-method' => 'POST','data-params'=>['list'=>$list],'class' => 'btn btn-success']) ?>
        <!--?= Html::a('EXCEL', ['excel','list'=>$list], ['class' => 'btn btn-success']) ?-->
       <?= Html::a('Excel', Url::to(['sales-order-stats/excel']), ['data-method' => 'POST','data-params'=>['list'=>$list],'class' => 'btn btn-success']) ?>
    </p>
</div>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
		'pager' => [
			'firstPageLabel' => 'First',
			'lastPageLabel'  => 'Last'
		],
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
