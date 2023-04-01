<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use dosamigos\datepicker\DatePicker;

use yii\bootstrap\Modal;
use yii\helpers\Url;
use app\models\User;

/* @var $this yii\web\View */
/* @var $searchModel app\models\ExtraTimeRequestSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Extra Time Requests';
$this->params['breadcrumbs'][] = $this->title;
$status_arr = ['0' => 'Pending', '1' => 'Approved', '2' => 'Rejected'];
$status_arr_color = ['0' => 'info', '1' => 'success', '2' => 'danger'];
$hours = ['1' => '1 hour','2' => '2 hours','3' => '3 hours','4' => '4 hours','5' => '5 hours','6' => '6 hours','7' => '7 hours','8' => '8 hours','9' => '9 hours','10' => '10 hours'];
?>
<div class="extra-time-request-index">

    <h2><?= Html::encode($this->title) ?></h2>

    <?php
            Modal::begin([
                    'header' => '<h4>Overtime Request</h4>',
                    'id'    => 'modal',
                    'size'  => 'modal-md',
                    'options' => [
                        //'id' => 'kartik-modal',
                        'tabindex' => false // important for Select2 to work properly
                    ],
                ]);

            echo "<div id ='modalContent'></div>";

            Modal::end();   
    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',

            [
                'attribute' => 'user_id',
                'value' => function($model){
                    return $model->user->username .'- ('. $model->user->first_name. ' '. $model->user->last_name .')';
                },
                'label' => 'UserName - (Full Name)',

            ],
            'remark',
            [
                'attribute' => 'extra_time',
                'value' => function($model)use($hours){
                    return $model->extra_time .' hours';
                },
                'label' => 'Extra Time',
                'filter' => $hours
            ],
            // [
            //     'attribute' => 'created_on',
            //     'value' => function($model){
            //         return date('d-M-Y H:i a', strtotime($model->created_on));
            //     },
            //     'label' => 'Apply On'
            // ],
            [
                'attribute' =>  'created_on',
                'value' => function($model){
                    return $model->created_on ? date('d-M-Y H:i a', strtotime($model->created_on)) : '';
                },
                'format' => 'raw',
                'filter' =>  DatePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'created_on',
                            'template' => '{addon}{input}',
                                'clientOptions' => [
                                    'autoclose' => true,
                                    'format' => 'dd-M-yyyy',
                                    'clearBtn' => true,
                                ]
                        ]),
                'label' => 'Apply On'
            ],
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => function($model)use($status_arr,$status_arr_color){
                    return '<span style="font-weight:bold;" class=" text-'.$status_arr_color[$model->status].' ">'.$status_arr[$model->status].'</span>';
                },
                'filter' => $status_arr
            ],
            [
                'header'=>'Action',
                'headerOptions' => ['width' => '200'],
                // 'format' => 'raw',
                'content' => function($model, $key, $index, $column){
                                if($model->status == '0'){
                                    return Html::a('Approve', ['approve', 'id' => $model->id], ['class' => 'btn btn-success','data' => ['confirm' => 'Are you sure you want to Approve?',],]). '&nbsp'.
                                
                                        Html::a('Reject', ['reject', 'id' => $model->id], ['class' => 'btn btn-danger','data' => ['confirm' => 'Are you sure you want to Reject?',]]);
                                }else{
                                    return ;
                                }
                                                                    
                            },
             ]
            
            

            // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
