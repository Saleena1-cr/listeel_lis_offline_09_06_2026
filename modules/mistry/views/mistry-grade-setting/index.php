<?php

use yii\helpers\Html;
use yii\grid\GridView;

use yii\bootstrap\Modal;
use yii\helpers\Url;


$this->title = 'Mistry Grade Settings';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-grade-setting-index">

    <h2><?= Html::encode($this->title) ?></h2>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::button('Create Mistry Grade',['header' => 'Create Mistry Grade Setting', 'size' => 'modal-md', 'url' => Url::to('index.php?r=mistry/mistry-grade-setting/create'), 'class' => 'btn btn-success openModal ']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'mistry_grade_id',
            'product_type_id',
            'no_of_unit',
            'status',
            // 'created_at',
            // 'updated_at',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
