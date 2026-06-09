<?php

namespace app\modules\stockadjust\controllers;

use Yii;
use yii\helpers\Json;
use app\modules\stockadjust\models\StockReceipt;
use app\modules\stockadjust\models\ReceivedItem;
use app\modules\stockadjust\models\StockReceiptSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;



use app\modules\stockadjust\models\StockDelivery;
use app\modules\stockadjust\models\DeliveredItem;
use app\modules\sales\models\Counterdailly;
use app\modules\distribution\models\Warehouse;
use app\modules\stock\models\Stock;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;
use app\modules\setup\models\Itemuom;
use app\modules\setup\models\FinancialYear;
use app\modules\sales\models\Entries;
use app\modules\sales\models\Entryitems;
use app\modules\sales\models\Entrytypes;
use app\modules\setup\models\Ledgers;
use app\modules\setup\models\Branch;
use app\modules\stockadjust\models\StockDeliverySearch;


/**
 * StockReceiptController implements the CRUD actions for StockReceipt model.
 */
class StockReceiptController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all StockReceipt models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModelDel = new StockDeliverySearch(['stock_delivery_status' => "ADJ"]);
        $dataProviderDel = $searchModelDel->search(Yii::$app->request->queryParams);
		
		$searchModel = new StockReceiptSearch(['stock_receipt_status'=> "ADJ"]);
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'searchModelDel' => $searchModelDel,
            'dataProviderDel' => $dataProviderDel,
        ]);
    }

    public function actionDecreased_index()
    {
        $searchModel = new StockDeliverySearch(['stock_delivery_status'=> "ADJ"]);
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('decreased_index', [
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
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new StockReceipt model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new StockReceipt();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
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
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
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

    public function actionIncreased()
    {
        $modelIncreased = new StockReceipt();
        $modelIncreasedItem = new ReceivedItem();

        if ($modelIncreased->load(Yii::$app->request->post())  && $modelIncreasedItem->load(Yii::$app->request->post()) ) {
            $transaction = Yii::$app->db->beginTransaction();
            try
            {
                $max = FinancialYear::find()->where(['id' => FinancialYear::find()->max('id')])->one();
                $modelIncreased->financial_year = $max->id; 
                $modelIncreased->stock_receipt_status = "ADJ";
                    
                    $today=date('Y-m-d');
                    $counter_order_no=Counterdailly::findOne("stock_receipt_no_adj");
                    if($counter_order_no->day==$today)
                    {
                    $counter_order_no->value = $counter_order_no->value+1;
                    }
                    else
                    {
                        $counter_order_no->value = 1;
                        $counter_order_no->day = $today;
                    }
                    $modelIncreased->stock_receipt_no="ADJad".date('dmy').$counter_order_no->value;
                    $counter_order_no->save(false);
                
                $modelIncreased->stock_receipt_updated_by = Yii::$app->user->identity->username;
                $modelIncreased->stock_receipt_updated_on = date('Y-m-d H:m:s');
                $modelIncreased->stock_receipt_update_ops = "ADJ";
                
                if($flag = $modelIncreased->save(false)){
                    $modelIncreasedItem->stock_receipt_id = $modelIncreased->id;
                    if(($flag = $modelIncreasedItem->save(false))){
                        
                        //--accounting part
                            $name =  "Journal";
                            $entryType = Entrytypes::findOne(['label' => $name]);
                            $credit = "STCKADJ";
                            $creditLedger = Ledgers::FindOne(['code' => $credit]);
                            $yo = "STORE";
                            $debitLedger = Ledgers::FindOne(['code' => $yo]);

                            $modelsEntries = new Entries();
                            //----------entries creation---------------------------------------------------------------

                                $amount = $modelIncreasedItem->def_item_price * $modelIncreasedItem->def_item_qty;

                                $modelsEntries->entrytype_id     = $entryType->id;
                                $modelsEntries->date             = date('Y-m-d');
                                $modelsEntries->dr_total         = $modelsEntries->cr_total = $amount;
                                $modelsEntries->narration        = $modelIncreased->stock_receipt_remarks;
                                $modelsEntries->reference        = $modelIncreased->stock_receipt_no;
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
                                    if(($flag = $modelsEntryitemsDebit->save(false)))
                                    {
                                        //updating stock
                                            $modelStockItem = new Stock();
                                            $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelIncreasedItem->warehouse_id])->count();
                                            $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelIncreasedItem->warehouse_id])->all();

                                            if($stockWarehouseCount > 0)
                                            {
                                                foreach($stockWarehouse as $stockwarehouse)
                                                {
                                                    if($stockwarehouse->item_id == $modelIncreasedItem->item_id && $stockwarehouse->uom_id == $modelIncreasedItem->def_item_uom)
                                                    {
                                                        $stockwarehouse->quantity = $stockwarehouse->quantity + $modelIncreasedItem->def_item_qty;
                                                        $stockwarehouse->last_transaction_type = 'REC';
                                                        $stockwarehouse->last_transaction_id = $modelIncreased->id;
                                                        $stockwarehouse->last_transaction_item_id = $modelIncreasedItem->id;
                                                        $stockwarehouse->last_transaction_status = 'ACT';
                                                        if(!($flag = $stockwarehouse->save(false)))
                                                        {
                                                            $transaction->rollBack();
                                                            Yii::$app->getSession()->setFlash('error',"sorry!failed to update the def stock item");
                                                            return $this->render('increased_form', [
                                                                'modelIncreased' => $modelIncreased,
                                                                'modelIncreasedItem' => $modelIncreasedItem,
                                                            ]);
                                                        }else{
                                                                break;
                                                            }
                                                    }
                                                    
                                                }
                                            }else
                                            {
                                                $transaction->rollBack();
                                                    Yii::$app->getSession()->setFlash('error',"sorry! No such item");
                                                    return $this->render('increased_form', [
                                                        'modelIncreased' => $modelIncreased,
                                                        'modelIncreasedItem' => $modelIncreasedItem,
                                                    ]);
                                            }
                                        //----------end of updating stock-------------
                                    }else{
                                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
                                        $transaction->rollBack();
                                        return $this->render('increased_form', [
                                            'modelIncreased' => $modelIncreased,
                                            'modelIncreasedItem' => $modelIncreasedItem,
                                        ]);
                                    }
                                }else
                                {
                                    Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
                                    $transaction->rollBack();
                                     return $this->render('increased_form', [
                                        'modelIncreased' => $modelIncreased,
                                        'modelIncreasedItem' => $modelIncreasedItem,
                                    ]);
                                }
                            }
                            else
                            {
                                Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
                                $transaction->rollBack();
                                return $this->render('increased_form', [
                                            'modelIncreased' => $modelIncreased,
                                            'modelIncreasedItem' => $modelIncreasedItem,
                                        ]);
                            }

                        //--------------------------------------------------
                    }else{
                        $transaction->rollBack();
                        return $this->render('increased_form', [
                                    'modelIncreased' => $modelIncreased,
                                    'modelIncreasedItem' => $modelIncreasedItem,
                                ]);
                    }
                }
                

                if($flag){
                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $modelIncreased->id]);
                }
            } catch (Exception $e) {
                           $transaction->rollBack();
                           return $this->render('increased_form', [
                                'modelIncreased' => $modelIncreased,
                                'modelIncreasedItem' => $modelIncreasedItem,
                            ]);
                    }
        } else {
            return $this->render('increased_form', [
                'modelIncreased' => $modelIncreased,
                'modelIncreasedItem' => $modelIncreasedItem,
            ]);
        }
    }

    public function actionDecreased()
    {
        $modelDecreased = new StockDelivery();
        $modelDecreasedItem = new DeliveredItem();

        if ($modelDecreased->load(Yii::$app->request->post()) && $modelDecreasedItem->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            try
            {
                $max = FinancialYear::find()->where(['id' => FinancialYear::find()->max('id')])->one();
                $modelDecreased->financial_year_id = $max->id; 
                $modelDecreased->stock_delivery_status = "ADJ";
                    
                    $today=date('Y-m-d');
                    $counter_order_no=Counterdailly::findOne("stock_receipt_no_adj");
                    if($counter_order_no->day==$today)
                    {
                    $counter_order_no->value = $counter_order_no->value+1;
                    }
                    else
                    {
                        $counter_order_no->value = 1;
                        $counter_order_no->day = $today;
                    }
                    $modelDecreased->adjust_no="ADJre".date('dmy').$counter_order_no->value;
                    $counter_order_no->save(false);
                
                $modelDecreased->stock_delivery_updated_by = Yii::$app->user->identity->username;
                $modelDecreased->stock_delivery_updated_on = date('Y-m-d H:m:s');
                $modelDecreased->stock_delivery_update_ops = "ADJ";
                
                if($flag = $modelDecreased->save(false)){
                    $modelDecreasedItem->stock_delivery_id = $modelDecreased->id;
                    if(($flag = $modelDecreasedItem->save(false)))
                    {
                            //--accounting part
                            $name =  "Journal";
                            $entryType = Entrytypes::findOne(['label' => $name]);
                            $credit = "STORE";
                            $creditLedger = Ledgers::FindOne(['code' => $credit]);
                            $yo = "STCKADJ";
                            $debitLedger = Ledgers::FindOne(['code' => $yo]);

                            $modelsEntries = new Entries();
                            //----------entries creation---------------------------------------------------------------

                                $amount = $modelDecreasedItem->item_price * $modelDecreasedItem->item_qty;

                                $modelsEntries->entrytype_id     = $entryType->id;
                                $modelsEntries->date             = date('Y-m-d');
                                $modelsEntries->dr_total         = $modelsEntries->cr_total = $amount;
                                $modelsEntries->narration        = $modelDecreased->stock_delivery_remarks;
                                $modelsEntries->reference        = $modelDecreased->adjust_no;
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
                                    if(($flag = $modelsEntryitemsDebit->save(false)))
                                    {
                                        //updating stock
                                            $modelStockItem = new Stock();
                                            $stockWarehouseCount = Stock::find()->where(['warehouse_id' =>  $modelDecreasedItem->warehouse_id])->count();
                                            $stockWarehouse = Stock::find()->where(['warehouse_id' =>  $modelDecreasedItem->warehouse_id])->all();

                                            if($stockWarehouseCount > 0)
                                            {
                                                foreach($stockWarehouse as $stockwarehouse)
                                                {
                                                    if($stockwarehouse->item_id ==  $modelDecreasedItem->item_id && $stockwarehouse->uom_id ==  $modelDecreasedItem->item_uom)
                                                    {
                                                        $stockwarehouse->quantity = ($stockwarehouse->quantity -  $modelDecreasedItem->item_qty);
                                                        $stockwarehouse->last_transaction_type = 'DEL';
                                                        $stockwarehouse->last_transaction_id = $modelDecreased->id;
                                                        $stockwarehouse->last_transaction_item_id = $modelDecreasedItem->id;
                                                        $stockwarehouse->last_transaction_status = 'ACT';
                                                        
                                                        if(!($flag = $stockwarehouse->save(false)))
                                                        {
                                                            $transaction->rollBack();
                                                            Yii::$app->getSession()->setFlash('error',"sorry!failed to update the def stock item");
                                                            return $this->render('decreased_form', [
                                                                'modelDecreased' => $modelDecreased,
                                                                'modelDecreasedItem' => $modelDecreasedItem,
                                                            ]);
                                                        }else{
                                                                break;
                                                            }
                                                    }
                                                    
                                                }
                                            }else
                                            {
                                                $transaction->rollBack();
                                                    Yii::$app->getSession()->setFlash('error',"sorry! No such Item");
                                                        return $this->render('decreased_form', [
                                                            'modelDecreased' => $modelDecreased,
                                                            'modelDecreasedItem' => $modelDecreasedItem,
                                                        ]);
                                            }
                                        //----------end of updating stock-------------
                                    }else{
                                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
                                        $transaction->rollBack();
                                        return $this->render('decreased_form', [
                                            'modelDecreased' => $modelDecreased,
                                            'modelDecreasedItem' => $modelDecreasedItem,
                                        ]);
                                    }
                                }else
                                {
                                    Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
                                    $transaction->rollBack();
                                     return $this->render('decreased_form', [
                                        'modelDecreased' => $modelDecreased,
                                        'modelDecreasedItem' => $modelDecreasedItem,
                                    ]);
                                }
                            }
                            else
                            {
                                Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
                                $transaction->rollBack();
                                return $this->render('decreased_form', [
                                    'modelDecreased' => $modelDecreased,
                                    'modelDecreasedItem' => $modelDecreasedItem,
                                ]);
                            }

                        //--------------------------------------------------
                    }else{
                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in item .');
                        $transaction->rollBack();
                        return $this->render('decreased_form', [
                                'modelDecreased' => $modelDecreased,
                                'modelDecreasedItem' => $modelDecreasedItem,
                            ]);
                    }
                }
                
                if($flag){
                    Yii::$app->getSession()->setFlash('success', 'its done');
                    $transaction->commit();
                    return $this->redirect(['decreased_view', 'id' => $modelDecreased->id]);
                }
            } catch (Exception $e) {
                            Yii::$app->getSession()->setFlash('error', 'Sorry, Exception .');
                           $transaction->rollBack();
                           return $this->render('decreased_form', [
                                'modelDecreased' => $modelDecreased,
                                'modelDecreasedItem' => $modelDecreasedItem,
                            ]);
                    }
        } else {
            return $this->render('decreased_form', [
                'modelDecreased' => $modelDecreased,
                'modelDecreasedItem' => $modelDecreasedItem,
            ]);
        }
    }

    public function actionWarehouseselect($id)
    {
        $countItem = Warehouse::find()->where(['branch_id' => $id])->count();
        $warehouses = Warehouse::find()->where(['branch_id' => $id])->all();
        if($countItem > 0)
            {
                echo '<option>Select Warehouse</option>';
                foreach($warehouses as $warehouse )
                        {
                            echo '<option value="'.$warehouse->id.'">'.$warehouse->warehouse_name.'</option>';
                        }
            }

    }

    public function actionItemlist($id)
    {
        $countItem = Stock::find()->where(['warehouse_id' => $id])->count();
        $items = Stock::find()->where(['warehouse_id' => $id])->all();
        if($countItem > 0)
            {
                echo '<option>Select item</option>';
                foreach($items as $item )
                        {
                            echo '<option value="'.$item->item_id.'">'.$item->item->item_desc.'</option>';
                        }
            }

    }

    public function actionItemcost($id)
    {
        $item = Item::findOne(['id'=>$id]);
        $uom_id=$item->item_def_uom;
        $itemuom = Itemuom::findOne(['item_id'=>$item->id,'uom_id'=>$uom_id]);
        echo Json::encode($itemuom);
    }

    public function actionItemuom($id)
    {
        $item = Item::findOne(['id'=>$id]);
        $uom_id=$item->item_def_uom;
        $itemuom = Itemuom::findOne(['item_id'=>$item->id,'uom_id'=>$uom_id]);
         echo '<option value="'.$item->item_def_uom.'">'.$item->itemDefUom->uom_code.'</option>';;
    }


    public function actionDecreased_view($id)
    {
        $modelD = StockDelivery::findOne(['id' => $id]);
        $modelDitem = $modelD->deliveredItems;
        return $this->render('decreased_view', [
            'modelD' => $modelD,
            'modelDitem' => $modelDitem,
        ]);
    }

    public function actionIncreased_view($id)
    {
        $modelD = $this->findModel($id);
        $modelDitem = $modelD->receivedItems;
        return $this->render('increased_view', [
            'modelD' => $modelD,
            'modelDitem' => $modelDitem,
        ]);
    }
}
