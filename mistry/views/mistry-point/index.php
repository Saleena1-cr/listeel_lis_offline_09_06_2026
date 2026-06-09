<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\mistry\models\Mistry;
use app\modules\mistry\models\MistryPoint;
use app\modules\scheme\models\MistrySchemeEnrollment;
use app\modules\lottery\models\MistryLotteryEnrollment;
use app\modules\project\models\ClientDetailsMistryProject;
use app\modules\project\models\ProjectMistry;
use app\modules\sales\models\Salesorder;
use app\modules\setup\models\Itemtype;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\mistry\models\MistryPointSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Mistry Points';
$this->params['breadcrumbs'][] = $this->title;

$product_types = ArrayHelper::map(Itemtype::find()->select('id, item_type')->all(), 'id', 'item_type');

$mistry_enroll_scheme = Mistry::find()->select('mistry_type.can_enroll_scheme')->asArray()->leftJoin('mistry_type','mistry_type.id = mistry.mistry_type_id')->where(['mistry.id' => $mistry_id])->one();

$mistry_arr = ArrayHelper::map(Mistry::find()->asArray()->where(['status' => 1])->all(), 'id', 'name');

$subquery_project = ProjectMistry::find()->asArray()->select('client_details_project_id')->where(['mistry_id' => $mistry_id])->groupBy(['client_details_project_id']);

$client_project_arr = ArrayHelper::map(ClientDetailsMistryProject::find()->asArray()->where(['status' => 1])->andWhere(['in', 'id', $subquery_project])->all(), 'id', 'name');

$status = ['Pending' => 'Approval pending', 'Approved' => 'Approved', 'Cancelled' => 'Cancelled'];
$status_color = ['Pending' => 'warning', 'Approved' => 'primary', 'Cancelled' => 'danger'];

$redeem = ['0' => 'No', '1' => 'Yes'];
$redeem_color = ['0' => 'success', '1' => 'warning'];

// calculating mistry point
$model = MistryPoint::find()->asArray()->select('sum(point) as commision, sum(ticket_point) as ticketPoint')->where(['mistry_id'=>$mistry_id])->groupBy('mistry_id')->one();

$model_commission_point = MistrySchemeEnrollment::find()->where(['mistry_scheme_enrollment.mistry_id' => $mistry_id, 'mistry_scheme_enrollment.status' => 1])->leftjoin('mistry_scheme_reward', 'mistry_scheme_reward.id = mistry_scheme_enrollment.mistry_scheme_reward_id')->sum('mistry_scheme_reward.cost_cp') ;

$model_ticket_point = MistryLotteryEnrollment::find()->where(['mistry_lottery_enrollment.mistry_id' => $mistry_id, 'mistry_lottery_enrollment.status' => 1])->leftjoin('mistry_lottery', 'mistry_lottery.id = mistry_lottery_enrollment.mistry_lottery_id')->sum('mistry_lottery.ticket_cost_point');

