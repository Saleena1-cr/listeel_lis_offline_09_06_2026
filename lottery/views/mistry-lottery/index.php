<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;
use dosamigos\datepicker\DatePicker;
use app\modules\lottery\models\MistryLottery;

$this->title = 'Lottery Management';
$this->params['breadcrumbs'][] = $this->title;

$lottery_arr = ArrayHelper::map(MistryLottery::find()->where(['status' => 1])->all(), 'id', 'name');

?>
<div class="mistry-lottery-index">

    <div class="row mb-0">
      <div class="col-md-6">
          <h2 style="color:#3e2f2f"><?= $this->title ?></h2> 
      </div>
      <div class="col-md-6" align="right">
          <button class="btn btn-outline-warning" onclick="window.history.back()"><i class="glyphicon glyphicon-arrow-left" aria-hidden="true"></i> Back</button>
      </div>
    </div>

    <p>
        <?= Html::button('Create Lottery',['header' => 'Create Lottery', 'size' => 'modal-lg', 'url' => Url::to('index.php?r=lottery/mistry-lottery/create'), 'class' => 'btn btn-success openModal ']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            [
                'attribute' =>  'name',
                'value' => function($model)use($lottery_arr){
                    return $model->name;
                },
                'format' => 'raw',
                'filter' =>  $lottery_arr,
            ],
            // 'description:ntext',
            [
                'attribute' =>  'ticket_cost_point',
                'value' => function($model){
                    return $model->ticket_cost_point.' Pt.';
                },
            ],
            'amount',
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
                'attribute' =>  'next_lottery_date',
                'value' => function($model){
                    return $model->next_lottery_date ? date('d-M-Y', strtotime($model->next_lottery_date)) : '';
                },
                'format' => 'raw',
                'filter' =>  DatePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'next_lottery_date',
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

            // 'status',
            // 'created_at',
            // 'updated_at',

            // ['class' => 'yii\grid\ActionColumn'],
            [
                'header'=>'Actions',
                'format' => 'raw',
                'value' => function($model) {
                    return Html::button('Edit',['header' => 'Update Lottery', 'size' => 'modal-lg',  'url' => Url::to('index.php?r=lottery/mistry-lottery/update&id='.$model->id), 'class' => 'btn btn-primary btn-block btn-xs openModal']);
                },
            ],
            [   
                'header'=>'',
                'format' => 'raw',
                'value' => function($model){
                    return Html::a('View Details', ['mistry-lottery-enrollment/index', 'id' => $model->id ], ['class' => 'btn btn-warning btn-xs btn-block ']); 
                }
            ],
        ],
    ]); ?>

</div>
