<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use dosamigos\datepicker\DatePicker;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use app\models\User;
use app\models\LogoutLogs;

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
		'pager' => [
            'prevPageLabel' => 'Previous',
            'nextPageLabel' => 'Next', 
            'firstPageLabel' => 'First',
            'lastPageLabel' => 'Last',
        ],
        'condensed' => true,
        'pjax'=>true,
        'panel'=>['type'=>'default'],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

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
                'value' => function($model) use($searchModel) {
                    if ($searchModel->created_on) {
                        $logout_log = LogoutLogs::find()->asArray()->select('created_at')->where(['DATE(created_at)' => date('Y-m-d', strtotime($searchModel->created_on)), 'user_id' => $model->user_id])->orderBy('id DESC')->one();
                        return $logout_log ? date('h:i a', strtotime($logout_log['created_at'])) : '';
                    } else return '';
                },
                'label' => 'Logout time'
            ],
            [
                'header'=>'Action',
                'headerOptions' => ['width' => '200'],
                'content' => function($model, $key, $index, $column) {
                    if($model->status == '0') {
                        return Html::a('Approve', ['approve', 'id' => $model->id], ['class' => 'btn btn-success','data' => ['confirm' => 'Are you sure you want to Approve?',],]). '&nbsp'.
                    
                            Html::a('Reject', ['reject', 'id' => $model->id], ['class' => 'btn btn-danger','data' => ['confirm' => 'Are you sure you want to Reject?',]]);
                    } else return ;
                },
             ]
        ],
    ]); ?>

</div>
