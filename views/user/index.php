<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;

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
            [
                'attribute' => 'biometric_id',
                'value' => function($model) {
                    return Html::a($model->biometric_id ? $model->biometric_id : '<span class="text-danger">Set ID</span>', '#!', ['url' => Url::to(['updatebiometricid', 'id' => $model->id]), 'class' => 'openModal block', 'size' => 'modal-sm', 'header' => 'Update Biometric ID']);
                },
                'format' => 'raw'
            ],
            [
                'attribute' => 'status',
                'value' => function($model) {
                    $status = [10 => 'Active', 0 => 'Inactive'];
                    return Html::a($status[$model->status], '#!', ['url' => Url::to(['updatestatus', 'id' => $model->id]), 'class' => 'openModal block', 'size' => 'modal-sm', 'header' => 'Update status']);
                },
                'filter' => [10 => 'Active', 0 => 'Inactive'],
                'format' => 'raw'
            ],

			[
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update}',
            ],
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

<style type="text/css">
.block {
    display: block;
}
</style>
