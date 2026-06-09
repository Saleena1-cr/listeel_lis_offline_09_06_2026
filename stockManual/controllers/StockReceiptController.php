<?php

namespace app\modules\stockManual\controllers;

use Yii;
use app\modules\stockManual\models\StockReceipt;
use app\modules\stockManual\models\StockReceiptSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;


use yii\helpers\ArrayHelper;
use yii\helpers\Json;



use app\modules\stockManual\models\ReceivedItem;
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
        $searchModel = new StockReceiptSearch();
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
        $modelsEntries = new Entries();

        $max = FinancialYear::find()
                ->where(['id' => FinancialYear::find()->max('id')])
                ->one();

        $modelsStockReceipt->financial_year = $max->id;
        $modelsStockReceipt->stock_receipt_updated_on = date('Y-m-d H:m:s');
        $modelsStockReceipt->stock_receipt_update_ops = "ADD";
        $modelsStockReceipt->stock_receipt_updated_by =Yii::$app->user->identity->username;
        $modelsStockReceipt->stock_receipt_status = "MAN";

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
                        $modelsStockReceipt->stock_receipt_no="MAN".date('dmy').$counter_order_no->value;
                        $counter_order_no->save(false);
                    }
                  //

	               if ($flag = ($modelsStockReceipt->save(false)))
                   {
                        foreach ($modelsReceivedItem as $modelReceivedItem)
                        {
						    //for accounting
							$itemCost = ItemUom::findOne(['item_id' => $modelReceivedItem->item_id, 'uom_id' => $modelReceivedItem->def_item_uom]);

                            $modelReceivedItem->def_item_price = $itemCost->item_cost_price;//storing item cost price at this stage so that it can be use in cancelling.
                            
							$amount = $amount + ($itemCost->item_cost_price * $modelReceivedItem->def_item_qty );
	                        $modelReceivedItem->stock_receipt_id = $modelsStockReceipt->id;
                            //////
                            //-------------------------------------updating def stock item------------------------------
                                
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
                                            $stockwarehouse->last_transaction_type = 'REC';
                                            $stockwarehouse->last_transaction_id = $modelsStockReceipt->id;
                                            $stockwarehouse->last_transaction_item_id = $modelReceivedItem->id;
                                            $stockwarehouse->last_transaction_status = 'ACT';
                                            $itemNotFound = 0;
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
                        $name =  "Payment";
                        $entryType = Entrytypes::findOne(['label' => $name]);
                        $credit = "CASH";
                        $creditLedger = Ledgers::FindOne(['code' => $credit]);
                        $yo = "STORE";
                        $debitLedger = Ledgers::FindOne(['code' => $yo]);
                        //************************************accounting start here------------------------------
                            //$report = $modelsEntries->getCreateEntries($entryType->id,$amount,$modelsStockReceipt->stock_receipt_remarks,$modelsStockReceipt->stock_receipt_no,$creditLedger->id,$debitLedger->id);

                            //----------entries creation---------------------------------------------------------------

                            $modelsEntries->entrytype_id     = $entryType->id;
                            $modelsEntries->date             = date('Y-m-d');
                            $modelsEntries->dr_total         = $modelsEntries->cr_total = $amount;
                            $modelsEntries->narration        = $modelsStockReceipt->stock_receipt_remarks;
                            $modelsEntries->reference        = $modelsStockReceipt->stock_receipt_no;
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
                                        return $this->render('create', [
                                        'modelsStockReceipt' => $modelsStockReceipt,
                                        'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
                                         ]);
                                    }
                                }else
                                {
                                    Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
                                    $transaction->rollBack();
                                    return $this->render('create', [
                                        'modelsStockReceipt' => $modelsStockReceipt,
                                        'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
                                         ]);
                                }
                            }
                            else
                            {
                                Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
                                $transaction->rollBack();
                                Yii::$app->getSession()->setFlash('error', 'Sorry, faild in creation of stock.');
                                return $this->render('create', [
                                        'modelsStockReceipt' => $modelsStockReceipt,
                                        'modelsReceivedItem' => (empty($modelsReceivedItem)) ? [new ReceivedItem] : $modelsReceivedItem
                                         ]);
                            }
                        //-----------------------end of entries item----------------------------------------------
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

	public function actionBack()
    {

		 return $this->redirect('index.php?r=stock%2Fstock-receipt');
	}

	 
}
