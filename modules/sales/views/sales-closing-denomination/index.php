<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\bootstrap\Modal;
use dosamigos\datepicker\DatePicker;
use app\modules\sales\models\Branch;
use yii\helpers\ArrayHelper;

$this->title = 'Cash Closings';
$this->params['breadcrumbs'][] = $this->title;

$statusList = ['1'=>'Active', '0'=>'Inactive'];
$close_status = ['0'=>['text'=>'New','color'=>'new'], '1'=>['text'=>'Closed', 'color'=>'closed'], '2'=>['text'=>'Escalated to Accounts', 'color'=>'escalated']];
$close_status_filter = ['0'=>'New', '1'=>'Closed', '2'=>'Escalated to Accounts'];

$username = Yii::$app->user->identity->username;
$isAdmin = 0;//Yii::$app->user->can('admin');
$isAccounts = Yii::$app->user->can('Accounts');

$branches = ArrayHelper::map(Branch::find()->all(), 'id', 'branch_name');

Modal::begin(['id'=>'cash-closing-modal', 'size'=>'modal-lg', 'clientOptions'=>['backdrop'=>'static']]);
Modal::end();

?>
<h2><?= Html::encode($this->title) ?></h2>

<h5 class="text-warning">To create denomination closing, <?= Html::a('click here', ['/reporting/default/salesorder']) ?>, select the desired date range, scroll down to cash reports table and click the "Create Cash Closing" button.</h5>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],

        [
            'attribute' => 'branch_id',
            'value' => function($model) use($branches) {
                return isset($branches[$model->branch_id]) ? $branches[$model->branch_id] : '';
            },
            'filter' => $branches
        ],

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
            'attribute' => 'report_url',
            'value' => function($model) {
                return Html::a('Report', $model->report_url, ['target' => '_blank']);
            },
            'format' => 'raw'
        ],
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
                    return Html::a('<i class="glyphicon glyphicon-eye-open"></i>', $url, ['class'=>'openModal', 'url' => $url, 'header' => 'View Cash Closing', 'size' => 'modal-md']);
                },
                'update' => function($url, $model) use($username, $isAdmin, $isAccounts) {
                    $today = date('Y-m-d');
                    if(($model->status == '2' && $isAccounts) || ($model->status == '0' && $model->closed_by==$username) || $isAdmin || (!$isAdmin && $today == $model->closing_date && $model->closed_by == $username)) {
                        return Html::a('<i class="glyphicon glyphicon-pencil"></i>', $url, ['class'=>'openModal', 'url' => $url, 'header' => 'Update Cash Closing', 'size' => 'modal-lg']);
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
