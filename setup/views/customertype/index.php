<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\CustomertypeSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Customer Types';
$this->params['breadcrumbs'][] = $this->title;
?>

<a href="/listeel/web/index.php?r=setup/customer/index">Setup Customer</a>

<div class="customertype-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php //echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Customertype', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'customer_type_active_status',
            'customer_type_code',
            'customer_type_desc',
            //'customer_type_updated_by',
            // 'customer_type_updated_on',
            // 'customer_type_update_ops',
            // 'customer_type_remarks',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
