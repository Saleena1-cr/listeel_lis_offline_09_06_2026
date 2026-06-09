<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\expenditure\models\ExpenditureSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Expenditures';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expenditure-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Expenditure', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions'=>function($model){
                                if($model->status == "CAN")
                                  {
                                    return ['class' => 'danger'];
                                  }
                    },
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'expenditure_no',
            'branch.branch_name',
            'cledger.name',
            'dledger.name',
            'amount',
            'remark:ntext',

            [
                'header'=>'Action',
                'headerOptions' => ['width' => '80'],

                'content' => function($model, $key, $index, $column){
                                if($model->status != "CAN")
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
        ],
    ]); ?>

</div>
