<?php

namespace app\modules\openingStock\controllers;

use Yii;
use app\modules\openingStock\models\StockReceipt;
use app\modules\openingStock\models\StockReceiptSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

use yii\filters\AccessControl;


use yii\helpers\ArrayHelper;
use yii\helpers\Json;
use yii\data\ActiveDataProvider;


use app\modules\openingStock\models\Openingreport;
use app\modules\openingStock\models\OpeningreportSearch;
use app\modules\openingStock\models\ReceivedItem;
use app\modules\stockManual\models\Model;
use app\modules\stockManual\models\Stock;
use app\modules\setup\models\Item;
use app\modules\setup\models\Itemuom;
use app\modules\setup\models\Uom;
use app\modules\setup\models\ItemType;
use app\modules\distribution\models\Warehouse;
use app\modules\sales\models\Counterdailly;
use app\modules\stock\models\FinancialYear;
use app\modules\setup\models\Status;
use app\modules\setup\models\Ledgers;

use app\modules\purchase\models\Entries;
use app\modules\purchase\models\Entryitems;
use app\modules\purchase\models\Entrytypes;
/**
 * StockReceiptController implements the CRUD actions for StockReceipt model.
 */
class StockReceiptController extends Controller
{
   /* public function behaviors()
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
     * Lists all StockReceipt models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new StockReceiptSearch(['stock_receipt_status'=> "OPN"]);
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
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
        return $this->render('view', [
            'modelsStockReceipt' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new StockReceipt model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
      public function actionCreate()
    {
        $modelsStockReceipt = new StockReceipt();
        $modelsReceivedItem = [new ReceivedItem];
        $modelsStock = new Stock();
        $amount = 0.0;

        $max = FinancialYear::find()
                ->where(['id' => FinancialYear::find()->max('id')])
                ->one();

        $modelsStockReceipt->financial_year = $max->id;
        $modelsStockReceipt->stock_receipt_updated_on = date('Y-m-d H:m:s');
        $modelsStockReceipt->stock_receipt_update_ops = "ADD";
        $modelsStockReceipt->stock_receipt_updated_by =Yii::$app->user->identity->username;
        $modelsStockReceipt->stock_receipt_status = "OPN";

        if ($modelsStockReceipt->load(Yii::$app->request->post()))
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
                   //assigning the stock receipt number automatiacally
                    if($modelsStockReceipt->stock_receipt_no == NULL)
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
                        $modelsStockReceipt->stock_receipt_no="OPN".date('dmy').$counter_order_no->value;
                        $counter_order_no->save(false);
                    }
                  //

                   if ($flag = ($modelsStockReceipt->save(false)))
                   {
                        foreach ($modelsReceivedItem as $modelReceivedItem)
                        {
                            //for accounting
                            $itemCost = ItemUom::findOne(['item_id' => $modelReceivedItem->item_id , 'uom_id' => $modelReceivedItem->def_item_uom]);
                            $amount = $amount + ($itemCost->item_cost_price * $modelReceivedItem->def_item_qty );
                            $modelReceivedItem->stock_receipt_id = $modelsStockReceipt->id;
                            //////
                            //-------------------------------------updating def stock item------------------------------
                                //$report = $modelsStock->getStockitem($modelReceivedItem->item_id,$modelReceivedItem->warehouse_id,$modelReceivedItem->def_item_uom,$modelReceivedItem->def_item_qty);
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
                                                return $this->render('create', [
                                                'modelsStockReceipt' => $modelsStockReceipt,
                                                'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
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
                                            return $this->render('create', [
                                            'modelsStockReceipt' => $modelsStockReceipt,
                                            'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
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
                                        return $this->render('create', [
                                        'modelsStockReceipt' => $modelsStockReceipt,
                                        'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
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
                                                    return $this->render('create', [
                                                    'modelsStockReceipt' => $modelsStockReceipt,
                                                    'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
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
                                                        return $this->render('create', [
                                                        'modelsStockReceipt' => $modelsStockReceipt,
                                                        'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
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
                                                        return $this->render('create', [
                                                        'modelsStockReceipt' => $modelsStockReceipt,
                                                        'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
                                                         ]);
                                                }
                                    }
                                }
                            //---------------------end of updating alt stock item------------------------------


                            if (! ($flag = $modelReceivedItem->save(false)))
                            {
                                    $transaction->rollBack();
                                    break;
                            }
                        }
                    }
                    if ($flag)
                    {
                        //accounting part
                        $yo = "STORE";
                        $ledger = Ledgers::FindOne(['code' => $yo]);
                        $ledger->op_balance = $ledger->op_balance + $amount;
                        if(!($flag = ($ledger->save(false)))){
                            Yii::$app->getSession()->setFlash('error', 'Sorry, failed in ledger entry.');
                                return $this->render('create', [
                                        'modelsStockReceipt' => $modelsStockReceipt,
                                        'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
                                         ]);
                        }
                        
                        //*********************************end of accounting-------------------------------------
                        //
                        if($flag)
                        {
                            $transaction->commit();
                            return $this->redirect(['view', 'id' => $modelsStockReceipt->id]);
                        }
                    }
                }catch (Exception $e)
                {
                    $transaction->rollBack();
                    Yii::$app->getSession()->setFlash('error', 'Error Error Error.');
                    return $this->render('create', [
                        'modelsStockReceipt' => $modelsStockReceipt,
                        'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
                         ]);
                }
            }else
            {
                Yii::$app->getSession()->setFlash('error', 'Sorry, faild in creation of stock.');
                return $this->render('create', [
                        'modelsStockReceipt' => $modelsStockReceipt,
                        'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
                         ]);
            }

        }else
        {
            return $this->render('create', [
            'modelsStockReceipt' => $modelsStockReceipt,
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

        foreach ($modelsReceivedItem as $modelReceivedItem){
            $item = Item::findOne(['id'=>$modelReceivedItem->item_id]);
            $modelReceivedItem->itemtype = $item->item_type_id;
        }

        if ($modelsStockReceipt->load(Yii::$app->request->post())) {
            $oldIDs = ArrayHelper::map($modelsReceivedItem , 'id', 'id');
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
                                        'modelsReceivedItem' =>  $modelsReceivedItem  ]);
                }

        } else {
            return $this->render('update', [
                'modelsStockReceipt' => $modelsStockReceipt,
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
        if (($model = StockReceipt::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

//--------------------------------------------------------------------------------------------

     public function actionItemselect($id)
        {

            $items = new Item;   // varaible of item
            $countItem = new Item;
            $countItem = Item::find()->where(['item_type_id' => $id])->count();
            $items = Item::find()->where(['item_type_id' => $id])->all();
            if($countItem > 0)
                {
                   // echo '<option>select item</option>';
                    foreach($items as $item )
                            {

                                echo '<option value="'.$item->id.'">'.$item->item_code.'</option>';
                            }
                }


        }

    public function actionUomdef($id)
        {


                             $ITEM = new Item; // varaible of item
                             $ITEM = Item::findOne($id);
                             $d_uom = Uom::findOne($ITEM->item_def_uom);
                              echo '<option value="'.$d_uom->id.'">'.$d_uom->uom_code.'</option>';


        }

   public function actionUomalt($id)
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
                            echo '<option value="'.$d_uom->id.'">'.$d_uom->uom_code.'</option>';

                        }
            }
        /*else{
            echo "<option> - </option>";

        }*/
    }

    public function actionSelectbranch($id)
        {

                             $_SESSION['k']= $id;

        }


    public function actionGetitemdetail($item_id)
    {
        $item = Item::findOne(['id'=>$item_id]);
        $uom_id=$item->item_def_uom;
        
        if($itemuom = Itemuom::findOne(['item_id'=>$item_id,'uom_id'=>$uom_id]))
            {
            $cost_price=$itemuom->item_cost_price;
            }
        else
            {
            $cost_price=0;
            }
        $temp=array($cost_price);
        echo Json::encode($temp);
    }


    //cancelation for manula receivedItems
     public function actionCancelationmanual($id)
    {
        $modelsStockReceipt = $this->findModel($id);
        /*if($modelsStockReceipt = $this->findModel($id))
                                    {
                                        Yii::$app->getSession()->setFlash('error', "Sorry, faild in updating the def stock ".$modelsStockReceipt->stock_receipt_no);
                                        
                                        return $this->redirect(['index']);
                                    }*/
        $modelsReceivedItem  = $modelsStockReceipt->receivedItems;
        $modelsStock = new Stock();

        $modelsStockReceipt->stock_receipt_updated_on = date('Y-m-d H:m:s');
        $modelsStockReceipt->stock_receipt_update_ops = "CAN";
        $modelsStockReceipt->stock_receipt_updated_by = Yii::$app->user->identity->username;

        $modelsStockReceipt->stock_receipt_status = "CAN";
        $transaction = \Yii::$app->db->beginTransaction();
        try
        {
            if($flag = $modelsStockReceipt->save(false))
            {

                //accounting part assingnig all variable
                $amount = 0.0;
                $credit = "STORE";
                $creditLedger = Ledgers::FindOne(['code' => $credit]);
                
                //end of accounting variable
                foreach ($modelsReceivedItem as $i => $modelReceivedItem)
                {
                    //for accounting
                    $itemCost =  $modelReceivedItem->def_item_price;
                    $amount = $amount + ($itemCost * $modelReceivedItem->def_item_qty );
                    //////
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
                                        return $this->redirect(['index']);
                                    }
                                    else
                                    {
                                        break;
                                    }
                                }
                            }
                        }else{
                                 Yii::$app->getSession()->setFlash('error', 'no such item stock .');
                                        $transaction->rollBack();
                                        return $this->redirect(['index']);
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
                                            return $this->redirect(['index']);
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

                $creditLedger->op_balance = $creditLedger->op_balance - $amount;
                if(!($flag = $creditLedger->save(false)))
                    {
                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in cancelling account entry .');
                        $transaction->rollBack();
                        return $this->redirect(['index']);
                    }
                    //-----------------------end of entries item----------------------------------------------
                //*****************************cancellation done------------------------------------------
                if($flag)
                    {
                        $transaction->commit();
                        return $this->redirect(['index']);
                    }
            }
            else
            {
                Yii::$app->getSession()->setFlash('error', 'error in changing the status.');
                $transaction->rollBack();
                return $this->redirect(['index']);
            }
        }catch (Exception $e)
        {
            Yii::$app->getSession()->setFlash('error', 'error error error .');
            $transaction->rollBack();
            return $this->redirect(['index']);
        }

    }

	public function actionOpeningreport(){
		$searchModel = new OpeningreportSearch();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
		
		return $this->render('report', [
					'searchModel' => $searchModel,
					'dataProvider' => $dataProvider,
				]);
	}
}
