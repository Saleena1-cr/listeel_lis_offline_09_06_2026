<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\bootstrap\Modal;
use dosamigos\datepicker\DatePicker;

$this->title = 'Cash Closing Penalties';
$this->params['breadcrumbs'][] = $this->title;

$statusList = ['1'=>'Penalty', '0'=>'Excused'];

$is_admin = Yii::$app->user->id == 1;

?>
<div class="row">
    <div class="col-md-6">
        <h2><?= Html::encode($this->title) ?></h2>
    </div>
    <?php if ($is_admin) { ?>
        <div class="col-md-6 text-right">
            <?= Html::a('Penalty for not closing cash: Rs.' . $settings['cash_closing_penalty'], '#!', ['class' => 'btn btn-default openModal', 'url' => Url::to(['/sales/sales-closing-denomination/update-penalty-setting']), 'size' => 'modal-sm', 'header' => 'Update penalty setting', 'title' => 'Pendalty amount for not closing cash denominations']) ?>
        </div>
    <?php } else { ?>
        <div class="col-md-6 text-right">
            Penalty for not closing cash: Rs. <?= $settings['cash_closing_penalty'] ?> per day.
        </div>
    <?php } ?>
</div>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],

        'username',
        [
            'attribute' => 'penalty_date',
            'value' => function($model) {
                return date('d-m-Y', strtotime($model->penalty_date));
            },
            'filter' => DatePicker::widget([
                'name' => 'CashClosingPenaltySearch[penalty_date]',
                'value' => $searchModel->penalty_date ? date('d-m-Y', strtotime($searchModel->penalty_date)) : null,
                'clientOptions' => [
                    'autoclose' => true,
                    'format' => 'dd-mm-yyyy',
                    'todayHighlight' => true
                ]
            ])
        ],
        'penalty_amount',
        [
            'attribute' => 'status',
            'value' => function($model) use($statusList, $is_admin) {
                return $is_admin ? Html::a($statusList[$model->status], '#!', ['class' => 'openModal block', 'url' => Url::to(['/sales/sales-closing-denomination/update-penalty-status', 'id' => $model->id]), 'header' => 'Update status', 'size' => 'modal-sm']) : $statusList[$model->status];
            },
            'format' => 'raw',
            'filter' => $statusList
        ],
        [
            'attribute' => 'uploaded_to_payroll',
            'value' => function($model) {
                if ($model->status == '0') return '';

                return $model->uploaded_to_payroll ? '<span class="text-success">Uploaded</span>' : '<span class="text-muted">No uploaded</span>';
            },
            'format' => 'raw',
            'filter' => ['1' => 'Uploaded', '0' => 'Not uploaded']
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
.block {
    display: block;
}
</style>
