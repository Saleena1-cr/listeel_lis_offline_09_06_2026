<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use dosamigos\datepicker\DatePicker;

use yii\bootstrap\Modal;
use yii\helpers\Url;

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
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::button('Request Extra Time &nbsp<i class="glyphicon glyphicon-plus" style="font-size:16px;"></i>',['value' => Url::to('index.php?r=extra-time-request/create'), 'class' => 'btn btn-success', 'id' => 'modalButton']) ?>
    </p>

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
            // 'user_id',
            'remark',
            [
                'attribute' => 'extra_time',
                'value' => function($model)use($hours){
                    return $model->extra_time .' hours';
                },
                'label' => 'Extra Time',
                'filter' => $hours
            ],
            [
                'attribute' =>  'created_on',
                'headerOptions' => ['width' => '250'],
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
            
            

        ],
    ]); ?>

</div>
