<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\mistry\models\Mistry;
use app\modules\lottery\models\MistryLotteryEnrollment;

$this->title = 'Mistry Lottery Enrollments';
$this->params['breadcrumbs'][] = $this->title;

$subquery = MistryLotteryEnrollment::find()->asArray()->select('mistry_id')->where(['mistry_lottery_id' => $model_lottery->id]);
$mistry_arr = ArrayHelper::map(Mistry::find()->where(['status' => 1])->andWhere(['in', 'id', $subquery])->all(), 'id', 'name');
$win_arr = ['0' => 'NO', '1' => 'YES'];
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
.card-design{
    margin-bottom: 20px;
    border: 1px #e1dede solid;
    padding: 12px;
    width: 250px;
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    text-align: center;
}
</style>

<div class="mistry-lottery-enrollment-index">

    <div class="row mb-0">
      <div class="col-md-6">
          <h2 style="color:#3e2f2f"><?= $this->title ?></h2> 
      </div>
      <div class="col-md-6" align="right">
          <button class="btn btn-outline-warning" onclick="window.history.back()"><i class="glyphicon glyphicon-arrow-left" aria-hidden="true"></i> Back</button>
      </div>
    </div>

    <div class="row" style="margin-top:20px;margin-bottom:20px;">
      <div class="col-md-6">
          <span class="project-detail">Name : </span> <span class="text-details"><?= $model_lottery->name ?></span>
      </div>
      <div class="col-md-3">
          <span class="project-detail">Ticket Cost Point : </span> <span class="text-details"><?= $model_lottery->ticket_cost_point ?></span>
      </div>
      <div class="col-md-3">
          <span class="project-detail">Reward Amount : </span> <span class="text-details"><?= $model_lottery->amount ?></span>
      </div>
      <div class="col-md-6">
          <span class="project-detail">Start Date : </span> <span class="text-details"><?= date('d-M-Y', strtotime($model_lottery->start_date)) ?></span>
      </div>
      <div class="col-md-3">
          <span class="project-detail">End Date : </span> <span class="text-details"><?= date('d-M-Y', strtotime($model_lottery->end_date)) ?></span>
      </div>
      <div class="col-md-3">
          <span class="project-detail">Lottery Date : </span> <span class="text-details"><?= date('d-M-Y', strtotime($model_lottery->next_lottery_date)) ?></span>
      </div>
      <div class="col-md-12">
          <span class="project-detail">Description : </span> <span class="text-details"><?= $model_lottery->description ?></span>
      </div>
      
    </div>

    <p>
     <!-- <?//= Html::a('Create Mistry Lottery Enrollment', ['create'], ['class' => 'btn btn-success']) ?>  -->
     <?php if(floor((strtotime(date("Y-m-d")) - strtotime($model_lottery->next_lottery_date))/(60*60*24)) == 0) { ?>
        <?= Html::a('Spin Lottery', ['spin-lottery', 'id' => $model_lottery->id], ['class' => 'btn btn-success']) ?> 
      <?php } else { ?>
        <button class="btn btn-success disabled" title="Action to be taken on Lottery Spin date (<?= date("Y-m-d",  strtotime($model_lottery->next_lottery_date)) ?>)">Spin Lottery</button>
      <?php } ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            
            // 'id',
            [
                'attribute' =>  'mistry_id',
                'value' => function($model)use($mistry_arr){
                    return $mistry_arr[$model->mistry_id];
                },
                'format' => 'raw',
                'filter' => $mistry_arr,
            ],
            // 'mistryLottery.name',
            [
                'attribute' =>  'phase',
                'value' => function($model){
                    return $model->phase != null ? $model->phase . ' Phase': '';
                },
                'format' => 'raw',
            ],
            [
                'attribute' =>  'win',
                'value' => function($model)use($win_arr){
                    if($model->win == 0){
                        return '<span class="text-danger">'.$win_arr[$model->win].'</span>';
                    }else{
                        return '<span class="text-success" style="font-weight:bold;">'.$win_arr[$model->win].'</span>';
                    }
                    
                },
                'format' => 'raw',
                'filter' => $win_arr,
            ],
            [
                'attribute' =>  'lottery_date',
                'value' => function($model){
                    return isset($model->lottery_date) ? date('d-M-Y', strtotime($model->lottery_date)) : '';
                },
                'format' => 'raw',
                'filter' => false,
            ],
            'reward_amount',
            // 'lottery_date',
            // 'status',
            // 'created_at',

            // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
