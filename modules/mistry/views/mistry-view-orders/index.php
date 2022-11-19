<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

use app\modules\mistry\models\Mistry;
$approve_arr = ['0' => 'Pending', '1' => 'Approved'];

/* @var $this yii\web\View */
/* @var $searchModel app\modules\mistry\models\MistryViewOrdersSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$mistry_arr = ArrayHelper::map(Mistry::find()->asArray()->where(['status' => 1])->all(),'id','name');
$this->title = 'Mistry View Orders Request';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-view-orders-index">

    <h3><?= Html::encode($this->title) ?></h3>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'mistry_id',
                'value' => function($model)use($mistry_arr){
                    return $mistry_arr[$model->mistry_id];
                },

            ],
            'sales_order_id',
            [
                'attribute' => 'view_approved',
                'value' => function($model)use($approve_arr){
                    return $approve_arr[$model->view_approved];
                },
            ],
            [
                'class' => ActionColumn::className(),
                'template' => '{update} ',
                'buttons' => [

                    'update' => function ($url, $model) {
                        if($model->view_approved == 0){
                            return Html::button('<span class="glyphicon glyphicon-ok text-white
                            "></span> Approve',['header' => 'Mistry view request', 'size' => 'modal-sm', 'url' => Url::to('index.php?r=mistry/mistry-view-orders/update&id='.$model->id), 'class' => 'btn btn-success openModal ']);

                        }else{
                            return '';
                        }
                        
                    },

                    
                ]
            ],

            // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