$year = date('Y');
?>
<div class="mistry-point-index">
    <div class="row mb-0">
      <div class="col-md-6">
          <h2 style="color:#3e2f2f"><?= $mistry_arr[$mistry_id] ?> <span></span> </h2> 
      </div>
      <div class="col-md-6" align="right">
          <button class="btn btn-outline-warning" onclick="window.history.back()"><i class="glyphicon glyphicon-arrow-left" aria-hidden="true"></i> Back</button>
      </div>

      <div class="col-md-12" style="font-size: 17px;">
          <div class="text-info">Commission Point Available : <?= (int)$model['commision'] - (int)$model_commission_point ?></div>
          <div class="text-info">Ticket Point Available : <?= (int)$model['ticketPoint'] - (int)$model_ticket_point ?></div>
      </div>
    </div>

    <p>
        <!-- <?//= Html::a('Create Mistry Point', ['create'], ['class' => 'btn btn-success']) ?> -->
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showFooter' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            // [
            //     'attribute' => 'mistry_id',
            //     'label' => 'Name',
            //     'value' => function($model)use($mistry_arr){
            //         return $mistry_arr[$model->mistry_id];
            //     },
            //     'filter' => false,
            // ],
            [
                'attribute' => 'client_details_project_id',
                'label' => 'Project',
                'value' => function($model)use($client_project_arr){
                    return $client_project_arr[$model->client_details_project_id];
                },
                'filter' => $client_project_arr,
            ],
            [
                'attribute' => 'sales_order_id',
                'label' => 'Sales Order no (Offline)',
                'value' => function($model){
                    $year = date('m', strtotime($model->created_at)) >= 4 ? date('Y', strtotime($model->created_at)) : date('Y', strtotime($model->created_at))-1;
                    $sales_order = Yii::$app->db->createCommand("SELECT sales_order_no FROM lis".$year.".sales_order WHERE id=".$model->sales_order_id)->queryOne();
                    return Html::a($sales_order ? $sales_order['sales_order_no'] : '', ['/sales/salesorder/view', 'id' => $model->sales_order_id], ['target' => '_blank']);
                },
                'format' => 'raw',
                'filter' => false,
            ],
            [
                'attribute' => 'sales_order_id',
                'label' => 'Sale Date',
                'value' => function($model){
                    $year = date('m', strtotime($model->created_at)) >= 4 ? date('Y', strtotime($model->created_at)) : date('Y', strtotime($model->created_at))-1;
                    $sales_order = Yii::$app->db->createCommand("SELECT created_date FROM lis".$year.".sales_order WHERE id=".$model->sales_order_id)->queryOne();
                    return $sales_order ? date('d-M-Y',strtotime($sales_order['created_date'])) : '';
                },
                'filter' => false,
            ],
            [
                'attribute' => 'product_type_id',
                'value' => function($model) use($product_types) {
                    return isset($product_types[$model->product_type_id]) ? $product_types[$model->product_type_id] : $model->product_type_id;
                }
            ],
            [
                'attribute' => 'point',
                'label' => 'Commission Point',
                'value' => function($model){
                    return $model->point;
                },
                'filter' => false,
                'footer' => '<p class="text-danger" style="font-weight:bold;">Total = '. MistryPoint::getTotal($dataProvider->models, 'point') . '</p>',
            ],
            [
                'attribute' => 'ticket_point',
                'label' => 'Ticket Point',
                'value' => function($model){
                    return (int)$model->ticket_point;
                },
                'filter' => false,
                'footer' => '<p class="text-danger" style="font-weight:bold;">Total = '. MistryPoint::getTotal($dataProvider->models, 'ticket_point') . '</p>',
            ],

            [
                'attribute' => 'approval',
                'label' => 'Status',
                'headerOptions' => ['style' => 'text-align: center !important;'],
                'contentOptions' => ['style' => 'text-align: center !important;'],
                'format' => 'raw',
                'value' => function($model)use($status,$status_color){

                    // return Html::button($model->approval,['header' => 'Approve Point', 'size' => 'modal-sm', 'url' => Url::to('index.php?r=mistry/mistry-point/approve-status&id='.$model->id), 'class' => 'btn btn-'.$status_color[$model->approval].' btn-xm openModal']);

                    return Html::button($status[$model->approval],['header' => 'Approve Point', 'size' => 'modal-sm', 'url' => Url::to('index.php?r=mistry/mistry-point/approve-status&id='.$model->id), 'class' => 'btn btn-'.$status_color[$model->approval].' btn-xm openModal']);

                },
                'filter' => $status,
            ],

            [
                'attribute' => 'redeemed',
                'label' => 'Redeem',
                'headerOptions' => ['style' => 'text-align: center !important;'],
                'contentOptions' => ['style' => 'text-align: center !important;'],
                'format' => 'raw',
                'value' => function($model)use($redeem,$redeem_color,$mistry_enroll_scheme){

                    if($mistry_enroll_scheme['can_enroll_scheme']){
                        return Html::button($redeem[$model->redeemed],['url' => '#', 'class' => 'btn btn-'.$redeem_color[$model->redeemed].' btn-xm', 'title' => 'Redeem by scheme', 'style' => 'cursor:default;']);
                    }else{
                        return Html::button($redeem[$model->redeemed],['header' => 'Redeem Point', 'size' => 'modal-sm', 'url' => Url::to('index.php?r=mistry/mistry-point/redeem-status&id='.$model->id), 'class' => 'btn btn-'.$redeem_color[$model->redeemed].' btn-xm openModal']);
                    }
                },
                'filter' => $redeem,
                'visible' => $mistry_enroll_scheme['can_enroll_scheme'] == 1 ? false : true,
            ],
            // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
