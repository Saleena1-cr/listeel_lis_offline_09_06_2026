<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use dosamigos\datepicker\DatePicker;
use app\modules\scheme\models\MistryScheme;

$this->title = 'Scheme Management';
$this->params['breadcrumbs'][] = $this->title;

$scheme_arr = ArrayHelper::map(MistryScheme::find()->where(['status' => 1])->all(), 'id', 'name');

?>
<div class="mistry-scheme-index">

    <div class="row mb-0">
      <div class="col-md-6">
          <h2 style="color:#3e2f2f"><?= $this->title ?></h2> 
      </div>
      <div class="col-md-6" align="right">
          <button class="btn btn-outline-warning" onclick="window.history.back()"><i class="glyphicon glyphicon-arrow-left" aria-hidden="true"></i> Back</button>
      </div>
    </div>
    <p>
        <?= Html::button('Add Scheme',['header' => 'Add Scheme', 'size' => 'modal-lg', 'url' => Url::to('index.php?r=scheme/mistry-scheme/create'), 'class' => 'btn btn-success openModal ']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            [
                'attribute' =>  'name',
                'value' => function($model)use($scheme_arr){
                    return $model->name;
                },
                'format' => 'raw',
                'filter' =>  $scheme_arr,
            ],
            // 'description:ntext',
            [
                'attribute' =>  'start_date',
                'value' => function($model){
                    return $model->start_date ? date('d-M-Y', strtotime($model->start_date)) : '';
                },
                'format' => 'raw',
                'filter' =>  DatePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'start_date',
                            'template' => '{addon}{input}',
                                'clientOptions' => [
                                    'autoclose' => true,
                                    'format' => 'dd-M-yyyy'
                                ]
                        ]),
            ],
            [
                'attribute' =>  'end_date',
                'value' => function($model){
                    return $model->end_date ? date('d-M-Y', strtotime($model->end_date)) : '';
                },
                'format' => 'raw',
                'filter' =>  DatePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'end_date',
                            'template' => '{addon}{input}',
                                'clientOptions' => [
                                    'autoclose' => true,
                                    'format' => 'dd-M-yyyy'
                                ]
                        ]),
            ],
            [
                'attribute' => 'status',
                'value' => function($model) {
                    return $model->status ? 'Active' : 'inactive';
                },
                'filter' => ['1' => 'Active', '0' => 'Inactive'],
            ],
            // 'min_eligibility_point',
            // 'next_lottery_date',
            [
                'header'=>'Actions',
                'format' => 'raw',
                'value' => function($model) {
                    return Html::button('Edit',['header' => 'Update Scheme', 'size' => 'modal-lg',  'url' => Url::to('index.php?r=scheme/mistry-scheme/update&id='.$model->id), 'class' => 'btn btn-primary btn-block btn-xs openModal']);
                },
            ],
            [   
                'header'=>'',
                'format' => 'raw',
                'value' => function($model){
                    return Html::a('View Details', ['mistry-scheme-enrollment/index', 'id' => $model->id ], ['class' => 'btn btn-warning btn-xs btn-block ']); 
                }
            ],

            // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
