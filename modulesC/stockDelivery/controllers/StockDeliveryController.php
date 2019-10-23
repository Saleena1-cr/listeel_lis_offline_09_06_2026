<?php

namespace app\modules\stockDelivery\controllers;

use Yii;
use app\modules\stockDelivery\models\StockDelivery;
use app\modules\stockDelivery\models\StockDeliverySearch;
use app\modules\stockDelivery\models\StockDeliveryViewSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\Json;

use app\modules\sales\models\SalesOrderOnline;
use app\modules\sales\models\OnlineSalesComplete;
use app\modules\sales\models\Customer;
use app\modules\stockDelivery\models\Model;
use app\modules\stockDelivery\models\SalesOrder;
use app\modules\stockDelivery\models\SalesItem;
use app\modules\stockDelivery\models\DeliveredItem;
use app\modules\stockDelivery\models\SalesOrderSearch;
use app\modules\stockDelivery\models\Stock;
use app\modules\setup\models\Status;
use app\modules\setup\models\FinancialYear;
use app\modules\setup\models\Item;
use app\modules\setup\models\Truck;
use app\modules\setup\models\Uom;
use app\modules\setup\models\ItemUom;
use app\modules\distribution\models\Warehouse;
use app\modules\purchase\models\Entries;
use app\modules\purchase\models\Entryitems;
use app\modules\purchase\models\Entrytypes;
use app\modules\Distribution\models\Branch;

use app\modules\setup\models\Ledgers;
//use app\modules\sales\models\SalesOrderOnline;

date_default_timezone_set('Asia/Kolkata');

/**
 * StockDeliveryController implements the CRUD actions for StockDelivery model.
 */
