<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\SalespaymentSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Salespayments';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salespayment-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Salespayment', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'sales_payment_id',
            'sales_order_id',
            'sales_payment_mode',
            'sales_payment_date',
            'sales_payment_amt',
            // 'sales_payment_balance',
            // 'sales_payment_updated_by',
            // 'sales_payment_updated_on',
            // 'sales_payment_update_ops',
            // 'sales_payment_remarks',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
