<?php

use yii\helpers\Html;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\SalesOrderOnlineSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Sales Order Onlines';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sales-order-online-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php // Html::a('Create Sales Order Online', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

            //'id',
            'client_id',
            'date',
            'description',
            'created_by',
            'updated_by',
            'status',
            // 's_date',
            // 'e_date',

            ['class' => 'kartik\grid\ActionColumn', 'template'=>'{view}'],
        ],
    ]); ?>

</div>


<?php
	$this->registerJs("
		$(window).on('load', function() {
			
			//$.get('index.php?r=sales/salesorder/online);	
			/* var tid = setInterval(function() {
				$.ajax({
					url: 'index.php?r=sales/salesorder/online',
				}).success(function(data){
					if ( data ) {
						$('#newOrder').html(data);
					}
					
				});
			}, 10000); */
			/* $.ajax({
				url: 'index.php?r=sales/salesorder/online',
			}).success(function(data){
				alert('boom');
				if ( data ) {
					$('#newOrder').html(data);
				}
				
			}); */
		});
	");
?>