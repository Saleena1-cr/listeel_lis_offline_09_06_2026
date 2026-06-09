<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\SalesreturnSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Salesreturns';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesreturn-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Salesreturn', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'sales_order_id',
            'sales_return_amount',
            'sales_return_updated_on',
            'sales_return_updated_by',
            // 'sales_return_update_ops',
            // 'sales_return_remarks',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
