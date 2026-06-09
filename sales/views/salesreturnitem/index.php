<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\SalesreturnitemSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Salesreturnitems';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesreturnitem-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Salesreturnitem', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'sales_return_id',
            'uom_id',
            'item_id',
            'sales_return_qty',
            // 'sales_return_price',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
