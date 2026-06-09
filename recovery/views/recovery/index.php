<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\data\Sort;
use yii\helpers\ArrayHelper;

use yii\bootstrap\Modal;
use yii\helpers\Url;

use app\modules\setup\models\Customer;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\recovery\models\RecoverySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Recoveries';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="recovery-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::button('Create Recovery',['value' => Url::to('index.php?r=recovery/recovery/customer'), 'class' => 'btn btn-success', 'id' => 'modalButton']) ?>
    </p>

    <?php
            Modal::begin([
                    'header' => '<h4>Customer</h4>',
                    'id'    => 'modal',
                    'size'  => 'modal-lg',
					'options' => [
                        //'id' => 'kartik-modal',
                        'tabindex' => false // important for Select2 to work properly
                    ],
                ]);

            echo "<div id ='modalContent'></div>";

            Modal::end();   
    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'receipt_no',
            'status',
            [
            'attribute'=>'cr_id',
            'width'=>'210px',
            'value'=>function ($model, $key, $index, $widget) {
                return $model->customer->customer_name;
            },
            'filterType'=>GridView::FILTER_SELECT2,
            'filter'=>ArrayHelper::map(Customer::find()->orderBy('')->asArray()->all(), 'id', 'customer_name'),
            'filterWidgetOptions'=>[
                'pluginOptions'=>['allowClear'=>true],
            ],
            'filterInputOptions'=>['placeholder'=>'Any category'],
            //'group'=>true,  // enable grouping
             //'group'=>true,  // enable grouping
            //'subGroupOf'=>1 // supplier column index is the parent group
            ],
            'paymentOption.payment_option',
            'amount',
            'selected_sales_order',
            // 'Remark:ntext',

            [
                'header'=>'Action',
                'headerOptions' => ['width' => '80'],
                
                'content' => function($model, $key, $index, $column){
                                if($model->status != "CAN"  )
                                  { 
                                    return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id])
                                      . Html::a(' '). Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['cancel', 'id' => $model->id],['data' => [
                                    'confirm' => 'Are you sure you want to cancel this item?',
                                    'method' => 'post',
                                    ],]);
                                   }else{
                                      return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]);
                                   } 
                            }
            ],
        ],
    ]); ?>

</div>

