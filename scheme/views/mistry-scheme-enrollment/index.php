<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use dosamigos\datepicker\DatePicker;
use app\modules\mistry\models\Mistry;
use app\modules\scheme\models\MistryScheme;
use app\modules\scheme\models\MistrySchemeEnrollment;
use app\modules\scheme\models\MistrySchemeReward;

$subquery = MistrySchemeEnrollment::find()->select('mistry_id')->where(['status' => 1])->andWhere(['mistry_scheme_id' => $model_scheme->id]);
$mistry_arr = ArrayHelper::map(Mistry::find()->where(['status' => 1])->andWhere(['in', 'id', $subquery])->all(), 'id', 'name');
$subquery2 = MistryScheme::find()->select('id')->where(['status' => 1])->andWhere(['id' => $model_scheme->id]);
$mistry_reward_arr = ArrayHelper::map(MistrySchemeReward::find()->where(['status' => 1])->andWhere(['in', 'mistry_scheme_id', $subquery2])->all(), 'id', 'name');

$this->title = 'Scheme Details';
$this->params['breadcrumbs'][] = $this->title;

$online_url = Yii::$app->params['online_url'];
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

<div class="mistry-scheme-enrollment-index">

    <div class="row mb-0">
      <div class="col-md-6">
          <span style="color:#3e2f2f; font-size: 3rem;"><?= $this->title ?></span> 
      </div>
      <div class="col-md-6" align="right">
          <button class="btn btn-outline-warning" onclick="window.history.back()"><i class="glyphicon glyphicon-arrow-left" aria-hidden="true"></i> Back</button>
      </div>
    </div>

    <div class="row" style="margin-top:20px;margin-bottom:20px;">
      <div class="col-md-6">
          <span class="project-detail">Name : </span> <span class="text-details"><?= $model_scheme->name ?></span>
      </div>
      <div class="col-md-3">
          <span class="project-detail">Start Date : </span> <span class="text-details"><?= date('d-M-Y', strtotime($model_scheme->start_date)) ?></span>
      </div>
      <div class="col-md-3">
          <span class="project-detail">End Date : </span> <span class="text-details"><?= date('d-M-Y', strtotime($model_scheme->end_date)) ?></span>
      </div>
      <div class="col-md-12">
          <span class="project-detail">Description : </span> <span class="text-details"><?= $model_scheme->description ?></span>
      </div>
      
    </div>

    <div class="row">
        <?php foreach ($model_scheme_rewards as $key => $model_scheme_reward) { ?>
            <div class="col-md-3">
                <div class="card-body card-design">
                    <div class="text-details">
                        <?= $model_scheme_reward->name ?>      
                    </div>
                    <img class="<?= $model_scheme_reward->photo == '' ? 'd-none' : '' ?>" src="<?= $model_scheme_reward->photo == '' ? Yii::getAlias('@web').'/img/no_image3.jpg' : $online_url.$model_scheme_reward->photo   ?>" width="90px" height="80px"/>   
                    <br><br>
                    <div class="text-dark small" style="font-weight:bold;">
                        <div>Available : <?php echo $model_scheme_reward->quantity - MistrySchemeEnrollment::find()->where(['status' => 1, 'reward_type' => 'Prize', 'mistry_scheme_id' => $model_scheme->id, 'mistry_scheme_reward_id' => $model_scheme_reward->id])->count();?> 
                            / <?= $model_scheme_reward->quantity ?>
                        </div>
                        <div>Point : <?= $model_scheme_reward->cost_cp ?></div>
                        <div>Valphotoue in Cash : <?= $model_scheme_reward->value_in_cash ?></div>
                    </div>
                </div>
            </div>
            
        <?php } ?>
    </div>
    
    <p class="text-details"> Rewarded Mistry List :
       <!--  <?//= Html::button('Add Mistry to Scheme',['header' => 'Add Mistry to Scheme', 'size' => 'modal-md', 'url' => Url::to('index.php?r=scheme/mistry-scheme-enrollment/create&id='.$model_scheme->id), 'class' => 'btn btn-success openModal ']) ?> -->
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'mistry_id',
                'value' => function($model) use($mistry_arr){
                    return $mistry_arr[$model->mistry_id];
                },
                'filter' => $mistry_arr,
            ],
            [
                'attribute' => 'mistry_scheme_reward_id',
                'value' => function($model) use($mistry_reward_arr){
                    return $mistry_reward_arr[$model->mistry_scheme_reward_id];
                },
                'filter' => $mistry_reward_arr,
            ],
            

            [
                'attribute' => 'created_at',
                'value' => function($model){
                    return $model->created_at ? date('d-M-Y', strtotime($model->created_at)) : '';
                },
                'filter' =>  DatePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'created_at',
                            'template' => '{addon}{input}',
                            'clientOptions' => [
                                'autoclose' => true,
                                'format' => 'dd-M-yyyy'
                            ],
                        ])
                ,'label' => 'Date'
            ],
            [   
                'header'=>'Reward Status',
                'format' => 'raw',
                'value' => function($model){
                    if($model->collected == 0){
                        return Html::a('Reward', ['mistry-scheme-enrollment/collect', 'id' => $model->id ], ['class' => 'btn btn-success btn-block btn-xs', 'data-confirm' => 'Are you sure !!!']); 
                    }else{
                        return '<span class="text-success">Rewarded</span>';
                    }
                    
                }
            ],

            [   
                'header'=>'',
                'format' => 'raw',
                'value' => function($model){
                    return Html::a('Remove', ['mistry-scheme-enrollment/remove', 'id' => $model->id ], ['class' => 'btn btn-danger btn-block btn-xs', 'data-confirm' => 'Are you sure !!!']); 
                }
            ],
            // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
