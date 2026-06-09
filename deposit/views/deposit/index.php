<?php

use yii\helpers\Html;
use yii\grid\GridView;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\deposit\models\DepositSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Deposits';
$this->params['breadcrumbs'][] = $this->title;

$group = app\modules\setup\models\Groups::find()->where(['name'=>'Bank'])->one();
$bank_list = app\modules\setup\models\Ledgers::find()->where(['group_id'=>$group->id])->orderBy("name ASC")->all();
?>
<div class="deposit-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Deposit', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
		'pager' => [
				'prevPageLabel' => 'Previous',
				'nextPageLabel' => 'Next', 
				'firstPageLabel' => 'First',
				'lastPageLabel' => 'Last',
			],
		  'rowOptions'=>function($model){
                                if($model->status == "CAN")
                                  {
                                    return ['class' => 'danger'];
                                  }
                    },
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

           // 'id',
			'deposit_no',
           [
               'attribute'=>'c_ledger_id',
                //'label' => 'Credit Bank',
                'value' => 'creditLedger.name',
		
				//'filter' => yii\helpers\ArrayHelper::map(app\modules\expenditure\models\Ledgers::find()->orderBy('id')->asArray()->all(), 'id', 'name')
				
				'filter' => Select2::widget([
							'model' => $searchModel,
							'attribute' => 'c_ledger_id',
							'data' => yii\helpers\ArrayHelper::map($bank_list, 'id', 'name'),
							//'theme' => Select2::THEME_BOOTSTRAP,
							//'hideSearch' => true,
							'options' => [
								'placeholder' => 'Type Bank name',
							],
							 'pluginOptions' => [
									'allowClear' => true
								],
						]),

            ],
             [
               'attribute'=>'d_ledger_id',
               // 'label' => 'Debit Bank',
                'value' => 'debitLedger.name',
		
				'filter' => Select2::widget([
							'model' => $searchModel,
							'attribute' => 'd_ledger_id',
							'data' => yii\helpers\ArrayHelper::map($bank_list, 'id', 'name'),
							//'theme' => Select2::THEME_BOOTSTRAP,
							//'hideSearch' => true,
							'options' => [
								'placeholder' => 'Type Bank name',
							],
							 'pluginOptions' => [
									'allowClear' => true
								],
						]),
            ],
            'amount',
             [
               'attribute'=>'created_by',
                'label' => 'Requested By',
                'value' => 'createdUser.username',
		
				'filter' =>  Select2::widget([
							'model' => $searchModel,
							'attribute' => 'created_by',
							'data' => yii\helpers\ArrayHelper::map(app\models\User::find()->orderBy('id')->asArray()->all(), 'id', 'username'),
							//'theme' => Select2::THEME_BOOTSTRAP,
							//'hideSearch' => true,
							'options' => [
								'placeholder' => 'Type Username',
							],
							 'pluginOptions' => [
									'allowClear' => true
								],
						]),
            ],
			  [
               'attribute'=>'approved_by',
                'label' => 'Approved By',
                'value' => 'approvedUser.username',
		
				'filter' => Select2::widget([
							'model' => $searchModel,
							'attribute' => 'approved_by',
							'data' => yii\helpers\ArrayHelper::map(app\models\User::find()->orderBy('id')->asArray()->all(), 'id', 'username'),
							//'theme' => Select2::THEME_BOOTSTRAP,
							//'hideSearch' => true,
							'options' => [
								'placeholder' => 'Type Username',
							],
							 'pluginOptions' => [
									'allowClear' => true
								],
						]),
            ],
            // 'created_date',
            // 'updated_by',
            // 'updated_date',
            // 'approved_by',
            // 'approved_date',
             //'status',
			
			[
               'attribute'=>'status',
                'label' => 'Status',
                'value' => function($models, $key, $index) {
							if($models->status == 'req')
								return 'Requested';
							else if($models->status == 'app') 	
								return 'Approved';
							else 
								return 'Canceled';
							},
		
				'filter' => ['req'=>'Requested','app'=>'Approved']
            ],
			

            /* ['class' => 'yii\grid\ActionColumn',
			'template' => '{view}'], */
			[
                'header'=>'Action',
                'headerOptions' => ['width' => '80'],

                'content' => function($model, $key, $index, $column){
                                if($model->status != "can")
                                  {
                                    return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id])
                                      . Html::a(' '). Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', ['cancel', 'id' => $model->id],['data' => [
                                    'confirm' => 'Are you sure you want to cancel this item?',
                                    'method' => 'post',
                                    ],]);
                                    }else
                                        {
                                            return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['view', 'id' => $model->id]);
                                      }

                                },
             ],
			[

                'format' => 'raw',
                'value' => function($models, $key, $index) {
					if($models->status == "req")
                    {
						return Html::a('Approve',['approve','id'=>$models->id],['class' => 'btn btn-info']);
					}else{return "";}
				}
            ],
        ],
    ]); ?>

</div>
