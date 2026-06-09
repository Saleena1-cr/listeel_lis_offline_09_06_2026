<?php

use yii\helpers\Html;
use yii\grid\GridView;

use yii\bootstrap\Modal;
use yii\helpers\Url;

$this->title = 'Mistry Grades';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-grade-index">

    <h2><?= Html::encode($this->title) ?></h2>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::button('Create Mistry Grade',['header' => 'Create Mistry Grade', 'size' => 'modal-md', 'url' => Url::to('index.php?r=mistry/mistry-grade/create'), 'class' => 'btn btn-success openModal ']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            'name',
            [
                'attribute' => 'status',
                'value' => function($model) {
                    return $model->status == '1'? 'Active':'Inactive';
                },
                'filter'=> ['1' => 'Active', '0' => 'Inactive'],
            ],

            [
                'header'=>'Actions',
                'format' => 'raw',
                // 'contentOptions' => ['class' => 'text-center'],
                'value' => function($model) {
                        return Html::button('Edit',['header' => 'Update Mistry type', 'size' => 'modal-md',  'url' => Url::to('index.php?r=mistry/mistry-grade/update&id='.$model->id), 'class' => 'btn btn-primary btn-block btn-sm openModal ']);
                    
                },
            ],
        ],
    ]); ?>

</div>
