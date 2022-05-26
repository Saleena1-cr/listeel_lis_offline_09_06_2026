<?php

namespace app\modules\stock\controllers;

use Yii;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use yii\helpers\ArrayHelper;
use yii\web\Response;
use yii\filters\AccessControl;

use app\modules\stock\models\StockReceipt;
use app\modules\stock\models\Stock;
use app\modules\stock\models\StockReceiptSearch;
use app\modules\stock\models\StockReceiptViewSearch;
use app\modules\stock\models\PurchaseOrder;
use app\modules\stock\models\PurchaseOrderSearch;
use app\modules\stock\models\ReceivedItem;
use app\modules\stock\models\Model;
use app\modules\stock\models\PurchaseOrderItem;
use app\modules\distribution\models\Warehouse;
use app\modules\distribution\models\Branch;
use app\modules\stock\models\FinancialYear;
use app\modules\setup\models\Status;
use app\modules\sales\models\Counterdailly;
use app\modules\purchase\models\Entries;
use app\modules\purchase\models\Entryitems;
use app\modules\purchase\models\Entrytypes;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;
use app\modules\setup\models\Itemuom;

use app\modules\setup\models\Ledgers;


/**
 * StockReceiptController implements the CRUD actions for StockReceipt model.
 */
class StockReceiptController extends Controller
{
    public function behaviors()
    {
         $behaviors['access'] = [
           'class' => AccessControl::className(),
           'rules' => [
                 [
                       'allow' => true,
                       'roles' => ['@'],
                       'matchCallback' => function ($rule, $action) {

                       $module      = Yii::$app->controller->module->id;
                       $action      = Yii::$app->controller->action->id;
                       $controller  = Yii::$app->controller->id;
                       $route       = "$module/$controller/$action";

                       $post = Yii::$app->request->post();
                       if (\Yii::$app->user->can($route)) {
                             return true;
                        }
                        }
                 ],
             ],
           ];
            return $behaviors;
    }

