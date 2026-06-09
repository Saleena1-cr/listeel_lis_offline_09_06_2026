<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\SalesorderinvoiceSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Salesorderinvoices';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesorderinvoice-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Salesorderinvoice', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'sales_order_invoice_id',
            'sales_order_id',
            'account_no',
            'sales_order_invoice_amount',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
