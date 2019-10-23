
<?php

use yii\helpers\Html;
use yii\grid\GridView;

use app\modules\stock\models\StockReceiptSearch;
use app\modules\stock\models\StockReceiptViewSearch;
use app\modules\stock\models\ReceivedItemSearch;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\stock\models\StockReceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Stock Receipts';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-receipt-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p><?= Html::a(' Go Back ', ['back'], ['class' => 'btn btn-success']) ?></p>

   <?php
        $searchModel_item = new StockReceiptViewSearch(['id'=>$modelsStockReceipt->id]);
        $dataProvider = $searchModel_item->search(Yii::$app->request->queryParams);

    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'financialYear.financial_year_name',
            'status.status_desc',
            'stock_receipt_no',
            'purchaseOrder.purchase_order_no',
            'stock_receipt_truck_no',
            'branch.branch_name',
            'stock_receipt_updated_by',
            'stock_receipt_updated_on',
            'stock_receipt_update_ops',
            'stock_receipt_remarks',

            //['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>

<div class="received-item-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?php
        $searchModel_item = new ReceivedItemSearch(['stock_receipt_id'=>$modelsStockReceipt->id]);
        $dataProvider = $searchModel_item->search(Yii::$app->request->queryParams);

    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [


            'id',
            'stock_receipt_id',
            'item.item_code',
            'warehouse.warehouse_name',

            [
                         'attribute'=>'def_item_uom',
                         'label'=>'def UOM',
                         'format'=>'raw',
                         'content'=>function($data){
                                return $data->getDefUom();
                          }
            ],
             'def_item_qty',
            // 'received_item_updated_by',
            // 'received_item_updated_on',
            // 'received_item_update_ops',

             [
                         'attribute'=> 'alt_item_uom',
                         'label'=>'Alt UOM',
                         'format'=>'raw',
                         'content'=>function($data){
                                return $data->getAltUom();
                          }
            ],
             'alt_item_qty',


             [
                         'attribute'=> 'ordered_quantity',
                         'label'=>'Ord Qty',
                         'format'=>'raw',
                         'content'=>function($data){
                                return $data->getOrdQty();
                          }
            ],
            [
                         'attribute'=> 'received_quantity',
                         'label'=>'Rcv Qty',
                         'format'=>'raw',
                         'content'=>function($data){
                                return $data->getReceived();
                          }
            ],
            [
                         'attribute'=> 'remaining_quantity',
                         'label'=>'Rem Qty',
                         'format'=>'raw',
                         'content'=>function($data){
                                return $data->getRemQty();
                          }
            ],




        ],
    ]); ?>

</div>


