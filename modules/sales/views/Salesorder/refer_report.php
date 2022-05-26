<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\data\Sort;
use yii\helpers\ArrayHelper;

use app\modules\setup\models\Branch;
use app\models\User;
use dosamigos\datepicker\DatePicker;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\sales\models\SalesorderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Sales Responsible Report';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesorder-index">

    <h1><?= Html::encode($this->title) ?></h1>
   
	<?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-sm-3">
            <?=
            $form->field($model, 'refer_by')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(User::find()->all(),'username','username'),
                'language' => 'en',
                'options' => ['placeholder' => 'Refer by'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]);
            ?>
        </div>

        <div class="col-sm-3">
            <?= $form->field($model, 'start_date')->widget(
                DatePicker::className(), [
                    'language' => 'en',
                    //'size' => 'lg',
                    'clientOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd'
                    ],
                    'options' => ['placeholder' => 'Select Start_date', 'required'=>true],

            ]);?>
        </div>
        <div class="col-sm-3">
            <?= $form->field($model, 'end_date')->widget(
                DatePicker::className(), [
                   'language' => 'en',
                    //'size' => 'lg',
                    'clientOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd'
                    ],
                    'options' => ['placeholder' => 'Select End_date', 'required'=>true],
            ]);?>

        </div>
        <div class="col-sm-2" style="margin-top: 24px;">
        <?= Html::submitButton('Search',['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
		'pager' => [
				'prevPageLabel' => 'Previous',
				'nextPageLabel' => 'Next', 
				'firstPageLabel' => 'First',
				'lastPageLabel' => 'Last',
			],
		'rowOptions' => function($model){
        				if($model->sales_order_status == "CAN")	{
							return ['class' => 'danger'];
						} else if ($model->sales_order_status == "FDL") {
							return ['class' => 'info'];
						} else if ($model->sales_order_status == "PRO") {
                            return ['class' => 'warning'];
                        } else {
							return [];
						}
          			},
        'showPageSummary'=>true,
        'condensed' => true,
        'pjax'=>true,
        'striped'=>true,
        'hover'=>true,
        'panel'=>['type'=>'primary', 'heading'=>'Sales Responsible report'],

        'columns' => [
            //['class' => 'kartik\grid\SerialColumn'],

            //'id',
            //'financial_year_id',
            /*[
				'attribute'=>'refer_by',
				//'width'=>'210px',
				//'value'=>'refer_by',
				'filterType'=>GridView::FILTER_SELECT2,
				'filter'=>ArrayHelper::map(User::find()->all(),'username','username'),
				'filterWidgetOptions'=>[
					'pluginOptions'=>['allowClear'=>true],
				],
				'filterInputOptions'=>['placeholder'=>'Any employee'],
				
            ],*/
            //'branch.branch_name',
			'refer_by',
            'sales_order_no',
            [
                'label'=>'Status',
                'attribute'=>'sales_order_status',
                'value'=>'status.status_desc',
            ],
            
            [
            	'label'=>'Customer Name',
            	'attribute'=>'customer_id',
				'value'=>'customer.customer_name',
            ],
            [
                'attribute'=>'sales_order_net_total',
                'format'=>['decimal', 2],
                'pageSummary'=>true,
            ],
            'created_date',
            
             
        ],

    ]); ?>

</div>
<?php
$script = <<< JS
    $('document').ready(function() {
        $('#salesorder-start_date').change(function() 
        {
            var start_date =$('#salesorder-start_date').val();
            $('#salesorder-end_date').val(start_date)  
        });
        
    });
JS;
$this->registerJs($script);
?>
