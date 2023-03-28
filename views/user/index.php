<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\UserSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Users';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">
    <p>
        <?= Html::a('Role/Permission', ['/admin/permission'], ['class' => 'btn btn-success']) ?>
    </p>

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'username',
            'first_name',
            'last_name',
            //'auth_key',
            //'password_hash',
            //'password_reset_token',
            'email:email',
            // 'status',
            // 'created_at',
            // 'updated_at',

			['class' => 'yii\grid\ActionColumn'],
            [
                'header'=>'Action',
                'headerOptions' => ['width' => '80'],

                'content' => function($model, $key, $index, $column){
                                    return Html::a('Login As', ['login-as', 'id' => $model->id], ['class' => 'btn btn-primary']);                                    
                                },
             ]
            /*[
                'header'=>'Action',
                'headerOptions' => ['width' => '80'],

                'content' => function($model, $key, $index, $column){

//                                    return Html::a('Reset Password', ['reset_password', 'id' => $model->id], ['class' => 'btn btn-success']).Html::a(' <br/>'). Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']);
                                    return Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']);                                    
                                },
             ],*/
        ],
    ]); ?>

</div>
