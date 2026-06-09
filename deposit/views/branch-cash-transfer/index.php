<?php

use yii\helpers\Html;
use yii\grid\GridView;
use dosamigos\datepicker\DatePicker;
/* @var $this yii\web\View */
/* @var $searchModel app\models\BranchCashTransferSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Branch Cash Transfers';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="branch-cash-transfer-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Branch Cash Transfer', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions'=>function($model){
                                if($model->status == "TRF")
                                  {
                                    return ['style' => 'background-color:#09F763'];
                                  }
                    },
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            ['attribute'=>'source_branch', 'value'=>'sourcebranch.branch_name',],
            
            ['attribute'=>'target_branch', 'value'=>'targetbranch.branch_name',],//'targetbranch.branch_name',
            ['attribute'=>'transfer_by', 'value'=>'depositer.username',],
            ['attribute'=>'received_by', 'value'=>'receiver.username',],
            'amount',
            //'transfer_date',
            [
                'attribute' => 'received_date',
                //'value' => 'month',
                //'header'=>'Month',
                //'contentOptions'=>['style'=>'width: 150px;'],
                'format' => 'raw',
                'filter'=> DatePicker::widget([
                    'model' => $searchModel,
                    'attribute' => 'received_date',
                        'clientOptions' => [
                            'autoclose' => true,
                            //'startView'=>'year',
                            //'minViewMode'=>'months',
                            'format' => 'yyyy-mm-dd',
                        ],
                ]),
             ],
            'discription',
            [ 
                'attribute'=>'status',
                'filter' => ['TRF'=>'Transfer','REC'=>'Received','CAN'=>'Cancel'],
            ],


            /*[
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}',
            ],*/
			
			[
                'header'=>'Action',
                'headerOptions' => ['width' => '80'],

                'content' => function($model, $key, $index, $column){
                                if($model->status == "TRF")
                                  {
                                    return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id])
                                      . Html::a(' '). Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['cancel', 'id' => $model->id],['data' => [
                                    'confirm' => 'Are you sure you want to cancel this item?',
                                    'method' => 'post',
                                    ],]);
                                    }else
                                        {
                                            return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]);
                                      }

                                },
             ],
			 
        ],
    ]); ?>
</div>
