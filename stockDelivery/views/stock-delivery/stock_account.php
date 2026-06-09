<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\stockDelivery\models\StockDeliverySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */



use app\modules\stockDelivery\models\StockDeliveryViewSearch;
use app\modules\stockDelivery\models\StockDelivery;
use app\modules\stockDelivery\models\DeliveredItem;
use app\modules\setup\models\Itemuom;
use app\modules\purchase\models\Entries;
use app\modules\purchase\models\Entryitems;
use app\modules\purchase\models\Entrytypes;
use app\modules\sales\models\Salesorder;
use app\modules\sales\models\Salesitem;

use dosamigos\datepicker\DatePicker;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

$this->title = 'Stock Accounts';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-delivery-view">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php $form = ActiveForm::begin(); ?>
    <div class="row">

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
        <div class="col-sm-1" style="margin-top: 24px;">
         <?= Html::submitButton('Search', ['class' => 'btn btn-primary','value'=>'search' ,'name'=>'search']);?>
        </div>
        <div class="col-sm-2" style="margin-top: 24px;">
        <?= Html::submitButton('Update',['class' => 'btn btn-primary','value'=>'update' ,'name'=>'update','data' => [
                'confirm' => 'Are you sure you want to update?',
                'method' => 'post',
            ],]) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>


    <section class='gridBox'>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'pager' => [
                'prevPageLabel' => 'Previous',
                'nextPageLabel' => 'Next', 
                'firstPageLabel' => 'First',
                'lastPageLabel' => 'Last',
            ],
        'panel'=>['type'=>'primary', 'heading'=>'Stock Accounts'],
        'condensed' => true,
        'rowOptions' => function ($model, $key, $index, $column) {
                    $salesorders=Salesorder::find()->where(['sales_order_no'=>$model->entry->reference])->one();
                    $stock_deliveries = StockDelivery::find()->where(['sales_order_id'=>$salesorders->id])->all();
                    $amount=0;
                    foreach ($stock_deliveries as $key => $stock_delivery) 
                    {

                        $delivery_items= DeliveredItem::find()->where(['stock_delivery_id'=>$stock_delivery->id])->all();
                        foreach ($delivery_items as $key => $delivery_item) 
                        {
                            $default=Itemuom::findOne(['item_id'=>$delivery_item->item_id,'uom_id'=>$delivery_item->item_uom]);
                            //echo $default->id;die();
                            $sales_item= Salesitem::find()->where(['sales_order_id'=>$salesorders->id,'item_id'=>$delivery_item->item_id])->one();
                            $delivery_amt=$sales_item->sales_item_cost_price*$delivery_item->item_qty;
                            $amount=$amount+$delivery_amt;
                           

                        }
                        
                    }
                    
                    //return $amount;
                    return ['style' => 'background-color:' 
                    . (round($amount,2)==$model->amount
                        ? '' : 'red')];
            },
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'entry.reference',    
            [
                'attribute'=>'amount',
                'label'=>'Total Delivered Amount',
                'value'=> function($model){
                    $salesorders=Salesorder::find()->where(['sales_order_no'=>$model->entry->reference])->one();
                    $stock_deliveries = StockDelivery::find()->where(['sales_order_id'=>$salesorders->id])->all();
                    $amount=0;
                    foreach ($stock_deliveries as $key => $stock_delivery) 
                    {

                        $delivery_items= DeliveredItem::find()->where(['stock_delivery_id'=>$stock_delivery->id])->all();
                        foreach ($delivery_items as $key => $delivery_item) 
                        {
                            $default=Itemuom::findOne(['item_id'=>$delivery_item->item_id,'uom_id'=>$delivery_item->item_uom]);
                            //echo $default->id;die();
                            $sales_item= Salesitem::find()->where(['sales_order_id'=>$salesorders->id,'item_id'=>$delivery_item->item_id])->one();
                            $delivery_amt=$sales_item->sales_item_cost_price*$delivery_item->item_qty;
                            $amount=$amount+$delivery_amt;
                           

                        }
                        
                    }
                    
                    return round($amount,2);

                },
            ],
               
            'entry.dr_total',
            'entry.cr_total',
            [
                'attribute'=>'ledger_id',
                'value'=>'ledger.code',
            ],
            'amount',
            'dc',
            'reconciliation_date',
			[
				'attribute'=>'status',
				'value'=> function ($model, $key, $index, $column) {
                    $salesorders=Salesorder::find()->where(['sales_order_no'=>$model->entry->reference])->one();
                    $stock_deliveries = StockDelivery::find()->where(['sales_order_id'=>$salesorders->id])->all();
                    $amount=0;
                    foreach ($stock_deliveries as $key => $stock_delivery) 
                    {
						
                        $delivery_items= DeliveredItem::find()->where(['stock_delivery_id'=>$stock_delivery->id])->all();
                        foreach ($delivery_items as $key => $delivery_item) 
                        {
                            $default=Itemuom::findOne(['item_id'=>$delivery_item->item_id,'uom_id'=>$delivery_item->item_uom]);
                            //echo $default->id;die();
                            $sales_item= Salesitem::find()->where(['sales_order_id'=>$salesorders->id,'item_id'=>$delivery_item->item_id])->one();
                            $delivery_amt=$sales_item->sales_item_cost_price*$delivery_item->item_qty;
                            $amount=$amount+$delivery_amt;
                           

                        }
                    }
                    
                    //return $amount;
                    return (round($amount,2)==$model->amount)? '' : 'Mis-match';
				},
			],

            
            

        ]
    ]); ?>
    </section>
</div>



