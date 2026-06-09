<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\purchase\models\PurchasePaymentSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Purchase Payments';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="purchase-payment-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Purchase Payment', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'purchase_invoice_id',
            'financial_year_id',
            'purchase_payment_mode',
            'purchase_payment_date',
            // 'purchase_payment_amt',
            // 'purchase_payment_balance',
            // 'purchase_payment_updated_by',
            // 'purchase_payment_updated_on',
            // 'purchase_payment_update_ops',
            // 'purchase_payment_remarks',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
