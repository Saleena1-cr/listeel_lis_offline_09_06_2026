<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\stockManual\models\StockReceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Opening Stock';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-receipt-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Stock Receipt', ['create'], ['class' => 'btn btn-success']) ?>
        <?= Html::a('Report', ['openingreport'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'financialYear.financial_year_name',
            'status.status_desc',
            'stock_receipt_no',
            //'purchase_order_id',
            // 'stock_receipt_truck_no',
            // 'branch_id',
            // 'stock_receipt_updated_by',
            // 'stock_receipt_updated_on',
            // 'stock_receipt_update_ops',
            // 'stock_receipt_remarks',

            [
                        'header'=>'Action',
                        'headerOptions' => ['width' => '80'],

                        'content' => function($model, $key, $index, $column){
                                        if($model->stock_receipt_status == "CAN"){
                                            return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]);
                                          }if($model->stock_receipt_status == "OPN")
                                              {
                                                return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id])
                                                            . Html::a(' '). Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['cancelationmanual', 'id' => $model->id],['data' => [
                                                                'confirm' => 'Are you sure you want to cancel this item?',
                                                                'method' => 'post',
                                                                ],]);

                                              }else{}
                                        },
                     ],
        ],
    ]); ?>

</div>