class StockDeliveryController extends Controller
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
     * Lists all StockDelivery models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new StockDeliverySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


	public function actionIndex_deliver()
    {
        	$searchModel = new SalesOrderSearch(["sales_order_status" => "SUB"]);
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index_deliver', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    /**
     * Displays a single StockDelivery model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
    	$modelsStockDelivery = $this->findModel($id);
		$modelsDeliveredItem  = $modelsStockDelivery->deliveredItems;
		$modelSalesOrder = SalesOrder::findOne(['id' => $modelsStockDelivery->sales_order_id]);

		$transaction = \Yii::$app->db->beginTransaction();
        try {
            if($modelsStockDelivery->stock_delivery_status != "CAN")
                {
					$statusOnline = ''; // for updating status to online
        			foreach ($modelsDeliveredItem as $modelDeliveredItem)
                    {
						
        				$modelDeliveredItem->received_quantity = $modelDeliveredItem->getReceived();
        				$modelDeliveredItem->ordered_quantity = $modelDeliveredItem->getOrdQty();
        				$modelDeliveredItem->remaining_quantity = $modelDeliveredItem->getRemQty();
        				if($modelDeliveredItem->remaining_quantity > 0.0)
                        {
        					$modelsStockDelivery->stock_delivery_status = "PDL";
							$statusOnline = 'PDL';
        					$flag = $modelsStockDelivery->save(false);
        					break;
        				}
                        else if($modelDeliveredItem->remaining_quantity <= 0)
                        {
        					$modelsStockDelivery->stock_delivery_status = "FDL";
        					if($modelSalesOrder->sales_order_status != "CAN")//if the sales order cancel first do not change the status
							{
								$modelSalesOrder->sales_order_status = "FDL";
								$statusOnline = 'FDL';
        					}
							if($flag = $modelsStockDelivery->save(false))
                            {
        					   $flag = $modelSalesOrder->save(false);
                            }
        				}
						
        			}
					//////////////////////////////
					/// Update the online database and insert data on online_sale_complete 
					
					
					//$statusOnline = $modelSalesOrder->sales_order_status;
					if ( $statusOnline == 'PDL' ) {
						$statusOnline = 'Loading';
					} else {
						$statusOnline = 'Loading';
					}
					
					//if ( $modelSalesOrder->online == 'Y' ) { 
						$salesComplete = new OnlineSalesComplete();
						$salesComplete->sales_order_id = $modelSalesOrder->id;
						$truckID = Truck::findOne(['registration_no' => $modelsStockDelivery->delivery_truck_no]);
						$salesComplete->truck_id = $truckID->id;
						$salesComplete->driver_id = $modelsStockDelivery->driver_id;
						$salesComplete->status = 'Y';
						$salesComplete->remark = '';
						$salesComplete->created_by = Yii::$app->user->identity->id;
						$salesComplete->created_date = date('Y-m-d H:i:s');
						$salesComplete->save(false);
					//}
					
					$salesOnline = SalesOrderOnline::find()->where(['sales_order_no' => $modelSalesOrder->sales_order_no])->one();
					if ( $salesOnline ) {
						/* $salesOnline->status = $modelSalesOrder->sales_order_status;
						$salesOnline->save(false); */
						$sales = Yii::$app->db2->createCommand('UPDATE sales_order SET status = "'. $statusOnline .'" WHERE id = "'.$salesOnline->id.'"');
						$test = $sales->execute();
						//Yii::$app->getSession()->setFlash('success', "status = ".$salesOnline->status);
					}
					
					//////////////////////////////
        		}else{
                    $flag = "true";
                }

        		if($modelsStockDelivery->stock_delivery_status == "FDL")
                {
        			$counts = StockDelivery::findAll(['sales_order_id' => $modelsStockDelivery->sales_order_id]);
                    foreach($counts as $count)
                    {
                        if($count->stock_delivery_status != "CAN")
                        {
                            $count->stock_delivery_status = $modelsStockDelivery->stock_delivery_status;
                            if(!($flag = $count->save(false)))
                            {
                                Yii::$app->getSession()->setFlash('error', "Sorry! failed to change the status for previous order");
                                $transaction->roolback();
                                return $this->redirect(['index']);
                            }
                        }
                    }
        		}

                if($flag){
                    $transaction->commit();
                }else
                {
                    Yii::$app->getSession()->setFlash('error', "Sorry! failed to change the status");
                    $transaction->roolback();
                }
            }catch(Exception $e)
            {
                Yii::$app->getSession()->setFlash('error', "Sorry! failed to change the status");
                $transaction->roolback();
            }

        return $this->render('view', [
            'modelsStockDelivery' => $this->findModel($id),
        ]);
    }

	public function actionViewsalesorder($id)
    {
        return $this->render('viewsalesorder', [
            'model' => $this->findModelSales($id),
        ]);
    }

    /**
     * Creates a new StockDelivery model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */

	public function actionCreate($id)
    {
		//$status = SalesOrder::findOne(['sales_order_id' => '$id']);
        $modelsStockDelivery = new StockDelivery();
        $modelsDeliveredItem = [new DeliveredItem];
        $modelSalesOrder = $this->findModelSales($id);
        $modelsSalesItem = $modelSalesOrder->salesItems;
        $modelsStock = new Stock();
        $amount = 0.0;
        $modelsEntries = new Entries();
		
		//$modelOnline = SalesOrderOnline::findOne(['sales_order_no' => $modelSalesOrder->sales_order_no]);

        $modelsStockDelivery->sales_order_id = $modelSalesOrder->id;

        $modelsStockDelivery->stock_delivery_status = "RCV";

        $status = Status::findOne(['id'=> $modelSalesOrder->sales_order_status]);
        $modelsStockDelivery->display_status = $status->status_desc;

        $modelsStockDelivery->branch_id = $modelSalesOrder->branch_id;
        $branch = Branch::findOne(['id' => $modelSalesOrder->branch_id]);
        $modelsStockDelivery->display_branch = $branch->branch_name;

        $max = FinancialYear::find()->where(['id' => FinancialYear::find()->max('id')])->one();

        $modelsStockDelivery->financial_year_id = $max->id;
        $modelsStockDelivery->stock_delivery_updated_on = date('Y-m-d H:m:s');
        $modelsStockDelivery->stock_delivery_update_ops = "ADD";
        $modelsStockDelivery->stock_delivery_updated_by = Yii::$app->user->identity->username;

        foreach ($modelsSalesItem as $i => $modelSalesItem)
        {
            $modelsDeliveredItem[$i] = new DeliveredItem();
            $modelsDeliveredItem[$i]->item_id = $modelSalesItem->item_id;

            $item_name = Item::FindOne(['id' => $modelSalesItem->item_id]);
            $modelsDeliveredItem[$i]->display_item_name = $item_name->item_code;

            $orderUom = Uom::findOne(['id'=>$modelSalesItem->sales_item_uom]);
            $modelsDeliveredItem[$i]->ordered_uom = $orderUom->uom_code;
            $modelsDeliveredItem[$i]->ordered_quantity = $modelSalesItem->sales_item_qty;

            $uom = $this->uomListDef($item_name->id);
            $modelsDeliveredItem[$i]->item_uom = $uom->id;
            $modelsDeliveredItem[$i]->display_def_uom = $uom->uom_code;

            $stock = Stock::findOne(['item_id' => $item_name->id, 'uom_id' => $uom->id ]);
            $modelsDeliveredItem[$i]->stock_qty = $stock->quantity;

            $uom = $this->uomListAlt($item_name->id);
            if($uom != null)
            {
                $modelsDeliveredItem[$i]->alt_item_uom = $uom->id;
                $modelsDeliveredItem[$i]->display_alt_uom = $uom->uom_code;
            } else {
                $modelsDeliveredItem[$i]->display_alt_uom = "not available";
            }

            $modelsStockDelivery->k = $i+1;

            //varaible used in calculation during accounting
            $costOfEachItem[$i] = $modelSalesItem->sales_item_cost_price;
        }

        if ($modelsStockDelivery->load(Yii::$app->request->post())) {
            $modelsDeliveredItem = Model::createMultiple(DeliveredItem::classname());
            Model::loadMultiple($modelsDeliveredItem, Yii::$app->request->post());

            // validate all models
            $valid = $modelsStockDelivery->validate();
            $valid = Model::validateMultiple($modelsDeliveredItem) && $valid;

            if ( $valid )
            {
                $transaction = \Yii::$app->db->beginTransaction();
                try {
					if ($flag = ($modelsStockDelivery->save(false))) {
						
                        foreach ($modelsDeliveredItem as $i => $modelDeliveredItem)
                        {
                            $modelDeliveredItem->stock_delivery_id = $modelsStockDelivery->id;
                            //$modelDeliveredItem->changeCostPrice($modelsStockDelivery->purchase_order_id,$modelDeliveredItem->item_id,$modelDeliveredItem->item_qty,$modelDeliveredItem->item_uom);
                            //-------------------------------------updating def stock item------------------------------
                                //$report = $modelsStock->getStockitem($modelDeliveredItem->item_id,$modelDeliveredItem->warehouse_id,$modelDeliveredItem->item_uom,$modelDeliveredItem->item_qty);
							$modelStockItem = new Stock();
							$stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->count();
							$stockWarehouse = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->all();

							if($stockWarehouseCount > 0)
							{
								foreach($stockWarehouse as $stockwarehouse)
								{
									if($stockwarehouse->item_id == $modelDeliveredItem->item_id && $stockwarehouse->uom_id == $modelDeliveredItem->item_uom) {
										$stockwarehouse->quantity = $stockwarehouse->quantity - $modelDeliveredItem->item_qty;
										$itemNotFound = 0;
										if(!($flag = $stockwarehouse->save(false))) {
											$transaction->rollBack();
											Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the def stock item");
											return $this->render('create',[
												'modelsStockDelivery' => $modelsStockDelivery,
												'modelSalesOrder' => $modelSalesOrder,
												'modelsSalesItem' => $modelsSalesItem,
												'modelsDeliveredItem' => $modelsDeliveredItem,
											]);
										}
										break;
									}
									else
									{
										$itemNotFound = 1;
									}
								}

								if($itemNotFound == 1)
								{//warehouse exist and
									
									$transaction->rollBack();
									Yii::$app->getSession()->setFlash('error',"sorry! no such item uom in stock ");
									return $this->render('create',[
										'modelsStockDelivery' => $modelsStockDelivery,
										'modelSalesOrder' => $modelSalesOrder,
										'modelsSalesItem' => $modelsSalesItem,
										'modelsDeliveredItem' =>   $modelsDeliveredItem,
									]);
								}
							} else {//item is not present in the warehouse so create a new one
                                $transaction->rollBack();
                                Yii::$app->getSession()->setFlash('error',"sorry! No such item in stock ");
                                return $this->render('create',[
									'modelsStockDelivery' => $modelsStockDelivery,
									'modelSalesOrder' => $modelSalesOrder,
									'modelsSalesItem' => $modelsSalesItem,
									'modelsDeliveredItem' => $modelsDeliveredItem,
								]);
                                    
                            }

                            //------------end of updating def stock item-----------------------------------------------
                            //---------------updating alt stock item if any--------------------------------------------
                                if($modelDeliveredItem->alt_item_uom != NULL && $modelDeliveredItem->alt_item_qty != NULL)
                                {
                                    //$reportAlt = $modelsStock->getStockitem($modelDeliveredItem->item_id,$elDeliveredItem->warehouse_id,$modelDeliveredItem->alt_item_uom,$modelDeliveredItem->alt_item_qty);
                                    $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->count();
                                    $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->all();

                                    if($stockWarehouseCount > 0)
                                    {
                                        foreach($stockWarehouse as $stockwarehouse)
                                        {
                                            if($stockwarehouse->item_id == $modelDeliveredItem->item_id && $stockwarehouse->uom_id == $modelDeliveredItem->alt_item_uom)
                                            {
                                                $stockwarehouse->quantity = $stockwarehouse->quantity - $modelDeliveredItem->alt_item_qty;
                                                $itemNotFound = 0;
                                                if(!($flag = $stockwarehouse->save(false)))
                                                {
                                                    $transaction->rollBack();
                                                    Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the alt stock item");
                                                    return $this->render('create',[
                                                    'modelsStockDelivery' => $modelsStockDelivery,
                                                    'modelSalesOrder' => $modelSalesOrder,
                                                    'modelsSalesItem' => $modelsSalesItem,
                                                    'modelsDeliveredItem' =>   $modelsDeliveredItem,
                                                    ]);
                                                }
                                                break;
                                            }else
                                            {
                                                    $itemNotFound = 1;
                                            }
                                        }
                                        if($itemNotFound == 1) {//item is found but it not the uom
                                            $transaction->rollBack();
                                            Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the alt stock item");
                                            return $this->render('create',[
                                                'modelsStockDelivery' => $modelsStockDelivery,
                                                'modelSalesOrder' => $modelSalesOrder,
                                                'modelsSalesItem' => $modelsSalesItem,
                                                'modelsDeliveredItem' =>   $modelsDeliveredItem,
                                            ]);
                                        }
                                    } else { //item is not present in the warehouse so create a new one
                                                
                                        $transaction->rollBack();
                                        Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the alt stock item");
                                        return $this->render('create',[
                                            'modelsStockDelivery' => $modelsStockDelivery,
                                            'modelSalesOrder' => $modelSalesOrder,
                                            'modelsSalesItem' => $modelsSalesItem,
                                            'modelsDeliveredItem' =>   $modelsDeliveredItem,
                                        ]);
                                    }
                                }
                            //---------------------end of updating alt stock item------------------------------
							
							
							
                            if ( !($flag = $modelDeliveredItem->save(false)) ) {
                                $transaction->rollBack();
                                break;
                            }

                            // varaible used during the accounting
                            $amount = $amount + ($costOfEachItem[$i] * $modelDeliveredItem->item_qty);
                        }
						
						
                    }
                    if ($flag) {
						///// Delivery part
						if ( $modelsStockDelivery->delivery_truck_no != 'N' ) {
							//$truck = Truck::findOne(['registration_no' => $modelsStockDelivery->delivery_truck_no ]);
							$SO = SalesOrderOnline::findOne(['sales_order_no' => $modelSalesOrder->sales_order_no]);
							/* $truckAssignDelivery = new OnlineSalesComplete();
							$truckAssignDelivery->sales_order_id = $modelSalesOrder->id;
							$truckAssignDelivery->truck_id = $truck->id;
							$truckAssignDelivery->driver_id = $modelsStockDelivery->driver_id;
							$truckAssignDelivery->status = 'Yes';
							$truckAssignDelivery->remark = '';
							$truckAssignDelivery->created_by = Yii::$app->user->identity->id;
							$truckAssignDelivery->created_date = date('Y-m-d H:i:s');
							$truckAssignDelivery->save(false); */
							////////////
							$so_id = 0;
							/// checking for present of customer detail on online client database
							/// and if absent, insert client details, sales order, sales item
							if ( empty($modelSalesOrder->online_client_id) ) {
								$customerID = $modelSalesOrder->customer_id;
								$customer = Customer::findOne(['id' => $customerID]);
								
								$con = mysqli_connect("liandsons.com","root","listeel","marketing_app");
								$flag = false;
								if ( !($con) ) {
									echo 'Connection Failed. Please Check Your Internet Connection';
								}
								// Check connection
								if (mysqli_connect_errno())
								{
									echo "Failed to connect to MySQL: " . mysqli_connect_error();
								}
								
								$sql = "SELECT MAX(id) AS temp FROM client_details";
								$result = $con->query($sql);
								
								if ($result->num_rows > 0) {
									
									// output data of each row
									while($row = $result->fetch_assoc()) {
										$client_id = $row['temp'];
									}
								}
								
								$client_id = $client_id + 1;
								
								// Insert into client details
								
								if ( ($customer->customer_phone) && ($customer->customer_email) ) {
									$client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, phone, email, leikai) VALUES( "'.$client_id.'", "'.$customer->customer_name.'", "'.$customer->customer_phone.'", "'.$customer->customer_email.'", "'.$customer->customer_address.'" )');
								} else if ( $customer->customer_phone ) {
									$client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, phone, leikai) VALUES( "'.$client_id.'", "'.$customer->customer_name.'", "'.$customer->customer_phone.'", "'.$customer->customer_address.'" )');
								} else if ( $customer->customer_email ) {
									$client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, email, leikai) VALUES( "'.$client_id.'", "'.$customer->customer_name.'", "'.$customer->customer_email.'", "'.$customer->customer_address.'" )');
								} else {
									$client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, leikai) VALUES( "'.$client_id.'", "'.$customer->customer_name.'",  "'.$customer->customer_address.'" )');
								}
								//$client->execute();
								
								if(!($client->execute())) {
									$transaction->rollBack();
									Yii::$app->getSession()->setFlash('error',"sorry!failed to save data on online database");
									return $this->render('create',[
										'modelsStockDelivery' => $modelsStockDelivery,
										'modelSalesOrder' => $modelSalesOrder,
										'modelsSalesItem' => $modelsSalesItem,
										'modelsDeliveredItem' => $modelsDeliveredItem,
									]);
								} else {
									$customer->online_id = $client_id;
									$customer->save();
								}						
								
								$sql = "SELECT MAX(id) AS temp FROM sales_order";
								$result = $con->query($sql);
								
								if ($result->num_rows > 0) {
									
									// output data of each row
									while($row = $result->fetch_assoc()) {
										$so_id = $row['temp'];
									}
								}
								
								$so_id = $so_id + 1;
								
								// Insert data into sales order
								
								$salesOrder = Yii::$app->db2->createCommand('INSERT INTO sales_order(id, client_id, date, status, payment_mode) VALUES("'.$so_id.'",  "'.$client_id.'", "'.$modelSalesOrder->created_date.'", "Loading", "" )');
								$salesOrder->execute();
								
								$items = SalesItem::findAll(['sales_order_id' => $modelSalesOrder->id]);
								
								foreach ( $items as $item ) {
									// Insert into sales order item
									$salesItems = Yii::$app->db2->createCommand('INSERT INTO sales_item( sales_order_id, product_id, amount, quatity, remark, status) VALUES("'.$so_id.'", "'.$item->item_id.'", "'.$item->sales_item_price_with_tax.'", "'.$item->sales_item_qty.'", "Sales Order From Offline", "A" )');
									//$salesItems->execute();
									if(!($salesItems->execute())) {
										$transaction->rollBack();
										Yii::$app->getSession()->setFlash('error',"sorry! failed to save data on online database");
										return $this->render('create',[
											'modelsStockDelivery' => $modelsStockDelivery,
											'modelSalesOrder' => $modelSalesOrder,
											'modelsSalesItem' => $modelsSalesItem,
											'modelsDeliveredItem' => $modelsDeliveredItem,
										]);
									}
								}
								mysqli_close($con);
							}
							// if sales order from online
						/* 	if ( $SO ) {
								$truckAssign = Yii::$app->db2->createCommand('INSERT INTO delivery(truck_id, order_id, driver_id, assign_date, status) VALUES("'.$truckAssignDelivery->truck_id.'", "'.$SO->id.'", "'.$truckAssignDelivery->driver_id.'", "'.$truckAssignDelivery->created_date.'", "Loading")');
								$test = $truckAssign->execute();
							} else {
								$truckAssign = Yii::$app->db2->createCommand('INSERT INTO delivery(truck_id, order_id, driver_id, assign_date, status) VALUES("'.$truckAssignDelivery->truck_id.'", "'.$so_id.'", "'.$truckAssignDelivery->driver_id.'", "'.$truckAssignDelivery->created_date.'", "Loading")');
								$test = $truckAssign->execute();
							} */
						}
						
						
						////////////
						
                        //accounting part
                        $name = "Journal";
                        $entryType = Entrytypes::findOne(['label' => $name]);
                        $credit = "STORE";
                        $creditLedger = Ledgers::FindOne(['code' => $credit]);
                        $yo = "DLV";
                        $debitLedger = Ledgers::FindOne(['code' => $yo]);

                        //************************************accounting start here------------------------------
                        //$modelsEntries->getCreateEntries($entryType->id,$amount,$modelsStockDelivery->stock_delivery_remarks,$modelSalesOrder->sales_order_no,$creditLedger->id,$debitLedger->id);

                        //----------entries creation---------------------------------------------------------------

						$modelsEntries->entrytype_id     = $entryType->id;
						$modelsEntries->date             = date('Y-m-d');
						$modelsEntries->dr_total         = $modelsEntries->cr_total = $amount;
						$modelsEntries->narration        = $modelsStockDelivery->stock_delivery_remarks;
						$modelsEntries->reference        = $modelSalesOrder->sales_order_no;
						//------------------------
						$max = Entries::find()->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])->one();
                        if ( $max == null ) {
                            $modelsEntries->number = 1;
						} else {
							$modelsEntries->number = $max->number + 1;
						}

						//---------------------------------end of entries--------------
						//-------------------------------entries item----------------
						if($flag = $modelsEntries->save(false)) {
							$modelsEntryitemsCredit     = new Entryitems();
							$modelsEntryitemsDebit      = new Entryitems();

							$modelsEntryitemsCredit->entry_id     = $modelsEntries->id;
							$modelsEntryitemsCredit->ledger_id    = $creditLedger->id;
							$modelsEntryitemsCredit->amount       = $amount;
							$modelsEntryitemsCredit->dc           = "C";
							$modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
							if($flag = $modelsEntryitemsCredit->save(false)) {
								$modelsEntryitemsDebit->entry_id     = $modelsEntries->id;
								$modelsEntryitemsDebit->ledger_id    = $debitLedger->id;
								$modelsEntryitemsDebit->amount       = $amount;
								$modelsEntryitemsDebit->dc           = "D";
								$modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
								if(!($flag = $modelsEntryitemsDebit->save(false))) {
									Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
									$transaction->rollBack();
									return $this->render('create',[
											'modelsStockDelivery' => $modelsStockDelivery,
											'modelSalesOrder' => $modelSalesOrder,
											'modelsSalesItem' => $modelsSalesItem,
											'modelsDeliveredItem' =>   $modelsDeliveredItem,
											]);
								}
							} else {
								Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
								$transaction->rollBack();
								 return $this->render('create',[
											'modelsStockDelivery' => $modelsStockDelivery,
											'modelSalesOrder' => $modelSalesOrder,
											'modelsSalesItem' => $modelsSalesItem,
											'modelsDeliveredItem' =>   $modelsDeliveredItem,
											]);
							}
						} else {
							Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
							$transaction->rollBack();
							return $this->render('create',[
											'modelsStockDelivery' => $modelsStockDelivery,
											'modelSalesOrder' => $modelSalesOrder,
											'modelsSalesItem' => $modelsSalesItem,
											'modelsDeliveredItem' =>   $modelsDeliveredItem,
											]);
						}
                        //-----------------------end of entries item----------------------------------------------
                        //*********************************end of accounting-------------------------------------
                        if($flag && $modelSalesOrder->save(false)) {
                           $transaction->commit();
                           return $this->redirect(['view', 'id' => $modelsStockDelivery->id]);
                        }
					}
                } catch (Exception $e) {
                    $transaction->rollBack();
                }
            } else {
                return $this->render('create',[
                'modelsStockDelivery' => $modelsStockDelivery,
                'modelSalesOrder' => $modelSalesOrder,
                'modelsSalesItem' => $modelsSalesItem,
                'modelsDeliveredItem' =>   $modelsDeliveredItem,
                ]);
            }

        } else {
            return $this->render('create', [
                'modelsStockDelivery' => $modelsStockDelivery,
                'modelSalesOrder' => $modelSalesOrder,
                'modelsSalesItem' => $modelsSalesItem,
                'modelsDeliveredItem' => (empty($modelsDeliveredItem)) ? [new DeliveredItem] : $modelsDeliveredItem
            ]);
        }
    }



    /**
     * Updates an existing StockDelivery model.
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
     * Deletes an existing StockDelivery model.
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
     * Finds the StockDelivery model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return StockDelivery the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = StockDelivery::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

//-----------------------------------------------------------------------------------------------------------------------------

	protected function findModelSales($id)
    {
        if (($model = SalesOrder::findOne($id)) !== null) {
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
    			echo '<option >Select Warehouse</option>';
                foreach($warehouses as $warehouse )
    					{
							echo '<option value="'.$warehouse->id.'">'.$warehouse->warehouse_name.'</option>';
                   		}
			}
	}

    public function actionStoreqty($itemcode,$warehouseid,$uomcode)
    {
        $uom = Uom::findOne(['uom_code' => $uomcode]);
        $item  = Item::findOne(['item_code' => $itemcode]);
        $stock = Stock::findOne(['warehouse_id' => $warehouseid, 'item_id' => $item->id, 'uom_id' => $uom->id]);
        echo Json::encode($stock);
    }

	public function actionBack()
    {

		 return $this->redirect('index.php?r=stockDelivery%2Fstock-delivery');
	}

	  public function actionCancel($id)
    {
		$modelsStockDelivery = $this->findModel($id);
		$modelsDeliveredItem  = $modelsStockDelivery->deliveredItems;
		$modelsStock = new Stock();

        $modelsStockDelivery->stock_delivery_updated_on = date('Y-m-d H:m:s');
        $modelsStockDelivery->stock_delivery_update_ops = "CAN";
        $modelsStockDelivery->stock_delivery_updated_by = Yii::$app->user->identity->username;

        $modelsStockDelivery->stock_delivery_status = "CAN";
        $transaction = \Yii::$app->db->beginTransaction();
        try
        {
            if($modelsStockDelivery->save(false))
            {
                    $amount = 0.0;
                    $modelsEntries = new Entries();

                    $modelSalesOrder = $this->findModelSales($modelsStockDelivery->sales_order_id);
                    $modelsSalesItem = $modelSalesOrder->salesItems;
                    foreach ($modelsSalesItem as $i => $modelSalesItem)
                    {
                        $costOfEachItem[$i] = $modelSalesItem->sales_item_cost_price;
                    }
                    $name =  "Journal";
                    $entryType = Entrytypes::findOne(['label' => $name]);
                    $credit = "DLV";
                    $creditLedger = Ledgers::FindOne(['code' => $credit]);
                    $yo = "STORE";
                    $debitLedger = Ledgers::FindOne(['code' => $yo]);
                    //end of accounting variable

            		foreach ($modelsDeliveredItem as $modelDeliveredItem)
                    {
                        // varaible used during the accounting
                        $amount = $amount + ($costOfEachItem[$i] * $modelDeliveredItem->item_qty);
                        //
                        //-------------------Redo the def Stock item as it get cancel-------------------------
                            //$report = $modelsStock->getCancel($modelDeliveredItem->item_id,$modelDeliveredItem->warehouse_id,$modelDeliveredItem->item_uom,$modelDeliveredItem->item_qty);
                            $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->count();
                            $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->all();
                            if($stockWarehouseCount > 0)
                            {
                                foreach($stockWarehouse as $stockwarehouse)
                                {
                                    if($stockwarehouse->item_id == $modelDeliveredItem->item_id && $stockwarehouse->uom_id == $modelDeliveredItem->item_uom)
                                    {
                                        //if($stockwarehouse->quantity < 0)
										//{
											//
											//$stockwarehouse->quantity = $stockwarehouse->quantity - $modelDeliveredItem->item_qty;
                                        //}
										//else{
     											$stockwarehouse->quantity = $stockwarehouse->quantity + $modelDeliveredItem->item_qty;
										//}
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
                            }
                        //-----------------------end of redoing-------------------------------------------------
            		   //----------------------updating stock item(alt)----------------------------------------
                            if($modelDeliveredItem->alt_item_uom != NULL && $modelDeliveredItem->alt_item_qty != NULL)
                            {
                                //$reportAlt = $modelsStock->getCancel($modelDeliveredItem->item_id,$modelDeliveredItem->warehouse_id,$modelDeliveredItem->alt_item_uom,$modelDeliveredItem->alt_item_qty);
                                $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->count();
                                $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->all();
                                if($stockWarehouseCount > 0)
                                {
                                    foreach($stockWarehouse as $stockwarehouse)
                                    {
                                        if($stockwarehouse->item_id == $modelDeliveredItem->item_id && $stockwarehouse->uom_id == $modelDeliveredItem->alt_item_uom)
                                        {
                                            $stockwarehouse->quantity = $stockwarehouse->quantity - $modelDeliveredItem->alt_item_qty;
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
                        $remark = "Cancelation of order";
                        //// $result = $modelsEntries->getCreateEntries($entryType->id,$amount,$modelsStockDelivery->stock_delivery_remarks,$modelSalesOrder->sales_order_no,$creditLedger->id,$debitLedger->id);
                        //----------entries creation---------------------------------------------------------------
                        $modelsEntries = new Entries();
                        $modelsEntries->entrytype_id     = $entryType->id;
                        $modelsEntries->date             = date('Y-m-d');
                        $modelsEntries->dr_total         = $modelsEntries->cr_total = $amount;
                        $modelsEntries->narration        = $remark;
                        $modelsEntries->reference        = $modelSalesOrder->sales_order_no."_C";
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
            			return $this->redirect('index.php?r=stockDelivery%2Fstock-delivery');

            		}else{
                        Yii::$app->getSession()->setFlash('error', 'error in changing the status.');
                        $transaction->rollBack();
            			return $this->redirect('index.php?r=stockDelivery%2Fstock-delivery');
            		}
            }else
            {
                Yii::$app->getSession()->setFlash('error', 'error in changing the status.');
                $transaction->rollBack();
                return $this->redirect(['index']);
            }
        }
        catch (Exception $e)
        {
            Yii::$app->getSession()->setFlash('error', 'error error error.');
            $transaction->rollBack();
            return $this->redirect(['index']);
        }
	}

	public function actionTruck($id) {
		//$truck = Truck::findOne(['id' => $id]);
		//return $truck->registration_no;
		return 1;
	}

}
