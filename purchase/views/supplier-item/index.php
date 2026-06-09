<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\purchase\models\SupplierItemSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Supplier Items';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="supplier-item-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Supplier Item', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'supplier_id',
            'item_id',
            'cost',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
