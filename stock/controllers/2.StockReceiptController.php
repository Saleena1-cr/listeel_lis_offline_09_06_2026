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
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;
use app\modules\setup\models\Itemuom;
use app\modules\setup\models\Status;
use app\modules\sales\models\Counterdailly;
use app\modules\purchase\models\Entries;
use app\modules\purchase\models\Entryitems;
use app\modules\purchase\models\Entrytypes;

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

        if($modelsStockReceipt->stock_receipt_status != "CAN" || $modelsStockReceipt->stock_receipt_status != "FRC"){
            $transaction = \Yii::$app->db->beginTransaction();
                    try {
                        foreach ($modelsReceivedItem as $modelReceivedItem){
                                        $modelReceivedItem->received_quantity = $modelReceivedItem->getReceived();
                                        $modelReceivedItem->ordered_quantity = $modelReceivedItem->getOrdQty();
                                        $modelReceivedItem->remaining_quantity = $modelReceivedItem->getRemQty();
                                        if($modelReceivedItem->remaining_quantity > 0.0){
                                                $modelsStockReceipt->stock_receipt_status = "PRC";
                                                $flag = $modelsStockReceipt->save(false);
                                                break;
                                        }else if($modelReceivedItem->remaining_quantity <= 0){
                                                $modelsStockReceipt->stock_receipt_status = "FRC";
                                                $modelPurchaseOrder->purchase_order_status = "RCV";
                                                if($flag = $modelsStockReceipt->save(false)){
                                                       $flag = $modelPurchaseOrder->save(false);
                                                    }
                                        }
                                    }
                                    if($flag){
                                        if($modelsStockReceipt->stock_receipt_status == "FRC"){
                                            $modelsStockReceipt->changeStatus();
                                            $transaction->commit();
                                        }
                                    }
                                } catch (Exception $e) {
                           $transaction->rollBack();
                    }
         }else if($modelsStockReceipt->purchase_order_id == null){
                        return $this->render('viewmanual', [
                                                'modelsStockReceipt' => $this->findModel($id),
                                            ]);
                }else{
                        foreach ($modelsReceivedItem as $modelReceivedItem){
                                                    $modelReceivedItem->received_quantity = $modelReceivedItem->getReceived();
                                                    $modelReceivedItem->ordered_quantity = $modelReceivedItem->getOrdQty();
                                                    $modelReceivedItem->remaining_quantity = $modelReceivedItem->getRemQty();
                                                    $modelsStockReceipt->save();
                                    }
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


        $max = FinancialYear::find()
                ->where(['id' => FinancialYear::find()->max('id')])
                ->one();

        $modelsStockReceipt->financial_year = $max->id;
        $modelsStockReceipt->stock_receipt_updated_on = date('Y-m-d H:m:s');
        $modelsStockReceipt->stock_receipt_update_ops = "ADD";
        $modelsStockReceipt->stock_receipt_updated_by = Yii::$app->user->identity->username;



        foreach ($modelsPurchaseOrderItem as $i => $modelPurchaseOrderItem){
            $modelsReceivedItem[$i] = new ReceivedItem();
            $modelsReceivedItem[$i]->item_id = $modelPurchaseOrderItem->item_id;

            $item_name = Item::FindOne(['id' => $modelPurchaseOrderItem->item_id]);
            $modelsReceivedItem[$i]->display_item_name = $item_name->item_code;

            $orderUom = Uom::findOne(['id'=>$modelPurchaseOrderItem->purchase_order_item_uom]);
            $modelsReceivedItem[$i]->ordered_uom = $orderUom->uom_code;
            $modelsReceivedItem[$i]->ordered_quantity = $modelPurchaseOrderItem->purchase_order_item_qty;

            $uom = $this->uomListDef($item_name->id);
            $modelsReceivedItem[$i]-> def_item_uom = $uom->id;
            $modelsReceivedItem[$i]->display_def_uom = $uom->uom_code;


            $uom = $this->uomListAlt($item_name->id);
            if($uom != null){
            $modelsReceivedItem[$i]-> alt_item_uom = $uom->id;
            $modelsReceivedItem[$i]->display_alt_uom = $uom->uom_code;
            }else{
                $modelsReceivedItem[$i]->display_alt_uom = "not available";
            }

            $modelsReceivedItem[$i]->def_item_qty = 0;

            $modelsStockReceipt->k = $i+1;

            //varaible used in calculation during accounting
            $costOfEachItem[$i] = $modelPurchaseOrderItem->purchase_order_item_rate;
        }



        if ($modelsStockReceipt->load(Yii::$app->request->post())) {
                $modelsReceivedItem = Model::createMultiple(ReceivedItem::classname());
                Model::loadMultiple($modelsReceivedItem, Yii::$app->request->post());

                 // validate all models
                $valid = $modelsStockReceipt->validate();
                $valid = Model::validateMultiple($modelsReceivedItem) && $valid;



                if ($valid) {
                    $transaction = \Yii::$app->db->beginTransaction();
                    try {
                        if($modelsStockReceipt->stock_receipt_no == null){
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

                        if ($flag = ($modelsStockReceipt->save(false))) {
                            //assigning the stock receipt number automatiacally

                            foreach ($modelsReceivedItem as $i => $modelReceivedItem) {
                                $modelReceivedItem->stock_receipt_id = $modelsStockReceipt->id;

                                $modelReceivedItem->changeCostPrice($modelsStockReceipt->purchase_order_id,$modelReceivedItem->item_id,$modelReceivedItem->def_item_qty,$modelReceivedItem->def_item_uom);

                               // $reportDef = $modelsStock->getStockitem($modelReceivedItem->item_id,$modelReceivedItem->warehouse_id,$modelReceivedItem->def_item_uom,$modelReceivedItem->def_item_qty);
//------------------------------------------Stock item update ---------------------------------------
$modelStockItem = new Stock();

        $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->count();
        $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->all();//finding the warehouse

        if($stockWarehouseCount > 0){
            foreach($stockWarehouse as $stockwarehouse){
    ///////finding item in the respective warehouse with same uom
                if($stockwarehouse->item_id == $modelReceivedItem->item_id && $stockwarehouse->uom_id == $modelReceivedItem->def_item_uom){
                    $stockwarehouse->quantity = $stockwarehouse->quantity + $modelReceivedItem->def_item_qty;
                    $itemNotFound = 0;
                    if(($flag = $stockwarehouse->save(false))){

                        break;//if found and can save then break
                    }else{
                        break;//if found and cannot save
                    }

                }else{
                    $itemNotFound = 1;//if item is not found in the warehouse
                }
            }
            if($itemNotFound == 1){//insert the item as IT is not present
                $modelStockItem->warehouse_id = $modelReceivedItem->warehouse_id;
                $modelStockItem->item_id = $modelReceivedItem->item_id;
                $modelStockItem->uom_id = $modelReceivedItem->def_item_uom;
                $modelStockItem->quantity = $modelReceivedItem->def_item_qty;
                if(!($flag = $modelStockItem->save(false))){
                         $transaction->rollBack();//undue everything
                         break;
                    }
            }
}else{//insert the item in stock if WAREHOUSE is not present
                $modelStockItem->warehouse_id = $modelReceivedItem->warehouse_id;
                $modelStockItem->item_id = $modelReceivedItem->item_id;
                $modelStockItem->uom_id = $modelReceivedItem->def_item_uom;
                $modelStockItem->quantity = $modelReceivedItem->def_item_qty;
                if(!($flag = $modelStockItem->save(false))){
                         $transaction->rollBack();
                         break;
                    }
        }
//-----------------------------------------------------------------------------------------------//

//-----------------------------stock update for alt uom-------------------------------------------
 if($modelReceivedItem->alt_item_uom != NULL && $modelReceivedItem->alt_item_qty != NULL){
                                   //$reportAlt = $modelsStock->getStockitem($modelReceivedItem->item_id,$modelReceivedItem->warehouse_id,$modelReceivedItem->alt_item_uom,$modelReceivedItem->alt_item_qty);

                $modelStockItem = new Stock();

        $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->count();
        $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->all();//finding the warehouse

        if($stockWarehouseCount > 0){
            foreach($stockWarehouse as $stockwarehouse){
    ///////finding item in the respective warehouse with same uom
                if($stockwarehouse->item_id == $modelReceivedItem->item_id && $stockwarehouse->uom_id == $modelReceivedItem->def_item_uom){
                    $stockwarehouse->quantity = $stockwarehouse->quantity + $modelReceivedItem->def_item_qty;
                    $itemNotFound = 0;
                    if($flagdef && ($flag = $stockwarehouse->save(false))){
                         break;//if found and can save then break
                    }else{
                        break;//cannot save
                    }
                }else{
                    $itemNotFound = 1;//if item is not found in the warehouse
                }
            }
            if($itemNotFound == 1){//insert the item as it is not present
                $modelStockItem->warehouse_id = $modelReceivedItem->warehouse_id;
                $modelStockItem->item_id = $modelReceivedItem->item_id;
                $modelStockItem->uom_id = $modelReceivedItem->alt_item_uom;
                $modelStockItem->quantity = $modelReceivedItem->alt_item_qty;
                if(!($flag = $modelStockItem->save(false))){
                        $transaction->rollBack();
                        break;
                    }
            }

    }else{//insert the item in stock if WAREHOUSE is not present
                $modelStockItem->warehouse_id = $modelReceivedItem->warehouse_id;
                $modelStockItem->item_id = $modelReceivedItem->item_id;
                $modelStockItem->uom_id = $modelReceivedItem->alt_item_uom;
                $modelStockItem->quantity = $modelReceivedItem->alt_item_qty;
                if(!($flag = $modelStockItem->save(false))){
                         $transaction->rollBack();
                         break;
                    }
        }
}
//-------------------------------------------------------------------------------
                                if($flag){
                                if (! ($flag = $modelReceivedItem->save(false))) {
                                    $transaction->rollBack();
                                    break;
                                }
                            }

                                // varaible used during the accounting
                                $amount = $amount + ($costOfEachItem[$i] * $modelReceivedItem->def_item_qty);
                            }
                          }
                        if ($flag) {
                            //accounting part
                            $name =  "Journal";
                                        $entryType = Entrytypes::findOne(['label' => $name]);
                                        $credit = "STCKRCV";
                                        $creditLedger = Ledgers::FindOne(['code' => $credit]);
                                        $yo = "STORE";
                                        $debitLedger = Ledgers::FindOne(['code' => $yo]);

                            $report = $modelsEntries->getCreateEntries($entryType->id,$amount,$modelsStockReceipt->stock_receipt_remarks,$modelPurchaseOrder->purchase_order_no,$creditLedger->id,$debitLedger->id);
                                //
                            if($report == "true"){
                            $modelPurchaseOrder->save();
                            $transaction->commit();
                             return $this->redirect(['view', 'id' => $modelsStockReceipt->id]);
                         }
                        }
                        } catch (Exception $e) {
                           $transaction->rollBack();
                    }
                }else {
                return $this->render('create',[
                'modelsStockReceipt' => $modelsStockReceipt,
                'modelPurchaseOrder' => $modelPurchaseOrder,
                'modelsPurchaseOrderItem' => $modelsPurchaseOrderItem,
                'modelsReceivedItem' =>   $modelsReceivedItem,
            ]);
                  }

            }else {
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

       //accounting part assingnig all variable
        $amount = 0.0;
        $modelsEntries = new Entries();

        $modelPurchaseOrder = $this->findModelPurchase($modelsStockReceipt->purchase_order_id);
        $modelsPurchaseOrderItem  = $modelPurchaseOrder->purchaseOrderItems;
        foreach ($modelsPurchaseOrderItem as $i => $modelPurchaseOrderItem){
                     $costOfEachItem[$i] = $modelPurchaseOrderItem->purchase_order_item_rate;
        }
        $name =  "Journal";
        $entryType = Entrytypes::findOne(['label' => $name]);
        $credit = "STORE";
        $creditLedger = Ledgers::FindOne(['code' => $credit]);
        $yo = "STCKRCV";
        $debitLedger = Ledgers::FindOne(['code' => $yo]);
        //end of accounting variable

        foreach ($modelsReceivedItem as $i => $modelReceivedItem) {
         // varaible used during the accounting
         $amount = $amount + ($costOfEachItem[$i] * $modelReceivedItem->def_item_qty);
        //
        $report = $modelsStock->getCancel($modelReceivedItem->item_id,$modelReceivedItem->warehouse_id,$modelReceivedItem->def_item_uom,$modelReceivedItem->def_item_qty);
        if($modelReceivedItem->alt_item_uom != NULL && $modelReceivedItem->alt_item_qty != NULL){
                                   $reportAlt = $modelsStock->getCancel($modelReceivedItem->item_id,$modelReceivedItem->warehouse_id,$modelReceivedItem->alt_item_uom,$modelReceivedItem->alt_item_qty);
                                }else{
                                    $reportAlt ="yes";
                                }
        }
        //calling acounting function

        $remark = "Cancelation of order";
        $reportAcc =  $modelsEntries->getCreateEntries($entryType->id,$amount,$remark,$modelPurchaseOrder->purchase_order_no,$creditLedger->id,$debitLedger->id);
        //cancellation

        if($reportAcc == "true" && $report == "yes" && $reportAlt == "yes"){
            $modelsStockReceipt->stock_receipt_status = "CAN";
            $modelsStockReceipt->save();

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

       //accounting part assingnig all variable
        $amount = 0.0;
        $modelsEntries = new Entries();


        $name =  "Journal";
        $entryType = Entrytypes::findOne(['label' => $name]);
        $credit = "STORE";
        $creditLedger = Ledgers::FindOne(['code' => $credit]);
        $yo = "CASH";
        $debitLedger = Ledgers::FindOne(['code' => $yo]);
        //end of accounting variable

        foreach ($modelsReceivedItem as $i => $modelReceivedItem) {
         //for accounting
                                 $itemCost = ItemUom::findOne(['item_id' => $modelReceivedItem->item_id]);
                                 $amount = $amount + ($itemCost->item_cost_price * $modelReceivedItem->def_item_qty );
                                //////
        $report = $modelsStock->getCancel($modelReceivedItem->item_id,$modelReceivedItem->warehouse_id,$modelReceivedItem->def_item_uom,$modelReceivedItem->def_item_qty);
        if($modelReceivedItem->alt_item_uom != NULL && $modelReceivedItem->alt_item_qty != NULL){
                                   $reportAlt = $modelsStock->getCancel($modelReceivedItem->item_id,$modelReceivedItem->warehouse_id,$modelReceivedItem->alt_item_uom,$modelReceivedItem->alt_item_qty);
                                }else{
                                    $reportAlt ="yes";
                                }
        }
        //calling acounting function
        $remark = "Cancelation of order";
        $reportAcc = $modelsEntries->getCreateEntries($entryType->id,$amount,$remark,$modelsStockReceipt->stock_receipt_no,$creditLedger->id,$debitLedger->id);
        //cancellation
        if($reportAcc == "true" && $report == "yes" && $reportAlt == "yes"){
            $modelsStockReceipt->stock_receipt_status = "CAN";
            $modelsStockReceipt->save();

            return $this->redirect('index.php?r=stock%2Fstock-receipt');
        }

    }
}
