<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use app\modules\mistry\models\MistryType;
use app\modules\mistry\models\MistryGrade;

$mistryType_arr = ArrayHelper::map(MistryType::find()->where(['status' => 1])->all(), 'id', 'name');
$mistryGrede_arr = ArrayHelper::map(MistryGrade::find()->where(['status' => 1])->all(), 'id', 'name');

$this->title = 'Mistry';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::button('Add Mistry',['header' => 'Add Mistry', 'size' => 'modal-md', 'url' => Url::to('index.php?r=mistry/mistry/create'), 'class' => 'btn btn-success openModal ']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            // 'auth_key',
            [
                'attribute' => 'mistry_type_id',
                'value' => function($model) use($mistryType_arr) {
                    return $mistryType_arr[$model->mistry_type_id];
                },
                'filter'=> $mistryType_arr,
            ],
            'name',
            'phone',
            [
                'attribute' => 'mistry_grade_id',
                'value' => function($model) use($mistryGrede_arr) {
                    return $mistryGrede_arr[$model->mistry_grade_id];
                },
                'filter'=> $mistryGrede_arr,
            ],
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
                'value' => function($model) {
                    return Html::button('Edit',['header' => 'Update Mistry', 'size' => 'modal-md',  'url' => Url::to('index.php?r=mistry/mistry/update&id='.$model->id), 'class' => 'btn btn-primary btn-block btn-xs openModal']);
                },
            ],
            [
                'header'=>'',
                'format' => 'raw',
                'value' => function($model) {
                    return Html::a('Points Report',Url::to('index.php?r=mistry/mistry-point/index&id='.$model->id),[ 'class' => 'btn btn-warning btn-block btn-xs']);
                },
            ],

            // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
