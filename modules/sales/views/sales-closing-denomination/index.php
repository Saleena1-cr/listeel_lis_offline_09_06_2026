<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\bootstrap\Modal;
use dosamigos\datepicker\DatePicker;

$this->title = 'Cash Closings';
$this->params['breadcrumbs'][] = $this->title;

$statusList = ['1'=>'Active', '0'=>'Inactive'];
$close_status = ['0'=>['text'=>'New','color'=>'new'], '1'=>['text'=>'Closed', 'color'=>'closed'], '2'=>['text'=>'Escalated to Accounts', 'color'=>'escalated']];
$close_status_filter = ['0'=>'New', '1'=>'Closed', '2'=>'Escalated to Accounts'];

$username = Yii::$app->user->identity->username;
$isAdmin = 0;//Yii::$app->user->can('admin');
$isAccounts = Yii::$app->user->can('Accounts');

Modal::begin(['id'=>'cash-closing-modal', 'size'=>'modal-lg', 'clientOptions'=>['backdrop'=>'static']]);
Modal::end();

?>
<h2><?= Html::encode($this->title) ?></h2>

<?php if(!Yii::$app->user->can('admin')){ ?>
<p>
    <?= Html::a('Create Cash Closing', ['create'], ['class' => 'btn btn-success openModal1']) ?>
</p>
<?php } ?>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],

        'closed_by',
        'handover_to',
        'amount',
        [
            'attribute' => 'closing_date',
            'value' => function($model) {
                return date('d-m-Y', strtotime($model->closing_date));
            },
            'filter' => DatePicker::widget([
                'name' => 'SalesClosingDenominationSearch[closing_date]',
                'value' => $searchModel->closing_date?date('d-m-Y', strtotime($searchModel->closing_date)):null,
                'clientOptions' => [
                    'autoclose' => true,
                    'format' => 'dd-mm-yyyy',
                    'todayHighlight' => true
                ]
            ])
        ],
        [
            'attribute' => 'status',
            'value' => function($model) use($close_status) {
                return '<span class="'.$close_status[$model->status]['color'].'">'.$close_status[$model->status]['text'].'</span>';
            },
            'format' => 'raw',
            'filter' => $close_status_filter
        ],
        'accepted_by',
        'accounts_approved_by',
        [
            'attribute' => 'record_status',
            'value' => function($model) use($statusList) {
                return $statusList[$model->record_status];
            },
            'filter' => $statusList
        ],

        [
            'class' => 'yii\grid\ActionColumn',
            'template' => '{view} {update}',
            'headerOptions' => ['style'=>'width: 5%;'],
            'buttons' => [
                'view' => function($url, $model) {
                    return Html::a('<i class="glyphicon glyphicon-eye-open"></i>', $url, ['class'=>'openModal1']);
                },
                'update' => function($url, $model) use($username, $isAdmin, $isAccounts) {
                    if(($model->status == '2' && $isAccounts) || ($model->status == '0' && $model->closed_by==$username) || $isAdmin) {
                        return Html::a('<i class="glyphicon glyphicon-pencil"></i>', $url, ['class'=>'openModal1']);
                    } else {
                        return '';  // closed
                    }
                },
            ]
        ],
    ],
]); ?>

<style type="text/css">
.new {
    display: block;
    text-align: center;
    background-color: #bbdefb;
}
.closed {
    display: block;
    text-align: center;
    background-color: #a5d6a7;
}
.escalated {
    display: block;
    text-align: center;
    background-color: #f8bbd0;
}
.modal-header{
    padding: 15px 15px !important;
}
.modal-header .close {
  margin-top: -8px;
}
</style>

<?php
$this->registerJs(<<<JS
$('.openModal1').click(function() {
    $('#cash-closing-modal').modal('show').find('.modal-body')
    .load($(this).attr('href'));
    return false;
});
JS
);
