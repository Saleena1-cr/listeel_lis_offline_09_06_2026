<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\FinancialyearSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Financialyears';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="financialyear-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Financialyear', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'financial_year_name',
            'financial_year_start_date',
            'financial_year_end_date',
            'financial_year_updated_by',
            // 'financial_year_updated_on',
            // 'financial_year_update_ops',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
