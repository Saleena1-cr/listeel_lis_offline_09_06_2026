<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Items Points Setup';
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="item-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            'item_code',
            // 'item_active_status',
            'item_desc',
            'item_manufacturer',

            [
                'header'=>'',
                'format' => 'raw',
                'value' => function($model) {
                    return Html::button('Mistry Point',['header' => 'Point from '.$model->item_code, 'size' => 'modal-lg',  'url' => Url::to('index.php?r=setup/product-point/mistry-points-update&id='.$model->id), 'class' => 'btn btn-primary btn-block btn-xs openModal']);
                },
            ],
        ],
    ]); ?>

</div>
