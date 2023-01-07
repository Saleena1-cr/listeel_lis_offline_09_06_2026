<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Customers Projects';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="customer-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
		'pager' => [
			'firstPageLabel' => 'First',
			'lastPageLabel'  => 'Last'
		],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'customer_no',
            // 'customer_active_status',
            'customerType.customer_type_desc',
            'customer_name',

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
