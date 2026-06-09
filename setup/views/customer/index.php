<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\CustomerSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Customers';
$this->params['breadcrumbs'][] = $this->title;
?>

<a href="/listeel/web/index.php?r=setup/customertype/index">Setup Customer Type</a>

<div class="customer-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php //echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Customer', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pager' => [
            'firstPageLabel' => 'First',
            'lastPageLabel'  => 'Last'
        ],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'include_ledger',
                'value' => function($model) {
                    return $model->include_ledger == '1' ? 'Yes' : 'No';
                },
                'filter' => ['0' => 'No Ledger', '1' => 'Include Ledger'],
            ],
            'customer_no',
            'customer_active_status',
            'customerType.customer_type_desc',
            'customer_name',
            [
                'attribute' => 'hide_phone_no',
                'value' => function($model) {
                    return $model->hide_phone_no ? 'Hidden' : 'Visible';
                },
                'filter' => [1=>'Hidden', 0=>'Visible'],
            ],
            // 'customer_address',
            // 'customer_phone',
            // 'customer_updated_by',
            // 'customer_updated_on',
            // 'customer_update_ops',
            // 'customer_remarks',

            ['class' => 'yii\grid\ActionColumn'],
            [
                'header'=>'',
                'format' => 'raw',
                'value' => function($model) {
                    return Html::a('Projects',['/project/client-details-mistry-project/index', 'id' =>  $model->id],['class' => 'btn btn-primary btn-block btn-xs']);
                },
            ],
        ],
    ]); ?>

</div>
