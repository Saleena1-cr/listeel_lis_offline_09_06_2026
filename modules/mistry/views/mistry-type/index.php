<?php

use yii\helpers\Html;
use yii\grid\GridView;

use yii\bootstrap\Modal;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\mistry\models\MistryTypeSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Mistry Types';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="mistry-type-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::button('Create Mistry Type',['header' => 'Create Mistry type', 'size' => 'modal-md', 'url' => Url::to('index.php?r=mistry/mistry-type/create'), 'class' => 'btn btn-success openModal ']) ?>
    </p>
    <?php
            Modal::begin([
                    'header' => '<h3>Header</h3>',
                    'id'    => 'modal_custom',
                    'size'  => '',
                    'options' => [
                        //'id' => 'kartik-modal',
                        'tabindex' => false // important for Select2 to work properly
                    ],
                ]);

            echo "<div id ='modalContent'></div>";

            Modal::end();
    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            'name',
            // 'can_enroll_scheme',
            [
                'attribute' => 'can_enroll_scheme',
                'value' => function($model) {
                    return $model->can_enroll_scheme == '1'? 'Yes':'No';
                },
                'filter'=> ['1' => 'Yes', '0' => 'No'],
            ],
            [
                'attribute' => 'status',
                'value' => function($model) {
                    return $model->status == '1'? 'Active':'Inactive';
                },
                'filter'=> ['1' => 'Active', '0' => 'Inactive'],
            ],

           // [
           //      'class' => 'yii\grid\ActionColumn',
           //      'contentOptions' => [],
           //      'header'=>'Actions',
           //      'template' => '{update} ',
           //      'buttons'=>[
           //          'update' => function ($url, $model) {
           //                  return  Html::a('Edit', $url, ['class'=>'btn btn-primary btn-sm']);
           //              },
           //      ]
           //  ],
            [
                'header'=>'Actions',
                'format' => 'raw',
                'value' => function($model) {
                    return Html::button('Edit',['header' => 'Update Mistry type', 'size' => 'modal-md',  'url' => Url::to('index.php?r=mistry/mistry-type/update&id='.$model->id), 'class' => 'btn btn-primary btn-block btn-sm openModal']);
                },
            ],
        ],
    ]); ?>

</div>