    /**
     * Lists all PurchaseOrder models.
     * @return mixed
     */
     public function actionIndex()
    {
        $searchModel = new StockReceiptSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

     /**
     * Lists all StockReceipt models.
     * @return mixed
     */

    public function actionIndex_orderd()
    {
            $searchModel = new PurchaseOrderSearch(["purchase_order_status" => "SUB"]);
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index_orderd', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single StockReceipt model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $modelsStockReceipt = $this->findModel($id);
        $modelsReceivedItem  = $modelsStockReceipt->receivedItems;
        $modelPurchaseOrder = PurchaseOrder::findOne(['id' => $modelsStockReceipt->purchase_order_id]);
        $transaction = \Yii::$app->db->beginTransaction();
        try
        {
            if($modelsStockReceipt->stock_receipt_status != "CAN")
            {
                foreach ($modelsReceivedItem as $modelReceivedItem)
                {
                    $modelReceivedItem->received_quantity = $modelReceivedItem->getReceived();
                    $modelReceivedItem->ordered_quantity = $modelReceivedItem->getOrdQty();
                    $modelReceivedItem->remaining_quantity = $modelReceivedItem->getRemQty();
                    if($modelReceivedItem->remaining_quantity > 0.0)
                    {
                        $modelsStockReceipt->stock_receipt_status = "PRC";
                        $flag = $modelsStockReceipt->save(false);
                        break;
                    }else if($modelReceivedItem->remaining_quantity <= 0)
                    {
                        $modelsStockReceipt->stock_receipt_status = "FRC";
                        $modelPurchaseOrder->purchase_order_status = "RCV";
                        if($flag = $modelsStockReceipt->save(false))
                        {
                            $flag = $modelPurchaseOrder->save(false);
                        }
                    }
                }

                if($modelsStockReceipt->stock_receipt_status == "FRC")
                {
                    //$modelsStockReceipt->changeStatus();
                    $counts = StockReceipt::findAll(['purchase_order_id' => $modelsStockReceipt->purchase_order_id]);
                    foreach($counts as $count)
                    {
                        if($count->stock_receipt_status != "CAN")
                        {
                            $count->stock_receipt_status = $modelsStockReceipt->stock_receipt_status;
                            if(!($flag = $count->save(false)))
                            {
                                Yii::$app->getSession()->setFlash('error', "Sorry! failed to change the status of other received");
                                $transaction->roolback();
                                return $this->render('view', [
                                'modelsStockReceipt' => $this->findModel($id),
                                ]);
                            }
                        }
                    }

                }
            }else if($modelsStockReceipt->purchase_order_id == null)
            {
                return $this->render('viewmanual', [
                                          'modelsStockReceipt' => $this->findModel($id),
                                    ]);
            }else
            {
                foreach ($modelsReceivedItem as $modelReceivedItem)
                {
                    $modelReceivedItem->received_quantity = $modelReceivedItem->getReceived();
                    $modelReceivedItem->ordered_quantity = $modelReceivedItem->getOrdQty();
                    $modelReceivedItem->remaining_quantity = $modelReceivedItem->getRemQty();
                    $flag = $modelsStockReceipt->save(false);
                }
            }

            if($flag)
            {
                $transaction->commit();
            }else
            {
                Yii::$app->getSession()->setFlash('error', "Sorry! failed to change the status");
                $transaction->roolback();
            }
        }catch(Exception $e){
            Yii::$app->getSession()->setFlash('error', "Sorry! failed to change the status");
            $transaction->roolback();
        }
        return $this->render('view', [
            'modelsStockReceipt' => $this->findModel($id),
        ]);
    }

    public function actionViewmanual($id)
    {
        return $this->render('viewmanual', [
            'modelsStockReceipt' => $this->findModel($id),
        ]);
    }

    // to create Job Listing for the Labour Charge application
    public function createJob($id) {
        $so = StockReceipt::find()->where(['id'=>$id])->one();
        $items = ReceivedItem::find()->asArray()->where(['stock_receipt_id'=>$so->id])->andWhere(['>', 'def_item_qty', 0])->all();

        $transaction = Yii::$app->db3->beginTransaction();

        $username = Yii::$app->user->identity->username;
        $jobListing = Yii::$app->db3->createCommand("INSERT INTO job_listing(sales_order_no, created_by) VALUE('".$so->stock_receipt_no."', '".$username."')")->execute();

        if($jobListing) {
            // order by desc added in case labour job is created twice, then the items will be added under the latest job created
            $jobListing = Yii::$app->db3->createCommand("SELECT job_listing_id FROM job_listing where sales_order_no='".$so->stock_receipt_no."' AND record_status='1' ORDER BY job_listing_id DESC")->queryOne();
            $jobListingId = $jobListing['job_listing_id'];
            $itemArray = [];
            foreach ($items as $item) {
                $itemArray[] = [$jobListingId, $item['item_id'], $item['def_item_qty'], $username];
            }
            // print_r($itemArray);die;
            $flag = Yii::$app->db3->createCommand()->batchInsert('job_listing_items', ['job_listing_id', 'product_id', 'qty', 'created_by'], $itemArray)->execute();
            if($flag) {
                $so->labour_lock = '1';
                $so->labour_by = $username;
                $so->save(false);
                $transaction->commit();
                // Yii::$app->db->createCommand("UPDATE sales_order SET job_created='1' WHERE sales_order_no='".$sales_order_no."'")->execute();
                Yii::$app->session->setFlash('success', 'Labour Charge successfully created!');
            } else {
                $transaction->rollback();
                Yii::$app->session->setFlash('danger', 'Failed to create Labour Charge!. Please try again!');
            }
        } else {
            $transaction->rollback();
            Yii::$app->session->setFlash('danger', 'Failed to create Labour Charge!. Please try again!');
        }
    }

    // labour create confirmation form
    public function actionLabour($id) {
        return $this->renderAjax('labour', [
            'id' => $id
        ]);
    }

    public function actionCreateJob($id) {
        $this->createJob($id);

        return $this->redirect(Yii::$app->request->referrer);
    }

    public function actionNolabour($id) {
        $so = StockReceipt::find()->where(['id'=>$id])->one();
        $so->labour_lock = '2';
        $so->labour_by = Yii::$app->user->identity->username;
        $so->save(false);
        Yii::$app->session->setFlash('info', 'Labour Charge skipped for this Stock Receipt');
        return $this->redirect(Yii::$app->request->referrer);
    }

    /**
     * Displays a single PurchaseOrder model.
     * @param integer $id
     * @return mixed
     */
    public function actionViewpurchaseorder($id)
    {
        return $this->render('viewpurchaseorder', [
            'modelsPurchaseOreder' => $this->findModelPurchase($id),
        ]);
    }

    /**
     * Creates a new StockReceipt model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */



public function actionCreate($id)
    {
        $modelsStockReceipt = new StockReceipt();
        $modelsReceivedItem = [new ReceivedItem];
        $modelPurchaseOrder = $this->findModelPurchase($id);
        $modelsPurchaseOrderItem  = $modelPurchaseOrder->purchaseOrderItems;
        $modelsStock = new Stock();
        $amount = 0.0;
        $modelsEntries = new Entries();


        $modelsStockReceipt->purchase_order_id = $modelPurchaseOrder->id;

        $modelsStockReceipt->stock_receipt_status = "RCV";

        $status = Status::findOne(['id'=> $modelPurchaseOrder->purchase_order_status]);
        $modelsStockReceipt->display_status = $status->status_desc;


        $max = FinancialYear::find()->where(['id' => FinancialYear::find()->max('id')])->one();

        $modelsStockReceipt->financial_year = $max->id;
        $modelsStockReceipt->stock_receipt_updated_on = date('Y-m-d H:m:s');
        $modelsStockReceipt->stock_receipt_update_ops = "ADD";
        $modelsStockReceipt->stock_receipt_updated_by = Yii::$app->user->identity->username;



        foreach ($modelsPurchaseOrderItem as $i => $modelPurchaseOrderItem)
        {
            $modelsReceivedItem[$i] = new ReceivedItem();
            $modelsReceivedItem[$i]->item_id = $modelPurchaseOrderItem->item_id;

            $item_name = Item::FindOne(['id' => $modelPurchaseOrderItem->item_id]);
            $modelsReceivedItem[$i]->display_item_name = $item_name->item_code;

            $orderUom = Uom::findOne(['id'=>$modelPurchaseOrderItem->purchase_order_item_uom]);
            $modelsReceivedItem[$i]->ordered_uom = $orderUom->uom_code;
            $modelsReceivedItem[$i]->ordered_quantity = $modelPurchaseOrderItem->purchase_order_item_qty;

            $uom = $this->uomListDef($item_name->id);
            $modelsReceivedItem[$i]->def_item_uom = $uom->id;
            $modelsReceivedItem[$i]->display_def_uom = $uom->uom_code;


            $uom = $this->uomListAlt($item_name->id);
            if($uom != null){
            $modelsReceivedItem[$i]->alt_item_uom = $uom->id;
            $modelsReceivedItem[$i]->display_alt_uom = $uom->uom_code;
            }
            else {
                $modelsReceivedItem[$i]->display_alt_uom = "not available";
            }

            $modelsReceivedItem[$i]->def_item_qty = 0;

            $modelsStockReceipt->k = $i+1;

            //varaible used in calculation during accounting
            $costOfEachItem[$i] = $modelPurchaseOrderItem->purchase_order_item_rate;
        }



        if($modelsStockReceipt->load(Yii::$app->request->post()))
        {
            $modelsReceivedItem = Model::createMultiple(ReceivedItem::classname());
            Model::loadMultiple($modelsReceivedItem, Yii::$app->request->post());

                 // validate all models
                $valid = $modelsStockReceipt->validate();
                $valid = Model::validateMultiple($modelsReceivedItem) && $valid;



            if ($valid)
            {
                    $transaction = \Yii::$app->db->beginTransaction();
                try
                {
                    if($modelsStockReceipt->stock_receipt_no == null)
                    {
                        $today=date('Y-m-d');
                        $counter_order_no=Counterdailly::findOne("stock_receipt_no");
                        if($counter_order_no->day==$today)
                        {
                        $counter_order_no->value = $counter_order_no->value+1;
                        }
                        else
                        {
                            $counter_order_no->value = 1;
                            $counter_order_no->day = $today;
                        }
                        $modelsStockReceipt->stock_receipt_no="STR".date('dmy').$counter_order_no->value;
                        $counter_order_no->save(false);
                    }

                    if ($flag = ($modelsStockReceipt->save(false)))
                    {//assigning the stock receipt number automatiacally

                        foreach ($modelsReceivedItem as $i => $modelReceivedItem)
                        {
                            $modelReceivedItem->stock_receipt_id = $modelsStockReceipt->id;

                            //----------------------------to change the cost price of item---------------------------
                                //$modelReceivedItem->changeCostPrice($modelsStockReceipt->purchase_order_id,$modelReceivedItem->item_id,$modelReceivedItem->def_item_qty,$modelReceivedItem->def_item_uom);
                                $numberOfIteminStock = 0;
                                $totalItems = 0;
                                $itemPrice = 0;
                                $average = 0;
                                $items = ItemUom::findAll(['item_id' => $modelReceivedItem->item_id]);

                                foreach($items as $item)
                                {
                                    if($item->uom_id == $modelReceivedItem->def_item_uom)
                                    {
                                        $itemPrice = $item->item_cost_price;
                                        break;
                                    }
                                }

                                $purchaseItems = PurchaseOrderItem::findAll(['purchase_order_id' => $modelsStockReceipt->purchase_order_id]);

                                foreach($purchaseItems as $purchaseitem)
                                {
                                    if($purchaseitem->item_id == $modelReceivedItem->item_id)
                                    {
                                    $purchasePrice = $purchaseitem->purchase_order_item_rate;
                                    break;
                                    }
                                }

                                if($itemPrice>0)
                                {
                                    if( $itemPrice != $purchasePrice)
                                    {
                                        $itemsInStock = Stock::findAll(['item_id' => $modelReceivedItem->item_id, 'uom_id'=>$modelReceivedItem->def_item_uom]);//get stock of the item

                                        foreach($itemsInStock as $stockItem)
                                        {
                                            $numberOfIteminStock = $numberOfIteminStock + $stockItem->quantity;
                                        }

                                        $totalItems = $numberOfIteminStock + $modelReceivedItem->def_item_qty;
                                        $totalPrice = (($numberOfIteminStock * $itemPrice) + ($modelReceivedItem->def_item_qty * $purchasePrice));

                                        $average = $totalPrice / $totalItems;

                                        $item->item_cost_price = $average;

                                        if(!($flag = $item->save(false)))
                                        {
                                            $transaction->rollBack();
                                            Yii::$app->getSession()->setFlash('error',"sorry!failed to change the cost price");
                                            return $this->render('create',[
                                            'modelsStockReceipt' => $modelsStockReceipt,
                                            'modelPurchaseOrder' => $modelPurchaseOrder,
                                            'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                                            'modelsReceivedItem' =>   $modelsReceivedItem,
                                            ]);
                                        }
                                    }
                                }
                            //------------------end of changing the cost price----------------------------------------
                            //-------------------------------------updating def stock item------------------------------
                                //$reportDef = $modelsStock->getStockitem($modelReceivedItem->item_id,$modelReceivedItem->warehouse_id,$modelReceivedItem->def_item_uom,$modelReceivedItem->def_item_qty);
                                $modelStockItem = new Stock();
                                $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->count();
                                $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->all();

                                if($stockWarehouseCount > 0)
                                {
                                    foreach($stockWarehouse as $stockwarehouse)
                                    {
                                        if($stockwarehouse->item_id == $modelReceivedItem->item_id && $stockwarehouse->uom_id == $modelReceivedItem->def_item_uom)
                                        {
                                            $stockwarehouse->quantity = $stockwarehouse->quantity + $modelReceivedItem->def_item_qty;
                                            $itemNotFound = 0;
                                            $stockwarehouse->last_transaction_type = 'REC';
                                            $stockwarehouse->last_transaction_id = $modelsStockReceipt->id;
                                            $stockwarehouse->last_transaction_item_id = $modelReceivedItem->id;
                                            $stockwarehouse->last_transaction_status = 'ACT';
                                            if(!($flag = $stockwarehouse->save(false)))
                                            {
                                                $transaction->rollBack();
                                                Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the def stock item");
                                                return $this->render('create',[
                                                'modelsStockReceipt' => $modelsStockReceipt,
                                                'modelPurchaseOrder' => $modelPurchaseOrder,
                                                'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                                                'modelsReceivedItem' =>   $modelsReceivedItem,
                                                ]);
                                            }else{
													break;
												}
                                        }
                                        else
                                        {
                                            $itemNotFound = 1;
                                        }
                                    }

                                    if($itemNotFound == 1)
                                    {//warehouse exist and
										$modelStockItem = new Stock();
                                        $modelStockItem->warehouse_id = $modelReceivedItem->warehouse_id;
                                        $modelStockItem->item_id = $modelReceivedItem->item_id;
                                        $modelStockItem->uom_id = $modelReceivedItem->def_item_uom;
                                        $modelStockItem->quantity = $modelReceivedItem->def_item_qty;
                                        $modelStockItem->last_transaction_type = 'REC';
                                        $modelStockItem->last_transaction_id = $modelsStockReceipt->id;
                                        $modelStockItem->last_transaction_item_id = $modelReceivedItem->id;
                                        $modelStockItem->last_transaction_status = 'ACT';
                                        if(!($flag = $modelStockItem->save(false)))
                                        {
                                            $transaction->rollBack();
                                            Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the def stock item");
                                            return $this->render('create',[
                                            'modelsStockReceipt' => $modelsStockReceipt,
                                            'modelPurchaseOrder' => $modelPurchaseOrder,
                                            'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                                            'modelsReceivedItem' =>   $modelsReceivedItem,
                                            ]);
                                        }
                                    }
                                }
                                else
                                {//item is not present in the warehouse so create a new one
                                    $modelStockItem = new Stock();
                                    $modelStockItem->warehouse_id = $modelReceivedItem->warehouse_id;
                                    $modelStockItem->item_id = $modelReceivedItem->item_id;
                                    $modelStockItem->uom_id = $modelReceivedItem->def_item_uom;
                                    $modelStockItem->quantity = $modelReceivedItem->def_item_qty;
                                    $modelStockItem->last_transaction_type = 'REC';
                                    $modelStockItem->last_transaction_id = $modelsStockReceipt->id;
                                    $modelStockItem->last_transaction_item_id = $modelReceivedItem->id;
                                    $modelStockItem->last_transaction_status = 'ACT';
                                    if(!($flag = $modelStockItem->save(false)))
                                    {
                                        $transaction->rollBack();
                                        Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the def stock item");
                                        return $this->render('create',[
                                        'modelsStockReceipt' => $modelsStockReceipt,
                                        'modelPurchaseOrder' => $modelPurchaseOrder,
                                        'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                                        'modelsReceivedItem' =>   $modelsReceivedItem,
                                      ]);
                                    }
                                }
                            //------------end of updating def stock item-----------------------------------------------
                           //---------------updating alt stock item if any--------------------------------------------
                                if($modelReceivedItem->alt_item_uom != NULL && $modelReceivedItem->alt_item_qty != NULL)
                                {// $reportAlt = $modelsStock->getStockitem($modelReceivedItem->item_id,$modelReceivedItem->warehouse_id,$modelReceivedItem->alt_item_uom,$modelReceivedItem->alt_item_qty);
                                    $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->count();
                                    $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->all();

                                    if($stockWarehouseCount > 0)
                                    {
                                        foreach($stockWarehouse as $stockwarehouse)
                                        {
                                            if($stockwarehouse->item_id == $modelReceivedItem->item_id && $stockwarehouse->uom_id == $modelReceivedItem->alt_item_uom)
                                            {
                                                $stockwarehouse->quantity = $stockwarehouse->quantity + $modelReceivedItem->alt_item_qty;
                                                $stockwarehouse->last_transaction_type = 'REC';
                                                $stockwarehouse->last_transaction_id = $modelsStockReceipt->id;
                                                $stockwarehouse->last_transaction_item_id = $modelReceivedItem->id;
                                                $stockwarehouse->last_transaction_status = 'ACT';
                                                $itemNotFound = 0;
                                                if(!($flag = $stockwarehouse->save(false)))
                                                {
                                                    $transaction->rollBack();
                                                    Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the alt stock item");
                                                    return $this->render('create',[
                                                    'modelsStockReceipt' => $modelsStockReceipt,
                                                    'modelPurchaseOrder' => $modelPurchaseOrder,
                                                    'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                                                    'modelsReceivedItem' =>   $modelsReceivedItem,
                                                  ]);
                                                }else{
													break;
												}
                                            }else
                                            {
                                                    $itemNotFound = 1;
                                            }
                                        }
                                        if($itemNotFound == 1)
                                            {//item is found but it not the uom
												$modelStockItem = new Stock();
                                                $modelStockItem->warehouse_id = $modelReceivedItem->warehouse_id;
                                                $modelStockItem->item_id = $modelReceivedItem->item_id;
                                                $modelStockItem->uom_id = $modelReceivedItem->alt_item_uom;
                                                $modelStockItem->quantity = $modelReceivedItem->alt_item_qty;
                                                $modelStockItem->last_transaction_type = 'REC';
                                                $modelStockItem->last_transaction_id = $modelsStockReceipt->id;
                                                $modelStockItem->last_transaction_item_id = $modelReceivedItem->id;
                                                $modelStockItem->last_transaction_status = 'ACT';
                                                if(!($flag = $modelStockItem->save(false)))
                                                {
                                                        $transaction->rollBack();
                                                        Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the alt stock item");
                                                        return $this->render('create',[
                                                        'modelsStockReceipt' => $modelsStockReceipt,
                                                        'modelPurchaseOrder' => $modelPurchaseOrder,
                                                        'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                                                        'modelsReceivedItem' =>   $modelsReceivedItem,
                                                      ]);
                                                }
                                            }
                                        }
                                    else
                                    { //item is not present in the warehouse so create a new one
                                                $modelStockItem = new Stock();
                                                $modelStockItem->warehouse_id = $modelReceivedItem->warehouse_id;
                                                $modelStockItem->item_id = $modelReceivedItem->item_id;
                                                $modelStockItem->uom_id = $modelReceivedItem->alt_item_uom;
                                                $modelStockItem->quantity = $modelReceivedItem->alt_item_qty;
                                                $modelStockItem->last_transaction_type = 'REC';
                                                $modelStockItem->last_transaction_id = $modelsStockReceipt->id;
                                                $modelStockItem->last_transaction_item_id = $modelReceivedItem->id;
                                                $modelStockItem->last_transaction_status = 'ACT';
                                                if(!($flag = $modelStockItem->save(false)))
                                                {
                                                        $transaction->rollBack();
                                                        Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the alt stock item");
                                                        return $this->render('create',[
                                                        'modelsStockReceipt' => $modelsStockReceipt,
                                                        'modelPurchaseOrder' => $modelPurchaseOrder,
                                                        'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                                                        'modelsReceivedItem' =>   $modelsReceivedItem,
                                                      ]);
                                                }
                                    }
                                }
                            //---------------------end of updating alt stock item------------------------------

                            if (! ($flag = $modelReceivedItem->save(false))) {
                                    $transaction->rollBack();
                                    break;
                            }

                            // varaible used during the accounting
                            $amount = $amount + ($costOfEachItem[$i] * $modelReceivedItem->def_item_qty);
                        }
                    }
                    if ($flag)
                    {//accounting part
//JMS                        $name =  "Payment";
                        $name =  "Journal";
                                        $entryType = Entrytypes::findOne(['label' => $name]);
                                        $credit = "STCKRCV";
                                        $creditLedger = Ledgers::FindOne(['code' => $credit]);
                                        $yo = "STORE";
                                        $debitLedger = Ledgers::FindOne(['code' => $yo]);
                        //************************************accounting start here------------------------------
                            //$report = $modelsEntries->getCreateEntries($entryType->id,$amount,$modelsStockReceipt->stock_receipt_remarks,$modelPurchaseOrder->purchase_order_no,$creditLedger->id,$debitLedger->id);

                            //----------entries creation---------------------------------------------------------------

                            $modelsEntries->entrytype_id     = $entryType->id;
                            $modelsEntries->date             = date('Y-m-d');
                            $modelsEntries->dr_total         = $modelsEntries->cr_total = $amount;
                            $modelsEntries->narration        = $modelsStockReceipt->stock_receipt_remarks;
                            $modelsEntries->reference        = $modelPurchaseOrder->purchase_order_no;
                            //------------------------
                            $max = Entries::find()
                                    ->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
                                    ->one();
                             if($max == null){
                                 $modelsEntries->number = 1;
                             }else{
                                $modelsEntries->number = $max->number + 1;
                             }

                            //---------------------------------end of entries--------------
                            //-------------------------------entries item----------------
                            if($flag = $modelsEntries->save(false))
                            {
                                $modelsEntryitemsCredit     = new Entryitems();
                                $modelsEntryitemsDebit      = new Entryitems();

                                $modelsEntryitemsCredit->entry_id     = $modelsEntries->id;
                                $modelsEntryitemsCredit->ledger_id    = $creditLedger->id;
                                $modelsEntryitemsCredit->amount       = $amount;
                                $modelsEntryitemsCredit->dc           = "C";
                                $modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
                                if($flag = $modelsEntryitemsCredit->save(false))
                                {
                                    $modelsEntryitemsDebit->entry_id     = $modelsEntries->id;
                                    $modelsEntryitemsDebit->ledger_id    = $debitLedger->id;
                                    $modelsEntryitemsDebit->amount       = $amount;
                                    $modelsEntryitemsDebit->dc           = "D";
                                    $modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
                                    if(!($flag = $modelsEntryitemsDebit->save(false)))
                                    {
                                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
                                        $transaction->rollBack();
                                        return $this->render('create',[
                                        'modelsStockReceipt' => $modelsStockReceipt,
                                        'modelPurchaseOrder' => $modelPurchaseOrder,
                                        'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                                        'modelsReceivedItem' =>   $modelsReceivedItem,
                                         ]);
                                    }
                                }else
                                {
                                    Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
                                    $transaction->rollBack();
                                     return $this->render('create',[
                                    'modelsStockReceipt' => $modelsStockReceipt,
                                    'modelPurchaseOrder' => $modelPurchaseOrder,
                                    'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                                    'modelsReceivedItem' =>   $modelsReceivedItem,
                                    ]);
                                }
                            }
                            else
                            {
                                Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
                                $transaction->rollBack();
                                return $this->render('create',[
                                    'modelsStockReceipt' => $modelsStockReceipt,
                                    'modelPurchaseOrder' => $modelPurchaseOrder,
                                    'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                                    'modelsReceivedItem' =>   $modelsReceivedItem,
                                ]);
                            }
                        //-----------------------end of entries item----------------------------------------------
                        //*********************************end of accounting-------------------------------------
                        if($flag && $modelPurchaseOrder->save(false))
                        {
                            $transaction->commit();
                            return $this->redirect(['view', 'id' => $modelsStockReceipt->id]);
                         }
                    }
                } catch (Exception $e) {
                           $transaction->rollBack();
                    }
            }else
            {
                return $this->render('create',[
                'modelsStockReceipt' => $modelsStockReceipt,
                'modelPurchaseOrder' => $modelPurchaseOrder,
                'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                'modelsReceivedItem' =>   $modelsReceivedItem,
                ]);
            }

        }
        else
        {
              return $this->render('create', [
                'modelsStockReceipt' => $modelsStockReceipt,
                'modelPurchaseOrder' => $modelPurchaseOrder,
                'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
            ]);
        }
    }

    /**
     * Updates an existing StockReceipt model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $modelsStockReceipt = $this->findModel($id);
        $modelsReceivedItem  = $modelsStockReceipt->receivedItems;
        $modelPurchaseOrder = PurchaseOrder::findOne(['id' => $modelsStockReceipt->purchase_order_id]);
        $modelsPurchaseOrderItem  = $modelPurchaseOrder->purchaseOrderItems;

        $status = Status::findOne(['id'=> $modelPurchaseOrder->purchase_order_status]);
        $modelsStockReceipt->display_status = $status->status_desc;
        $modelsStockReceipt->stock_receipt_updated_on = date('Y-m-d H:m:s');
        $modelsStockReceipt->stock_receipt_update_ops = "UPD";
        $modelsStockReceipt->stock_receipt_updated_by = Yii::$app->user->identity->username;

        foreach ($modelsReceivedItem as $i => $modelReceivedItem){

            $item_name = Item::FindOne(['id' => $modelsPurchaseOrderItem[$i]->item_id]);
            $modelsReceivedItem[$i]->display_item_name = $item_name->item_code;

            $orderUom = Uom::findOne(['id'=>$modelsPurchaseOrderItem[$i]->purchase_order_item_uom]);
            $modelReceivedItem->ordered_uom = $orderUom->uom_code;
            $modelReceivedItem->ordered_quantity = $modelsPurchaseOrderItem[$i]->purchase_order_item_qty;

            $uom = $this->uomListDef($item_name->id);
            $modelReceivedItem->display_def_uom = $uom->uom_code;

            $uom = $this->uomListAlt($item_name->id);
            if($uom != null){
            $modelReceivedItem->display_alt_uom = $uom->uom_code;
            }else{
                $modelReceivedItem->display_alt_uom = "not available";
            }

            $modelsStockReceipt->k = $i+1;
        }

        if ($modelsStockReceipt->load(Yii::$app->request->post())) {
            $oldIDs = ArrayHelper::map($modelsPurchaseOrderItem , 'id', 'id');
            $modelsReceivedItem  = Model::createMultiple(ReceivedItem ::classname(), $modelsReceivedItem );
            Model::loadMultiple($modelsReceivedItem , Yii::$app->request->post());
            $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($modelsReceivedItem , 'id', 'id')));
            // validate all models
            $valid = $modelsStockReceipt->validate();
            $valid = Model::validateMultiple($modelsReceivedItem ) && $valid;

            if ($valid) {
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                    if ($flag = $modelsStockReceipt->save(false)) {
                        if (! empty($deletedIDs)) {
                            ReceivedItem::deleteAll(['id' => $deletedIDs]);
                        }
                         foreach ($modelsReceivedItem as $modelReceivedItem) {
                                $modelReceivedItem->stock_receipt_id = $modelsStockReceipt->id;

                                if (! ($flag = $modelReceivedItem->save(false))) {
                                    $transaction->rollBack();
                                    break;
                                }
                            }
                          }
                        if ($flag) {
                            $transaction->commit();
                            return $this->redirect(['view', 'id' => $modelsStockReceipt->id]);
                        }
                        } catch (Exception $e) {
                           $transaction->rollBack();
                    }
            }else
                {
                     return $this->render('update', [
                                        'modelsStockReceipt' => $modelsStockReceipt,
                                        'modelPurchaseOrder' => $modelPurchaseOrder,
                                        'modelsPurchaseOrderItem' =>  $modelsPurchaseOrderItem ,
                                        'modelsReceivedItem' =>  $modelsReceivedItem  ]);
                }

        } else {
            return $this->render('update', [
                'modelsStockReceipt' => $modelsStockReceipt,
                'modelPurchaseOrder' => $modelPurchaseOrder,
                'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
            ]);
        }
    }

    /**
     * Deletes an existing StockReceipt model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the StockReceipt model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return StockReceipt the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($modelsStockReceipt = StockReceipt::findOne($id)) !== null) {
            return $modelsStockReceipt;
        }else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

     protected function findModelPurchase($id)
    {
        if (($model = PurchaseOrder::findOne($id)) !== null) {
            return $model;
        }else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

     public function uomListAlt($id)
    {

        $ITEM = new Item; // varaible of item
        $ITEM = Item::findOne($id);
        $items = new Itemuom;   // varaible of itemuom
        $countItem = new Itemuom;
        $countItem = Itemuom::find()->where(['item_id' => $id])->count();
        $items = Itemuom::find()->where(['item_id' => $id])->all();
        if($countItem > 0)
            {
                foreach($items as $item )
                        {
                            $d_uom = Uom::findOne($item->uom_id);
                            if($item->uom_id != $ITEM->item_def_uom )
                            //echo '<option value="'.$d_uom->id.'">'.$d_uom->uom_code.'</option>';
                            return $d_uom;
                        }
            }
        else{
            //echo "<option> 0 </option>";
            return null;
        }
    }

    public function uomListDef($id)
    {

        $ITEM = new Item; // varaible of item
        $ITEM = Item::findOne($id);
        $d_uom = Uom::findOne($ITEM->item_def_uom);
        //echo '<option value="'.$d_uom->id.'">'.$d_uom->uom_code.'</option>';
        return $d_uom;

    }


    public function actionItemlist($id)
    {
        $countItem = Warehouse::find()->where(['branch_id' => $id])->count();
        $warehouses = Warehouse::find()->where(['branch_id' => $id])->all();
        if($countItem > 0)
            {
                foreach($warehouses as $warehouse )
                        {
                            echo '<option value="'.$warehouse->id.'">'.$warehouse->warehouse_name.'</option>';
                        }
            }

    }

    public function actionBack()
    {

         return $this->redirect('index.php?r=stock%2Fstock-receipt');
    }

    public function actionManual()
    {

         return $this->redirect('index.php?r=stockManual%2Fstock-receipt%2Fcreate');
    }


    public function actionCancelation($id)
    {
        $modelsStockReceipt = $this->findModel($id);
        $modelsReceivedItem  = $modelsStockReceipt->receivedItems;
        $modelsStock = new Stock();

        $modelsStockReceipt->stock_receipt_updated_on = date('Y-m-d H:m:s');
        $modelsStockReceipt->stock_receipt_update_ops = "ADD";
        $modelsStockReceipt->stock_receipt_updated_by = Yii::$app->user->identity->username;

        $modelsStockReceipt->stock_receipt_status = "CAN";
        $transaction = \Yii::$app->db->beginTransaction();
        try
        {
            if($modelsStockReceipt->save(false))
            {//accounting part assingnig all variable
                $amount = 0.0;

                $modelPurchaseOrder = $this->findModelPurchase($modelsStockReceipt->purchase_order_id);
                $modelsPurchaseOrderItem  = $modelPurchaseOrder->purchaseOrderItems;
                foreach ($modelsPurchaseOrderItem as $i => $modelPurchaseOrderItem)
                {
                     $costOfEachItem[$i] = $modelPurchaseOrderItem->purchase_order_item_rate;
                }
                $name =  "Receipt";
                $entryType = Entrytypes::findOne(['label' => $name]);
                $credit = "STORE";
                $creditLedger = Ledgers::FindOne(['code' => $credit]);
                $yo = "STCKRCV";
                $debitLedger = Ledgers::FindOne(['code' => $yo]);
                //end of accounting variable

                foreach ($modelsReceivedItem as $i => $modelReceivedItem)
                {
                    // varaible used during the accounting
                    $amount = $amount + ($costOfEachItem[$i] * $modelReceivedItem->def_item_qty);
                    //

                    //----------------------------to change the cost price of item---------------------------
                                
                                $numberOfIteminStock = 0;
                                $totalItems = 0;
                                $itemPrice = 0;
                                $average = 0;
                                $items = ItemUom::findAll(['item_id' => $modelReceivedItem->item_id]);

                                foreach($items as $item)
                                {
                                    if($item->uom_id == $modelReceivedItem->def_item_uom)
                                    {
                                        $itemPrice = $item->item_cost_price;
                                        break;
                                    }
                                }

                                $purchaseItems = PurchaseOrderItem::findAll(['purchase_order_id' => $modelsStockReceipt->purchase_order_id]);

                                foreach($purchaseItems as $purchaseitem)
                                {
                                    if($purchaseitem->item_id == $modelReceivedItem->item_id)
                                    {
                                    $purchasePrice = $purchaseitem->purchase_order_item_rate;
                                    break;
                                    }
                                }

                                if($itemPrice>0)
                                {
                                    if( $itemPrice != $purchasePrice)
                                    {
                                        $itemsInStock = Stock::findAll(['item_id' => $modelReceivedItem->item_id, 'uom_id'=>$modelReceivedItem->def_item_uom]);//get stock of the item

                                        foreach($itemsInStock as $stockItem)
                                        {
                                            $numberOfIteminStock = $numberOfIteminStock + $stockItem->quantity;
                                        }

                                        $receiveItem = 0 - + $modelReceivedItem->def_item_qty;//receive item should be -ve as it is cancel
                                        $totalItems = $numberOfIteminStock + $receiveItem;
                                        $totalPrice = (($numberOfIteminStock * $itemPrice) + ($receiveItem * $purchasePrice));

                                        $average = $totalPrice / $totalItems;

                                        $item->item_cost_price = $average;

                                        if(!($flag = $item->save(false)))
                                        {
                                            $transaction->rollBack();
                                            Yii::$app->getSession()->setFlash('error',"sorry!failed to change the cost price");
                                            return $this->redirect('index.php?r=stock%2Fstock-receipt');
                                        }
                                    }
                                }
                //------------------end of changing the cost price----------------------------------------

                    //-------------------Redo the def Stock item as it get cancel-------------------------
                    
                    $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->count();
                    $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->all();

                    if($stockWarehouseCount > 0)
                    {
                        foreach($stockWarehouse as $stockwarehouse)
                        {
                            if($stockwarehouse->item_id == $modelReceivedItem->item_id && $stockwarehouse->uom_id == $modelReceivedItem->def_item_uom)
                            {
                                $stockwarehouse->quantity = $stockwarehouse->quantity - $modelReceivedItem->def_item_qty;
                                $stockwarehouse->last_transaction_type = 'REC';
                                $stockwarehouse->last_transaction_id = $modelsStockReceipt->id;
                                $stockwarehouse->last_transaction_item_id = $modelReceivedItem->id;
                                $stockwarehouse->last_transaction_status = 'CAN';
                                if(!($flag = $stockwarehouse->save(false)))
                                {
                                    Yii::$app->getSession()->setFlash('error', 'Sorry, faild in updating the def stock .');
                                    $transaction->rollBack();
                                    return $this->redirect('index.php?r=stock%2Fstock-receipt');
                                }else{
                                    break;
                                }
                            }
                        }
                    }
                    //-----------------------end of redoing-------------------------------------------------
                    //----------------------updating stock item(alt)----------------------------------------
                    if($modelReceivedItem->alt_item_uom != NULL && $modelReceivedItem->alt_item_qty != NULL)
                    {
                        // $reportAlt = $modelsStock->getCancel($modelReceivedItem->item_id,$modelReceivedItem->warehouse_id,$modelReceivedItem->alt_item_uom,$modelReceivedItem->alt_item_qty);
                        $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->count();
                        $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->all();

                        if($stockWarehouseCount > 0)
                        {
                            foreach($stockWarehouse as $stockwarehouse)
                            {
                                if($stockwarehouse->item_id == $modelReceivedItem->item_id && $stockwarehouse->uom_id == $modelReceivedItem->alt_item_uom)
                                {
                                    $stockwarehouse->quantity = $stockwarehouse->quantity - $modelReceivedItem->alt_item_qty;
                                    $stockwarehouse->last_transaction_type = 'REC';
                                    $stockwarehouse->last_transaction_id = $modelsStockReceipt->id;
                                    $stockwarehouse->last_transaction_item_id = $modelReceivedItem->id;
                                    $stockwarehouse->last_transaction_status = 'CAN';
                                    if(!($flag = $stockwarehouse->save(false)))
                                    {
                                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in updating the alt stock .');
                                        $transaction->rollBack();
                                        return $this->redirect('index.php?r=stock%2Fstock-receipt');
                                    }
                                    else
                                    {
                                        break;
                                    }
                                }
                            }
                        }

                    }
                }
                    //--------------------------------end-----------------------------------------------
                    //**************************canceling acounting part-------------------------------------

                    $remark = "Cancelation of order";
                    //$reportAcc =  $modelsEntries->getCreateEntries($entryType->id,$amount,$remark,$modelPurchaseOrder->purchase_order_no,$creditLedger->id,$debitLedger->id);
                    //----------entries creation---------------------------------------------------------------
                    $modelsEntries = new Entries();
                    $modelsEntries->entrytype_id     = $entryType->id;
                    $modelsEntries->date             = date('Y-m-d');
                    $modelsEntries->dr_total         = $modelsEntries->cr_total = $amount;
                    $modelsEntries->narration        = $remark;
                    $modelsEntries->reference        = $modelPurchaseOrder->purchase_order_no."_C";
                    //------------------------
                    $max = Entries::find()
                            ->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
                            ->one();
                    if($max == null)
                    {
                        $modelsEntries->number = 1;
                    }
                    else
                    {
                        $modelsEntries->number = $max->number + 1;
                    }

                    //---------------------------------end of entries--------------
                    //-------------------------------entries item----------------
                    if($flag = $modelsEntries->save(false))
                    {
                        $modelsEntryitemsCredit     = new Entryitems();
                        $modelsEntryitemsDebit      = new Entryitems();

                        $modelsEntryitemsCredit->entry_id     = $modelsEntries->id;
                        $modelsEntryitemsCredit->ledger_id    = $creditLedger->id;
                        $modelsEntryitemsCredit->amount       = $amount;
                        $modelsEntryitemsCredit->dc           = "C";
                        $modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
                        if($flag = $modelsEntryitemsCredit->save(false))
                        {
                            $modelsEntryitemsDebit->entry_id     = $modelsEntries->id;
                            $modelsEntryitemsDebit->ledger_id    = $debitLedger->id;
                            $modelsEntryitemsDebit->amount       = $amount;
                            $modelsEntryitemsDebit->dc           = "D";
                            $modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
                            if(!($flag = $modelsEntryitemsDebit->save(false)))
                            {
                                Yii::$app->getSession()->setFlash('error', 'Sorry, faild in cancelling account entry item in Debit .');
                                $transaction->rollBack();
                                return $this->redirect('index.php?r=stock%2Fstock-receipt');
                            }
                        }
                        else
                        {
                            Yii::$app->getSession()->setFlash('error', 'Sorry, faild in cancelling account entry item in Credit .');
                            $transaction->rollBack();
                            return $this->redirect('index.php?r=stock%2Fstock-receipt');
                        }
                    }
                    else
                    {
                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in cancelling account entry .');
                        $transaction->rollBack();
                        return $this->redirect('index.php?r=stock%2Fstock-receipt');
                    }

                    //-----------------------end of entries item----------------------------------------------
                    //*****************************cancellation done------------------------------------------
                if($flag)
                {

                    $transaction->commit();
                    return $this->redirect('index.php?r=stock%2Fstock-receipt');
                }
            }
            else
            {
                Yii::$app->getSession()->setFlash('error', 'error in changing the status.');
                           $transaction->rollBack();
                           return $this->redirect('index.php?r=stock%2Fstock-receipt');
            }
        }
        catch (Exception $e)
        {
            Yii::$app->getSession()->setFlash('error', 'error error error.');
            $transaction->rollBack();
            return $this->redirect('index.php?r=stock%2Fstock-receipt');
        }

    }

    //cancelation for manula receivedItems
     public function actionCancelationmanual($id)
    {
        $modelsStockReceipt = $this->findModel($id);
        $modelsReceivedItem  = $modelsStockReceipt->receivedItems;
        $modelsStock = new Stock();

        $modelsStockReceipt->stock_receipt_updated_on = date('Y-m-d H:m:s');
        $modelsStockReceipt->stock_receipt_update_ops = "ADD";
        $modelsStockReceipt->stock_receipt_updated_by = Yii::$app->user->identity->username;

		$modelsStockReceipt->stock_receipt_status = "CAN";
		$transaction = \Yii::$app->db->beginTransaction();
        try
        {
            if($flag = $modelsStockReceipt->save(false))
            {

				//accounting part assingnig all variable
				$amount = 0.0;
				$name =  "Receipt";
    			$entryType = Entrytypes::findOne(['label' => $name]);
				$credit = "STORE";
				$creditLedger = Ledgers::FindOne(['code' => $credit]);
				$yo = "CASH";
				$debitLedger = Ledgers::FindOne(['code' => $yo]);
				//end of accounting variable
				foreach ($modelsReceivedItem as $i => $modelReceivedItem)
                {
					//for accounting
					$amount = $amount + ($modelReceivedItem->def_item_price * $modelReceivedItem->def_item_qty );
					//////
                    //-------------------Redo the def Stock item as it get cancel-------------------------
                        //$report = $modelsStock->getCancel($modelReceivedItem->item_id,$modelReceivedItem->warehouse_id,$modelReceivedItem->def_item_uom,$modelReceivedItem->def_item_qty);
                        $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->count();
                        $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->all();
                        if($stockWarehouseCount > 0)
                        {
                            foreach($stockWarehouse as $stockwarehouse)
                            {
                                if($stockwarehouse->item_id == $modelReceivedItem->item_id && $stockwarehouse->uom_id == $modelReceivedItem->def_item_uom)
                                {
                                    $stockwarehouse->quantity = $stockwarehouse->quantity - $modelReceivedItem->def_item_qty;
                                    $stockwarehouse->last_transaction_type = 'REC';
                                    $stockwarehouse->last_transaction_id = $modelsStockReceipt->id;
                                    $stockwarehouse->last_transaction_item_id = $modelReceivedItem->id;
                                    $stockwarehouse->last_transaction_status = 'CAN';
                                    if(!($flag = $stockwarehouse->save(false)))
                                    {
                                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in updating the def stock .');
                                        $transaction->rollBack();
                                        return $this->redirect('index.php?r=stock%2Fstock-receipt');
                                    }
                                    else
                                    {
                                        break;
                                    }
                                }
                            }
                        }
                    //-----------------------end of redoing-------------------------------------------------
                    //----------------------updating stock item(alt)----------------------------------------
                        if($modelReceivedItem->alt_item_uom != NULL && $modelReceivedItem->alt_item_qty != NULL)
                        {
                            // $reportAlt = $modelsStock->getCancel($modelReceivedItem->item_id,$modelReceivedItem->warehouse_id,$modelReceivedItem->alt_item_uom,$modelReceivedItem->alt_item_qty);
                            $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->count();
                            $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->all();
                            if($stockWarehouseCount > 0)
                            {
                                foreach($stockWarehouse as $stockwarehouse)
                                {
                                    if($stockwarehouse->item_id == $modelReceivedItem->item_id && $stockwarehouse->uom_id == $modelReceivedItem->alt_item_uom)
                                    {
                                        $stockwarehouse->quantity = $stockwarehouse->quantity - $modelReceivedItem->alt_item_qty;
                                        $stockwarehouse->last_transaction_type = 'REC';
                                        $stockwarehouse->last_transaction_id = $modelsStockReceipt->id;
                                        $stockwarehouse->last_transaction_item_id = $modelReceivedItem->id;
                                        $stockwarehouse->last_transaction_status = 'CAN';
                                        if(!($flag = $stockwarehouse->save(false)))
                                        {
                                            Yii::$app->getSession()->setFlash('error', 'Sorry, faild in updating the alt stock .');
                                            $transaction->rollBack();
                                            return $this->redirect('index.php?r=stock%2Fstock-receipt');
                                        }else{
                                            break;
                                        }
                                    }
                                }
                            }
                        }
                    //--------------------------------end-----------------------------------------------
                }
                //*************--------accounting start-------------------------------------------
                    $remark = "Cancelation of order";
                    //$reportAcc = $modelsEntries->getCreateEntries($entryType->id,$amount,$remark,$modelsStockReceipt->stock_receipt_no,$creditLedger->id,$debitLedger->id);
                    //----------entries creation---------------------------------------------------------------
                    $modelsEntries = new Entries();
                    $modelsEntries->entrytype_id     = $entryType->id;
                    $modelsEntries->date             = date('Y-m-d');
                    $modelsEntries->dr_total         = $modelsEntries->cr_total = $amount;
                    $modelsEntries->narration        = $remark;
                    $modelsEntries->reference        = $modelsStockReceipt->stock_receipt_no."_C";
                    //------------------------
                    $max = Entries::find()
                                    ->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
                                    ->one();
                    if($max == null)
                    {
                        $modelsEntries->number = 1;
                    }else{
                        $modelsEntries->number = $max->number + 1;
                    }

                    //---------------------------------end of entries--------------
                    //-------------------------------entries item----------------
                    if($flag = $modelsEntries->save(false))
                    {
                        $modelsEntryitemsCredit     = new Entryitems();
                        $modelsEntryitemsDebit      = new Entryitems();

                        $modelsEntryitemsCredit->entry_id     = $modelsEntries->id;
                        $modelsEntryitemsCredit->ledger_id    = $creditLedger->id;
                        $modelsEntryitemsCredit->amount       = $amount;
                        $modelsEntryitemsCredit->dc           = "C";
                        $modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
                        if($flag = $modelsEntryitemsCredit->save(false))
                        {
                            $modelsEntryitemsDebit->entry_id     = $modelsEntries->id;
                            $modelsEntryitemsDebit->ledger_id    = $debitLedger->id;
                            $modelsEntryitemsDebit->amount       = $amount;
                            $modelsEntryitemsDebit->dc           = "D";
                            $modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
                            if(!($flag = $modelsEntryitemsDebit->save(false)))
                            {
                                Yii::$app->getSession()->setFlash('error', 'Sorry, faild in cancelling account entry item in Debit .');
                                $transaction->rollBack();
                                return $this->redirect('index.php?r=stock%2Fstock-receipt');
                            }
                        }else
                        {
                            Yii::$app->getSession()->setFlash('error', 'Sorry, faild in cancelling account entry item in Credit .');
                            $transaction->rollBack();
                            return $this->redirect('index.php?r=stock%2Fstock-receipt');
                        }
                    }else
                    {
                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in cancelling account entry .');
                        $transaction->rollBack();
                        return $this->redirect('index.php?r=stock%2Fstock-receipt');
                    }
                    //-----------------------end of entries item----------------------------------------------
                //*****************************cancellation done------------------------------------------
                if($flag)
                    {
                        $transaction->commit();
                        return $this->redirect('index.php?r=stock%2Fstock-receipt');
                    }
            }
            else
            {
                Yii::$app->getSession()->setFlash('error', 'error in changing the status.');
                $transaction->rollBack();
                return $this->redirect('index.php?r=stock%2Fstock-receipt');
            }
		}catch (Exception $e)
        {
            Yii::$app->getSession()->setFlash('error', 'error error error .');
            $transaction->rollBack();
            return $this->redirect('index.php?r=stock%2Fstock-receipt');
        }

    }
}
