<?php

use yii\helpers\Html;
use kartik\grid\GridView;

use app\modules\setup\models\Warehouse;
use app\modules\setup\models\WarehouseSearch;
use app\modules\stock\models\StockSearch;


/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\BranchSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Branches';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="branch-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Add New Branch', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <p>
        <?= Html::a('Add New warehouse', ['warehouse/create'], ['class' => 'btn btn-info']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            //'id',
            [
                'class' => 'kartik\grid\ExpandRowColumn',
                'value' => function ($model, $key, $index, $column) {
                    return GridView::ROW_COLLAPSED;
                },
                'detail' => function ($model, $key, $index, $column) {
                    $searchModel = new StockSearch();

                    $searchModel->warehouse->branch_id = $model->id;
                    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

                    return Yii::$app->controller->renderPartial('index', [
                        'searchModel' => $searchModel,
                        'dataProvider' => $dataProvider,
                    ]);
                },
            ],
            'branch_code',
            'branch_active_status',
            'branch_name',
            'branch_address',
            'branch_contact',
            // 'branch_updated_by',
            // 'branch_updated_on',
            // 'branch_update_ops',
            // 'branch_remarks',

            ['class' => 'yii\grid\ActionColumn','template'=>'{view} {update}' ],
        ],
    ]); ?>

</div>
