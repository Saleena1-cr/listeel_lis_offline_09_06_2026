<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use dosamigos\datepicker\DatePicker;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\project\models\ClientDetailsMistryProjectSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Projects';
$this->params['breadcrumbs'][] = $this->title;

$button_color_arr = [ 'In progress' => 'warning', 'Completed' => 'success', 'Cancel' => 'danger' ];

?>
<div class="client-details-mistry-project-index">

    

    <div class="row mb-0">
      <div class="col-md-6">
          <h2><?= $customerModel->customer_name .'('. $customerModel->customer_no  .') - '. Html::encode($this->title) ?></h2>
      </div>
      <div class="col-md-6" align="right">
          <button class="btn btn-outline-warning" onclick="window.history.back()"><i class="glyphicon glyphicon-arrow-left" aria-hidden="true"></i> Back</button>
      </div>
    </div>

    <p>
        <?= Html::button('Add Project',['header' => 'Add Project', 'size' => 'modal-sm', 'url' => Url::to('index.php?r=project/client-details-mistry-project/create&id='.$customerModel->id), 'class' => 'btn btn-success openModal ']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            // 'client_details_id',
            'name',
            [
                'attribute' =>  'start_date',
                'value' => function($model){
                    return $model->start_date ? date('d-M-Y', strtotime($model->start_date)) : null;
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
                    return $model->end_date ? date('d-M-Y', strtotime($model->end_date)) : null;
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
                'attribute' => 'project_status',
                'format' => 'raw',
                'value' => function($model) use($button_color_arr){
                    return Html::button('Update',['header' => 'Update Project', 'size' => 'modal-sm', 'url' => Url::to('index.php?r=project/client-details-mistry-project/update&id='.$model->id), 'class' => 'btn btn-'.$button_color_arr[$model->project_status].' btn-block btn-xs openModal ']); 
                },
                'filter' => [ 'In progress' => 'In progress', 'Completed' => 'Completed', 'Cancel' => 'Cancel'],
            ],
            [   
                'attribute' => 'project_status',
                'header'=>'Status',
                'format' => 'raw',
                'value' => function($model) use($button_color_arr){
                    return Html::button($model->project_status,['header' => 'Update Project', 'size' => 'modal-sm', 'url' => Url::to('index.php?r=project/client-details-mistry-project/update&id='.$model->id), 'class' => 'btn btn-'.$button_color_arr[$model->project_status].' btn-block btn-xs openModal ']); 
                },
                'filter' => [ 'In progress' => 'In progress', 'Completed' => 'Completed', 'Cancel' => 'Cancel'],
            ],
            [   
                'header'=>'',
                'format' => 'raw',
                'value' => function($model){
                    return Html::a('View', ['project-mistry/index', 'id' => $model->id ], ['class' => 'btn btn-primary btn-xs ']); 
                }
            ],
            // 'status',
            // 'created_at',
            // 'updated_at',

            // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
