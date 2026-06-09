<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use dosamigos\datepicker\DatePicker;

use app\modules\mistry\models\Mistry;
use app\modules\project\models\ProjectMistry;


$subquery = ProjectMistry::find()->select('mistry_id')->where(['status' => 1])->andWhere(['client_details_project_id' => $projectModel->id]);
$mistry_arr = ArrayHelper::map(Mistry::find()->where(['status' => 1])->andWhere(['in','id',$subquery])->all(), 'id', 'name');

$this->title = 'Project Details';
$this->params['breadcrumbs'][] = $this->title;
?>

<style type="text/css">
.project-detail{
    font-size: 17px; 
    /*font-weight: bold;*/
}
.text-details{
    font-size: 16px;
    color: #0f0f0fba;
    font-weight: 600;
}
</style>

<div class="project-mistry-index">

    <div class="row mb-0">
      <div class="col-md-6">
          <span style="color:#3e2f2f; font-size: 3rem;"><?= $this->title ?></span> 
      </div>
      <div class="col-md-6" align="right">
          <button class="btn btn-outline-warning" onclick="window.history.back()"><i class="glyphicon glyphicon-arrow-left" aria-hidden="true"></i> Back</button>
      </div>
    </div>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <div class="row" style="margin-top:20px;margin-bottom:20px;">
        <div class="col-md-4 ">
            <span class="project-detail">Customer Name : </span> <span class="text-details"><?= $customerModel->customer_name ?></span> 
        </div>
        <div class="col-md-8">
            <span class="project-detail">Project Name : </span> <span class="text-details"><?= $projectModel->name ?></span> 
        </div>


        <div class=" col-md-4">
            <span class="project-detail">Start Date : </span> <span class="text-details"><?= $projectModel->start_date ? date('d-M-Y', strtotime($projectModel->start_date)) : '' ?></span> 
        </div>
        <div class="col-md-8">
            <span class="project-detail">End Date : </span> <span class="text-details"><?= $projectModel->end_date ? date('d-M-Y', strtotime($projectModel->end_date)) : '' ?></span> 
        </div>

        <div class="col-md-4">
            <span class="project-detail">Phone : </span> <span class="text-details"><?= $customerModel->customer_phone ?></span> 
        </div>
        <div class="col-md-8">
            <span class="project-detail">Customer Address : </span> <span class="text-details"><?= $customerModel->customer_address ?></span> 
        </div>
    </div>

    <p>
         <?= Html::button('Add Mistry to Project',['header' => 'Add Mistry to Project', 'size' => 'modal-sm', 'url' => Url::to('index.php?r=project/project-mistry/create&id='.$projectModel->id), 'class' => 'btn btn-success openModal ']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            [
                'attribute' => 'mistry_id',
                'value' => function($model) use($mistry_arr){
                    return $mistry_arr[$model->mistry_id];
                },
                'filter' => $mistry_arr,
            ],
            // 'client_details_project_id',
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
            // 'status',
            // 'created_at',
            // 'updated_at',
            [   
                'header'=>'',
                'format' => 'raw',
                'value' => function($model){
                    return Html::a('Remove', ['project-mistry/remove', 'id' => $model->id ], ['class' => 'btn btn-danger btn-block btn-xs', 'data-confirm' => 'Are you sure !!!']); 
                }
            ],
            [   
                'header'=>'',
                'format' => 'raw',
                'value' => function($model){
                    return Html::button('Edit',['header' => 'Update Project', 'size' => 'modal-sm', 'url' => Url::to('index.php?r=project/project-mistry/update&id='.$model->id), 'class' => 'btn btn-primary btn-block btn-xs openModal ']); 
                },
                'filter' => [ 'In progress' => 'In progress', 'Completed' => 'Completed', 'Cancel' => 'Cancel'],
            ],
            // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
