<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\mistry\models\MistryPointSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Mistry Points';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-point-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Mistry Point', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'mistry_id',
            'client_details_project_id',
            'sales_order_id',
            'point',
            // 'original_point',
            // 'approval',
            // 'approval_taken_by',
            // 'approval_taken_date',
            // 'redeemed',
            // 'redeemed_date',
            // 'created_at',
            // 'updated_at',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
