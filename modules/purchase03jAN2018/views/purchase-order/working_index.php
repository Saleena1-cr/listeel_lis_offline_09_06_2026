<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\purchase\models\PurchaseOrderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Purchase Orders';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="purchase-order-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Purchase Order', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions'=>function($model){
                                if($model->purchase_order_status == "CAN")
                                  {
                                    return ['class' => 'danger'];
                                  }else if($model->purchase_order_status == "RCV")
                                  {
                                    return ['class' => 'info'];
                                  }else{
                                         return [];
                                       }
                    },
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            //'financial_year_id',
            'purchase_order_no',
            'purchase_order_date',
            'status.status_desc',
            'purchase_order_expected_date',
            // 'purchase_order_amount',
            // 'purchase_order_balance_amt',
            // 'supplier_id',
            // 'purchase_order_updated_by',
            // 'purchase_order_updated_on',
            // 'purchase_order_update_ops',
            // 'purchase_order_remarks',


             [
                'header'=>'Action',
                'headerOptions' => ['width' => '80'],

                'content' => function($model, $key, $index, $column){
                                if($model->purchase_order_status == "CAN"  )
                                  {
                                    return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]);
                                  }else if($model->purchase_order_status == "SUB" ){
                                      return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id])
                                      . Html::a(' '). Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['cancel', 'id' => $model->id],['data' => [
                                    'confirm' => 'Are you sure you want to cancel this item?',
                                    'method' => 'post',
                                    ],]);
                                    }else if( $model->purchase_order_status == "RCV" ){
                                      return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]);
                                    }else
                                          {
                                            return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view1', 'id' => $model->id])
                                            . Html::a('<span class="glyphicon glyphicon-pencil"></span>', ['update', 'id' => $model->id])
                                            . Html::a('<span class="glyphicon glyphicon-trash"></span>', ['delete', 'id' => $model->id], ['data-method'=> 'post', 'data' => [
                                            'confirm' => 'Are you sure you want to delete this item?'], ]);
                                          }

                                },
             ],

        ],
    ]); ?>

</div>
