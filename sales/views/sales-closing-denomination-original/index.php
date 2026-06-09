<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\SalesClosingDenominationSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Sales Closing Denominations';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sales-closing-denomination-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Sales Closing Denomination', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'amount',
            'closed_by',
            'closing_date',
            'handover_to',
            // 'remark',
            // 'status',
            // 'accepted_by',
            // 'accepted_time',
            // 'escalated_to_accounts_time',
            // 'accounts_approved_by',
            // 'accounts_approved_time',
            // 'created_by',
            // 'created_date',
            // 'record_status',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
