<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\purchase\models\PaymentOptionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Payment Options';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="payment-option-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Payment Option', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'payment_option',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
