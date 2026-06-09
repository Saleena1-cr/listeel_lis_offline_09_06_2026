<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\SalesitemSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Salesitems';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesitem-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Salesitem', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'sales_item_id',
            'sales_order_id',
            'item_id',
            'sales_item_uom',
            'sales_item_qty',
            // 'sales_item_price',
            // 'discount_type',
            // 'sales_item_discount_value',
            // 'sales_item_updated_by',
            // 'sales_item_updated_on',
            // 'sales_item_update_ops',
            // 'sales_item_tax',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
