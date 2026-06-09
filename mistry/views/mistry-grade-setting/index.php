<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\mistry\models\MistryGrade;
use app\modules\mistry\models\ProductType;

$mistryGrede_arr = ArrayHelper::map(MistryGrade::find()->asArray()->where(['status' => 1])->all(), 'id', 'name');
$productType_arr = ArrayHelper::map(ProductType::find()->asArray()->where(['status' => 'Y'])->all(), 'id', 'name');

$this->title = 'Mistry Grade Settings';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-grade-setting-index">

    <h2><?= Html::encode($this->title) ?></h2>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::button('Add/Update Mistry Grade Points',['header' => 'Create Mistry Grade Setting', 'size' => 'modal-md', 'url' => Url::to('index.php?r=mistry/mistry-grade-setting/create'), 'class' => 'btn btn-success openModal ']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            [
                'attribute' => 'mistry_grade_id',
                'headerOptions' => ['style' => 'text-align: center !important;'],
                'contentOptions' => ['class' => 'text-center'],
                'value' => function($model)use($mistryGrede_arr){
                    return $mistryGrede_arr[$model->mistry_grade_id];
                },
                'filter' => $mistryGrede_arr,
            ],
            [
                'attribute' => 'product_type_id',
                'headerOptions' => ['style' => 'text-align: center !important;'],
                'contentOptions' => ['class' => 'text-center'],
                'value' => function($model)use($productType_arr){
                    return $productType_arr[$model->product_type_id];
                },
                'filter' => $productType_arr,
            ],
            [
                'attribute' => 'no_of_unit',
                'headerOptions' => ['style' => 'text-align: center !important;'],
                'contentOptions' => ['class' => 'text-center'],
                'value' => 'no_of_unit',

            ],
            [
                'header'=>'Actions',
                'format' => 'raw',
                'value' => function($model) {
                    return Html::button('Edit',['header' => 'Update Mistry', 'size' => 'modal-md',  'url' => Url::to('index.php?r=mistry/mistry-grade-setting/update&id='.$model->id), 'class' => 'btn btn-primary btn-block btn-xs openModal']);
                },
            ],

            // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
