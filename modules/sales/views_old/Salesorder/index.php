<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\SalesorderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Salesorders';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesorder-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Salesorder', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'financial_year_id',
            'branch_id',
            'sales_order_no',
            'sales_order_status',
            // 'customer_id',
            // 'sales_order_show_tax',
            // 'sales_order_transport_charge',
            // 'sales_order_discount_amt',
            // 'sales_order_net_total',
            // 'sales_order_net_balance',
            // 'sales_order_updated_by',
            // 'sales_order_updated_on',
            // 'sales_order_update_ops',
            // 'sales_order_remarks',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
