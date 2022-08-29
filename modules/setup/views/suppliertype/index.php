<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\SuppliertypeSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Supplier Types';
$this->params['breadcrumbs'][] = $this->title;
?>

<a href="/listeel/web/index.php?r=setup/supplier/index">Setup Supplier</a>

<div class="suppliertype-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php //echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Suppliertype', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

           // 'id',
            'supplier_type_active_status',
            'supplier_type',
            'supplier_type_desc',
            //'supplier_type_updated_by',
            // 'supplier_type_updated_on',
            // 'supplier_type_update_ops',
            // 'supplier_type_remarks',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
