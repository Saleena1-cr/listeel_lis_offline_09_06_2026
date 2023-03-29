<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\bootstrap\Modal;

$this->title = 'Sales Closing Types';
$this->params['breadcrumbs'][] = $this->title;

$statusList = ['1'=>'Active', '0'=>'Inactive'];

Modal::begin(['id'=>'sales-closing-type-modal', 'size' => 'modal-sm']);
Modal::end();
?>
<div class="sales-closing-type-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Sales Closing Type', ['create'], ['class' => 'btn btn-success openModal1']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'name',
            [
                'attribute' => 'record_status',
                'value' => function($model) use($statusList) {
                    return $statusList[$model->record_status];
                },
                'filter' => $statusList
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update}',
                'buttons' => [
                    'update' => function($url, $model) {
                        return Html::a('<i class="glyphicon glyphicon-pencil"></i>', $url, ['class'=>'openModal1']);
                    }
                ]
            ],
        ],
    ]); ?>

</div>

<?php
$this->registerJs(<<<JS
$('.openModal1').click(function() {
    $('#sales-closing-type-modal').modal('show').find('.modal-body')
    .load($(this).attr('href'));
    return false;
});
JS
);
