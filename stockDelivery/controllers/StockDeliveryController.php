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

use app\modules\sales\models\Salesorderinvoice;
use app\modules\sales\models\Salespayment;
use app\modules\sales\models\SalesOrderOnline;
use app\modules\sales\models\OnlineSalesComplete;
use app\modules\sales\models\Customer;
use app\modules\stockDelivery\models\Model;
use app\modules\stockDelivery\models\SalesOrder;
use app\modules\stockDelivery\models\SalesItem;
use app\modules\stockDelivery\models\DeliveredItem;
use app\modules\stockDelivery\models\SalesorderSearch;
use app\modules\stockDelivery\models\Stock;
use app\modules\setup\models\Status;
use app\modules\setup\models\FinancialYear;
use app\modules\setup\models\Item;
use app\modules\setup\models\Truck;
use app\modules\setup\models\Uom;
use app\modules\setup\models\Itemuom;
use app\modules\distribution\models\Warehouse;
use app\modules\purchase\models\Entries;
use app\modules\purchase\models\Entryitems;
use app\modules\purchase\models\Entrytypes;
use app\modules\distribution\models\Branch;

use app\modules\project\models\ClientDetailsMistryProject;
use app\modules\project\models\ProjectMistry;
use app\modules\setup\models\MistryProductPointSetting;
use app\modules\mistry\models\MistryPoint;
use app\modules\mistry\models\MistryGrade;
use app\modules\mistry\models\MistryGradeSetting;
use app\modules\mistry\models\ProductType;
use app\modules\mistry\models\Mistry;

use app\modules\setup\models\Ledgers;
use app\models\UserBranch;
use app\modules\distribution\models\StockDistribution;
//use app\modules\sales\models\SalesOrderOnline;
use yii\data\ActiveDataProvider;

date_default_timezone_set('Asia/Kolkata');

/**
 * StockDeliveryController implements the CRUD actions for StockDelivery model.
 */
class StockDeliveryController extends Controller
{
//   public function behaviors()
//     {
//            $behaviors['access'] = [
//            'class' => AccessControl::className(),
//            'rules' => [
//                  [
//                        'allow' => true,
//                        'roles' => ['@'],
//                        'matchCallback' => function ($rule, $action) {

//                        $module      = Yii::$app->controller->module->id;
//                        $action      = Yii::$app->controller->action->id;
//                        $controller  = Yii::$app->controller->id;
//                        $route       = "$module/$controller/$action";

//                        $post = Yii::$app->request->post();
//                        if (\Yii::$app->user->can($route)) {
//                              return true;
//                         }
//                         }
//                  ],
//              ],
//            ];
//             return $behaviors;

//     }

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
        	$searchModel = new SalesorderSearch(["sales_order_status" => "SUB"]);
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

		$transaction = Yii::$app->db->beginTransaction();

		try {

			$flag = true;
			$statusOnline = '';

			if ($modelsStockDelivery->stock_delivery_status != "CAN") {

				foreach ($modelsDeliveredItem as $modelDeliveredItem) {

					$modelDeliveredItem->received_quantity = $modelDeliveredItem->getReceived();
					$modelDeliveredItem->ordered_quantity = $modelDeliveredItem->getOrdQty();
					$modelDeliveredItem->remaining_quantity = $modelDeliveredItem->getRemQty();

					if ($modelDeliveredItem->remaining_quantity > 0.0) {

						$modelsStockDelivery->stock_delivery_status = "PDL";
						$statusOnline = 'Loading';

						$flag = $modelsStockDelivery->save(false);
						break;

					} else if ($modelDeliveredItem->remaining_quantity < 1) {

						$modelsStockDelivery->stock_delivery_status = "FDL";
						$statusOnline = 'Delivered';

						if ($modelSalesOrder->sales_order_status != "CAN") {

							$modelSalesOrder->sales_order_status = "FDL";

							$this->actionCalculateMistryPoint(
								$modelSalesOrder->id,
								$modelSalesOrder->customer_id,
								$modelSalesOrder->created_date
							);

							$modelSalesOrder->sales_order_updated_by = Yii::$app->user->identity->username;
							$modelSalesOrder->sales_order_updated_on = date('Y-m-d H:i:s');
						}

						if ($flag = $modelsStockDelivery->save(false)) {
							$flag = $modelSalesOrder->save(false);
						}
					}
				}

				if (!empty($statusOnline)) {

					$salesOnline = SalesOrderOnline::find()
						->where(['sales_order_no' => $modelSalesOrder->sales_order_no])
						->one();

					if ($salesOnline) {

						$updated = Yii::$app->db2->createCommand()
							->update('sales_order', [
								'status' => $statusOnline,
							], [
								'id' => $salesOnline->id,
							])
							->execute();

						if ($updated == 0) {
							Yii::$app->getSession()->setFlash(
								'warning',
								'Online DB not updated. No matching online sales_order found.'
							);
						}

					} else {
						Yii::$app->getSession()->setFlash(
							'warning',
							'No matching SalesOrderOnline found for Sales Order No: ' . $modelSalesOrder->sales_order_no
						);
					}
				}

			} else {
				$flag = true;
			}

			if ($modelsStockDelivery->stock_delivery_status == "FDL") {

				$counts = StockDelivery::findAll([
					'sales_order_id' => $modelsStockDelivery->sales_order_id
				]);

				foreach ($counts as $count) {

					if ($count->stock_delivery_status != "CAN") {

						$count->stock_delivery_status = $modelsStockDelivery->stock_delivery_status;

						if (!($flag = $count->save(false))) {
							Yii::$app->getSession()->setFlash(
								'error',
								'Sorry! failed to change the status for previous order'
							);
							$transaction->rollBack();
							return $this->redirect(['index']);
						}
					}
				}
			}

			if ($flag) {
				$transaction->commit();
			} else {
				Yii::$app->getSession()->setFlash('error', 'Sorry! failed to change the status');
				$transaction->rollBack();
			}

		} catch (\Exception $e) {

			$transaction->rollBack();
			throw $e;
		}

		return $this->render('view', [
			'modelsStockDelivery' => $this->findModel($id),
		]);
	}

    // this function was written to auto generate mistry points when they were not calculated in the beginning because of a bug
    public function actionGenerateMistryPoints() {
    	$fromDate = "2023-01-01";
    	$toDate = date('Y-m-d');

    	// delivered order ids in date between from to
    	$stock_delivery_order_ids = StockDelivery::find()->select('sales_order_id')->where(['stock_delivery_status' => 'FDL'])->andWhere(['between', 'date(stock_delivery_updated_on)', $fromDate, $toDate]);

    	$modelSalesOrders = SalesOrder::find()->where(['in', 'id', $stock_delivery_order_ids])->all();

		foreach ($modelSalesOrders as $modelSalesOrder) {
			$this->actionCalculateMistryPoint($modelSalesOrder->id, $modelSalesOrder->customer_id, $modelSalesOrder->created_date);
		}
    }

    public function actionCalculateMistryPoint($sale_order_id,$sale_customer_id,$sale_date){
		$sales_order = SalesOrder::find()->asArray()->select('sales_order_no')->where(['id' => $sale_order_id])->one();
		if (strpos($sales_order['sales_order_no'], 'WEB') !== false) {
			// This order is online. Now check if source is web or mobile app
			$sales_order_online = SalesOrderOnline::find()->asArray()->select('id')->where(['sales_order_no' => $sales_order['sales_order_no']])->one();
			if (!$sales_order_online) {
				// this should not happen. Sales order no. is copied to sales_order_online data as soon as the order is created in sales_order table
				return;
			}
			$online_order = Yii::$app->db2->createCommand("SELECT order_source FROM sales_order WHERE id = " . $sales_order_online['id'])->queryOne();
			if (!$online_order) {
				// this also should not happen
				return;
			}
			if ($online_order == 'Mobile App') {
				$order_source = 'Mobile App';
			} else {
				$order_source = 'Web';
			}
		} else {
			$order_source = 'Offline';
		}

    	$order_exist = MistryPoint::find()->where(['sales_order_id' => $sale_order_id])->exists();
    	if(!$order_exist){
    	// if($order_exist){	
    		$customer_project_model = ClientDetailsMistryProject::find()->asArray()->where(['customer_id' => $sale_customer_id, 'status' => 1])->andFilterWhere(['<=','date(start_date)',$sale_date])->all(); 

			// check customer has project 
			if($customer_project_model){

				// Getting sale items id
				$sales_items = SalesItem::find()->asArray()->where(['sales_order_id'=> $sale_order_id])->all();

				// $mistry_arr = []; //For mistry array and Mistrygrade.
	    		$item_arr = [];	  // For item and item quantity.	

				foreach ($customer_project_model as $key_project => $project_val) {

					// Finding all mistry in project
					$project_mistry_model = ProjectMistry::find()->select('mistry.id, mistry.mistry_grade_id, project_mistry.client_details_project_id')->asArray()->where(['client_details_project_id' => $project_val['id']])->leftJoin('mistry', 'mistry.id = project_mistry.mistry_id')->All();

					if($project_mistry_model){
						foreach ($project_mistry_model as $key_mistry => $mistry_value) {

							// checking id mistry id already exist in mistry_arr
							// $mistry_arr[] = $mistry_val;
							// if(!in_array($mistry_val['id'], array_column($mistry_arr, 'id'))){
							//   $mistry_arr[] = $mistry_val;
							// }

							// Calculating each mistry item points
							foreach ($sales_items as $item_key => $sales_item) {  
								$product_point = MistryProductPointSetting::find()->asArray()->where(['product_id' => $sales_item['item_id']])->andWhere(['order_source' => $order_source])->andWhere(['mistry_grade_id' => $mistry_value['mistry_grade_id']])->one();
								if($product_point){
									$particular_mistry_point = (int)($product_point['point'] * $sales_item['sales_item_qty']);
									$particular_mistry_ticket_point = (int)($product_point['ticket_point'] * $sales_item['sales_item_qty']);

									$mistryPointModel = new MistryPoint();

									$mistryPointModel->mistry_id = $mistry_value['id'];
									$mistryPointModel->client_details_project_id = $mistry_value['client_details_project_id'];

									//finding item type id
									$item_type_id = Item::findOne($sales_item['item_id'])->item_type_id;
									$mistryPointModel->product_type_id = $item_type_id;

									$mistryPointModel->sales_order_id = $sale_order_id;
									$mistryPointModel->point = $particular_mistry_point;
									$mistryPointModel->original_point = $particular_mistry_point;
									$mistryPointModel->ticket_point = $particular_mistry_ticket_point;
									$mistryPointModel->original_ticket_point = $particular_mistry_ticket_point;
									
									$mistryPointModel->save(false);
								}
							}

							// STARTING OF CALCULATION OF MISTRY GRADE UPGRADE

							// finding each mistry point, based on each mistry point by (item/product type) and update mistry Grade, 

							//finding mistry upgrade to grade id
							$mistry_grade_model = MistryGrade::find()->asArray()->where(['>', 'id', $mistry_value['mistry_grade_id']])->andWhere(['status' => 1])->one();
							if($mistry_grade_model){

								// finding all product_type_id and minimum points of particular mistry grade id
								$mistryGradeSettingModel = \yii\helpers\ArrayHelper::map(MistryGradeSetting::find()->select('product_type_id, no_of_unit')->asArray()->where(['mistry_grade_id' => $mistry_grade_model['id']])->andWhere(['status' => 1])->all(), 'product_type_id', 'no_of_unit');


								//finding particular mistry sum(point) with product type id
								$mistryPointsModel = \yii\helpers\ArrayHelper::map(MistryPoint::find()->select('product_type_id, sum(point) as points')->asArray()->where(['mistry_id' => $mistry_value['id'] ])->groupBy(['product_type_id'])->all(), 'product_type_id', 'points');

								// Finding all product type id
								$productTypeModel = ProductType::find()->asArray()->where(['status' => 'Y'])->all(); 
								$counter_mistry_upgrade_grade = 0;	
								// checking each mistry points fulfilled product type minimum point
								foreach ($productTypeModel as $key => $productTypeVal) {

									if(isset($mistryGradeSettingModel[$productTypeVal['id']]) && isset($mistryPointsModel[$productTypeVal['id']]) && ($mistryPointsModel[$productTypeVal['id']] >= $mistryGradeSettingModel[$productTypeVal['id']]) )
									{
										$counter_mistry_upgrade_grade++;	
									}
								}

								// checking product type minimum mistry point reached then upgrade mistry grade to next grade.
								if(count($productTypeModel) == $counter_mistry_upgrade_grade){
									$mistryModel = Mistry::findOne($mistry_value['id']);
									$mistryModel->mistry_grade_id = $mistry_grade_model['id'];
									$mistryModel->save();
								}
							}

							// END OF CALCULATION OF MISTRY GRADE UPGRADE

						}
					}	
				}		
			}
		}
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

	// public function actionCreate($id)
    // {
	// 	//$status = SalesOrder::findOne(['sales_order_id' => '$id']);
		
	// 	$connected = @fsockopen("liandsons.com", 80); 
    //                                     //website, port  (try 80 or 443)
    //     if (!$connected){
    //         Yii::$app->getSession()->setFlash('error',"No Internet Connection");
    //         return $this->redirect(Yii::$app->request->referrer);
    //     }
    //     else
    //     {
	// 		$modelsStockDelivery = new StockDelivery();
	// 		$modelsDeliveredItem = [new DeliveredItem];
	// 		$modelSalesOrder = $this->findModelSales($id);
	// 		$modelsSalesItem = $modelSalesOrder->salesItems;
	// 		$modelsStock = new Stock();
	// 		$amount = 0.0;
	// 		$modelsEntries = new Entries();
			
	// 		//$modelOnline = SalesOrderOnline::findOne(['sales_order_no' => $modelSalesOrder->sales_order_no]);

	// 		$modelsStockDelivery->sales_order_id = $modelSalesOrder->id;

	// 		$modelsStockDelivery->stock_delivery_status = "RCV";

	// 		$status = Status::findOne(['id'=> $modelSalesOrder->sales_order_status]);
	// 		$modelsStockDelivery->display_status = $status->status_desc;

	// 		$modelsStockDelivery->branch_id = $modelSalesOrder->branch_id;
	// 		$branch = Branch::findOne(['id' => $modelSalesOrder->branch_id]);
	// 		$modelsStockDelivery->display_branch = $branch->branch_name;

	// 		$max = FinancialYear::find()->where(['id' => FinancialYear::find()->max('id')])->one();

	// 		$modelsStockDelivery->financial_year_id = $max->id;
	// 		$modelsStockDelivery->stock_delivery_updated_on = date('Y-m-d H:m:s');
	// 		$modelsStockDelivery->stock_delivery_update_ops = "ADD";
	// 		$modelsStockDelivery->stock_delivery_updated_by = Yii::$app->user->identity->username;

	// 		foreach ($modelsSalesItem as $i => $modelSalesItem)
	// 		{
	// 			$modelsDeliveredItem[$i] = new DeliveredItem();
	// 			$modelsDeliveredItem[$i]->item_id = $modelSalesItem->item_id;

	// 			$item_name = Item::FindOne(['id' => $modelSalesItem->item_id]);
	// 			$modelsDeliveredItem[$i]->display_item_name = $item_name->item_code;

	// 			$orderUom = Uom::findOne(['id'=>$modelSalesItem->sales_item_uom]);
	// 			$modelsDeliveredItem[$i]->ordered_uom = $orderUom->uom_code;
	// 			$modelsDeliveredItem[$i]->ordered_quantity = $modelSalesItem->sales_item_qty;

	// 			$uom = $this->uomListDef($item_name->id);
	// 			$modelsDeliveredItem[$i]->item_uom = $uom->id;
	// 			$modelsDeliveredItem[$i]->display_def_uom = $uom->uom_code;

	// 			$stock = Stock::findOne(['item_id' => $item_name->id, 'uom_id' => $uom->id ]);
	// 			if(!$stock) {
	// 				echo '<h1>Please create stock for item: '.$item_name->item_code.'</h1>'; die;
	// 			}
	// 			$modelsDeliveredItem[$i]->stock_qty = $stock->quantity;

	// 			$uom = $this->uomListAlt($item_name->id);
	// 			if($uom != null)
	// 			{
	// 				$modelsDeliveredItem[$i]->alt_item_uom = $uom->id;
	// 				$modelsDeliveredItem[$i]->display_alt_uom = $uom->uom_code;
	// 			} else {
	// 				$modelsDeliveredItem[$i]->display_alt_uom = "not available";
	// 			}

	// 			$modelsStockDelivery->k = $i+1;

	// 			//varaible used in calculation during accounting
	// 			$costOfEachItem[$i] = $modelSalesItem->sales_item_cost_price;
	// 		}

	// 		if ($modelsStockDelivery->load(Yii::$app->request->post())) {
	// 			$modelsDeliveredItem = Model::createMultiple(DeliveredItem::classname());
	// 			Model::loadMultiple($modelsDeliveredItem, Yii::$app->request->post());

	// 			// validate all models
	// 			$valid = $modelsStockDelivery->validate();
	// 			$valid = Model::validateMultiple($modelsDeliveredItem) && $valid;

	// 			if ( $valid )
	// 			{
	// 				$transaction = \Yii::$app->db->beginTransaction();
	// 				try {
	// 					if ($flag = ($modelsStockDelivery->save(false))) {
							
	// 						foreach ($modelsDeliveredItem as $i => $modelDeliveredItem)
	// 						{
	// 							if($modelDeliveredItem->alt_item_uom == NULL && $modelDeliveredItem->alt_item_qty == NULL)
	// 							{
	// 								$modelDeliveredItem->stock_delivery_id = $modelsStockDelivery->id;
									
	// 								$modelStockItem = new Stock();
	// 								$stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->count();
	// 								$stockWarehouse = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->all();

	// 								if($stockWarehouseCount > 0)
	// 								{
	// 									foreach($stockWarehouse as $stockwarehouse)
	// 									{
	// 										if($stockwarehouse->item_id == $modelDeliveredItem->item_id && $stockwarehouse->uom_id == $modelDeliveredItem->item_uom) {
	// 											$stockwarehouse->quantity = $stockwarehouse->quantity - $modelDeliveredItem->item_qty;
	// 											$stockwarehouse->last_transaction_type = 'DEL';
    //                                             $stockwarehouse->last_transaction_id = $modelsStockDelivery->id;
    //                                             $stockwarehouse->last_transaction_item_id = $modelDeliveredItem->id;
    //                                             $stockwarehouse->last_transaction_status = 'ACT';
	// 											$itemNotFound = 0;
	// 											if(!($flag = $stockwarehouse->save(false))) {
	// 												$transaction->rollBack();
	// 												Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the def stock item");
	// 												return $this->render('create',[
	// 													'modelsStockDelivery' => $modelsStockDelivery,
	// 													'modelSalesOrder' => $modelSalesOrder,
	// 													'modelsSalesItem' => $modelsSalesItem,
	// 													'modelsDeliveredItem' => $modelsDeliveredItem,
	// 												]);
	// 											}
	// 											break;
	// 										}
	// 										else
	// 										{
	// 											$itemNotFound = 1;
	// 										}
	// 									}

	// 									if($itemNotFound == 1)
	// 									{//warehouse exist and
											
	// 										$transaction->rollBack();
	// 										Yii::$app->getSession()->setFlash('error',"sorry! no such item uom in stock ");
	// 										return $this->render('create',[
	// 											'modelsStockDelivery' => $modelsStockDelivery,
	// 											'modelSalesOrder' => $modelSalesOrder,
	// 											'modelsSalesItem' => $modelsSalesItem,
	// 											'modelsDeliveredItem' =>   $modelsDeliveredItem,
	// 										]);
	// 									}
	// 								} else {//item is not present in the warehouse so create a new one
	// 									$transaction->rollBack();
	// 									Yii::$app->getSession()->setFlash('error',"sorry! No such item in stock ");
	// 									return $this->render('create',[
	// 										'modelsStockDelivery' => $modelsStockDelivery,
	// 										'modelSalesOrder' => $modelSalesOrder,
	// 										'modelsSalesItem' => $modelsSalesItem,
	// 										'modelsDeliveredItem' => $modelsDeliveredItem,
	// 									]);
											
	// 								}

	// 								//------------end of updating def stock item-----------------------------------------------
	// 								//---------------updating alt stock item if any--------------------------------------------
	// 							}
	// 							elseif($modelDeliveredItem->alt_item_uom != NULL && $modelDeliveredItem->alt_item_qty != NULL)
	// 							{
	// 								//$reportAlt = $modelsStock->getStockitem($modelDeliveredItem->item_id,$elDeliveredItem->warehouse_id,$modelDeliveredItem->alt_item_uom,$modelDeliveredItem->alt_item_qty);
	// 								$stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->count();
	// 								$stockWarehouse = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->all();

	// 								if($stockWarehouseCount > 0)
	// 								{
	// 									foreach($stockWarehouse as $stockwarehouse)
	// 									{
	// 										if($stockwarehouse->item_id == $modelDeliveredItem->item_id && $stockwarehouse->uom_id == $modelDeliveredItem->alt_item_uom)
	// 										{
	// 											$stockwarehouse->quantity = $stockwarehouse->quantity - $modelDeliveredItem->alt_item_qty;
	// 											$stockwarehouse->last_transaction_type = 'DEL';
    //                                             $stockwarehouse->last_transaction_id = $modelsStockDelivery->id;
    //                                             $stockwarehouse->last_transaction_item_id = $modelDeliveredItem->id;
    //                                             $stockwarehouse->last_transaction_status = 'ACT';
	// 											$itemNotFound = 0;
	// 											if(!($flag = $stockwarehouse->save(false)))
	// 											{
	// 												$transaction->rollBack();
	// 												Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the alt stock item");
	// 												return $this->render('create',[
	// 												'modelsStockDelivery' => $modelsStockDelivery,
	// 												'modelSalesOrder' => $modelSalesOrder,
	// 												'modelsSalesItem' => $modelsSalesItem,
	// 												'modelsDeliveredItem' =>   $modelsDeliveredItem,
	// 												]);
	// 											}
	// 											break;
	// 										}else
	// 										{
	// 												$itemNotFound = 1;
	// 										}
	// 									}
	// 									if($itemNotFound == 1) {//item is found but it not the uom
	// 										$transaction->rollBack();
	// 										Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the alt stock item");
	// 										return $this->render('create',[
	// 											'modelsStockDelivery' => $modelsStockDelivery,
	// 											'modelSalesOrder' => $modelSalesOrder,
	// 											'modelsSalesItem' => $modelsSalesItem,
	// 											'modelsDeliveredItem' =>   $modelsDeliveredItem,
	// 										]);
	// 									}
	// 								} else { //item is not present in the warehouse so create a new one
												
	// 									$transaction->rollBack();
	// 									Yii::$app->getSession()->setFlash('error',"sorry!failed to change update the alt stock item");
	// 									return $this->render('create',[
	// 										'modelsStockDelivery' => $modelsStockDelivery,
	// 										'modelSalesOrder' => $modelSalesOrder,
	// 										'modelsSalesItem' => $modelsSalesItem,
	// 										'modelsDeliveredItem' =>   $modelsDeliveredItem,
	// 									]);
	// 								}
	// 							}
	// 							//---------------------end of updating alt stock item------------------------------
								
								
								
	// 							if ( !($flag = $modelDeliveredItem->save(false)) ) {
	// 								$transaction->rollBack();
	// 								break;
	// 							}

	// 							// varaible used during the accounting
	// 							$amount = $amount + ($costOfEachItem[$i] * $modelDeliveredItem->item_qty);
	// 						}
							
							
	// 					}
	// 					if ($flag) {
	// 						/////////////////////////////////////////
	// 						if ( $modelsStockDelivery->delivery_truck_no == 'Y' ) {
	// 							if ( $modelSalesOrder->online != 'Y' ) {
	// 								// config => host name, user name, password, database name
	// 								$con = mysqli_connect("liandsons.com","root","listeel","marketing_app");
	// 								$flag = false;
	// 								if ( !($con) ) {
	// 									$transaction->rollBack();
	// 									Yii::$app->getSession()->setFlash('error',"Connection Failed. Please Check Your Internet Connection");
	// 									return $this->render('create',[
	// 										'modelsStockDelivery' => $modelsStockDelivery,
	// 										'modelSalesOrder' => $modelSalesOrder,
	// 										'modelsSalesItem' => $modelsSalesItem,
	// 										'modelsDeliveredItem' => $modelsDeliveredItem,
	// 									]);
	// 								}
	// 								// Check connection
	// 								if (mysqli_connect_errno())
	// 								{
	// 									$transaction->rollBack();
	// 									Yii::$app->getSession()->setFlash('error', "Failed to connect to MySQL: " . mysqli_connect_error());
	// 									return $this->render('create',[
	// 										'modelsStockDelivery' => $modelsStockDelivery,
	// 										'modelSalesOrder' => $modelSalesOrder,
	// 										'modelsSalesItem' => $modelsSalesItem,
	// 										'modelsDeliveredItem' => $modelsDeliveredItem,
	// 									]);
	// 								}
									
	// 								$so_id = 0;
	// 								$client_id = 0;
	// 								/// checking for present of customer detail on online client database
	// 								/// and if absent, insert client details, sales order, sales item
	// 								if ( empty($modelSalesOrder->online_client_id) ) {
	// 									$customerID = $modelSalesOrder->customer_id;
	// 									$customer = Customer::findOne(['id' => $customerID]);
										
	// 									$sql = "SELECT MAX(id) AS temp FROM client_details";
	// 									$result = $con->query($sql);
										
	// 									if ($result->num_rows > 0) {	
	// 										// output data of each row
	// 										while($row = $result->fetch_assoc()) {
	// 											$client_id = $row['temp'];
	// 										}
	// 									}
										
	// 									$client_id = $client_id + 1;
										
	// 									// Insert into client details
										
	// 									if ( ($customer->customer_phone) && ($customer->customer_email) ) {
	// 										$client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, phone, email, leikai, active_status, created_date) VALUES( "'.$client_id.'", "'.$customer->customer_name.'", "'.$customer->customer_phone.'", "'.$customer->customer_email.'", "'.$customer->customer_address.'", "A", "'.date("Y-m-d").'" )');
	// 									} else if ( ($customer->customer_phone) && empty($customer->customer_email) ) {
	// 										$client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, phone, leikai, active_status, created_date) VALUES( "'.$client_id.'", "'.$customer->customer_name.'", "'.$customer->customer_phone.'", "'.$customer->customer_address.'", "A", "'.date("Y-m-d").'" )');
	// 									} else if ( ($customer->customer_email) && empty($customer->customer_phone) ) {
	// 										$client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, email, leikai, active_status, created_date) VALUES( "'.$client_id.'", "'.$customer->customer_name.'", "'.$customer->customer_email.'", "'.$customer->customer_address.'", "A", "'.date("Y-m-d").'" )');
	// 									} else {
	// 										$client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, leikai, active_status, created_date) VALUES( "'.$client_id.'", "'.$customer->customer_name.'",  "'.$customer->customer_address.'", "A", "'.date("Y-m-d").'" )');
	// 									}
										
	// 									if( $client->execute() ) {
	// 										$customer->online_id = $client_id;
	// 										$customer->save();	
	// 									} else {
	// 										$transaction->rollBack();
	// 										Yii::$app->getSession()->setFlash('error',"sorry!failed to save data on online database");
	// 										return $this->render('create',[
	// 											'modelsStockDelivery' => $modelsStockDelivery,
	// 											'modelSalesOrder' => $modelSalesOrder,
	// 											'modelsSalesItem' => $modelsSalesItem,
	// 											'modelsDeliveredItem' => $modelsDeliveredItem,
	// 										]);
	// 									}		
										
	// 								} else {
	// 									$client_id = $modelSalesOrder->online_client_id;
	// 								}
									
	// 								// Get the max id from online sales order
	// 								$sql = "SELECT MAX(id) AS temp FROM sales_order";
	// 								$result = $con->query($sql);
										
	// 								if ($result->num_rows > 0) {
										
	// 									// output data of each row
	// 									while($row = $result->fetch_assoc()) {
	// 										$so_id = $row['temp'];
	// 									}
	// 								}
									
	// 								$so_id = $so_id + 1;
									
	// 								$salesOrderInvoice = Salesorderinvoice::findOne(['sales_order_id' => $id]);
	// 								$salesPayment = Salespayment::findOne(['sales_order_invoice_id' => $salesOrderInvoice->id]);
									
	// 								// Insert data into sales order
	// 								// offline sales_order id and no also added // author deepak 2022
	// 								$salesOrder = Yii::$app->db2->createCommand('INSERT INTO sales_order(id, client_id, date, status, payment_mode,reffer_by,total_amount,offline_sales_order_id,offline_sales_order_no) VALUES("'.$so_id.'",  "'.$client_id.'", "'.date('Y-m-d H:i:s').'", "Loading", "'.$salesPayment->sales_payment_mode.'","'.$modelSalesOrder->refer_by.'","'.$salesOrderInvoice->sales_order_invoice_amount.'","'.$modelSalesOrder->id.'","'.$modelSalesOrder->sales_order_no.'")');
									
									
	// 								if ( $salesOrder->execute() ) {
	// 									$items = SalesItem::findAll(['sales_order_id' => $modelSalesOrder->id]);
	// 									foreach ( $items as $item ) {
	// 										// Insert into sales order item
	// 										$amt= $item->sales_item_discount_price_with_tax*$item->sales_item_qty;
											
	// 										$salesItems = Yii::$app->db2->createCommand('INSERT INTO sales_item( sales_order_id, product_id,price,dis_price,quatity,amount, remark, status) VALUES("'.$so_id.'", "'.$item->item_id.'", "'.$item->sales_item_price_with_tax.'", "'.$item->sales_item_discount_price_with_tax.'", "'.$item->sales_item_qty.'", "'.$amt.'", "Sales Order From Offline", "A" )');
	// 										//$salesItems->execute();
	// 										if(!($salesItems->execute())) {
	// 											$transaction->rollBack();
	// 											Yii::$app->getSession()->setFlash('error',"sorry! failed to save data on online database");
	// 											return $this->render('create',[
	// 												'modelsStockDelivery' => $modelsStockDelivery,
	// 												'modelSalesOrder' => $modelSalesOrder,
	// 												'modelsSalesItem' => $modelsSalesItem,
	// 												'modelsDeliveredItem' => $modelsDeliveredItem,
	// 											]);
	// 										}
	// 									}
	// 								} else {
	// 									$transaction->rollBack();
	// 									Yii::$app->getSession()->setFlash('error',"sorry! failed to save data on online database");
	// 									return $this->render('create',[
	// 										'modelsStockDelivery' => $modelsStockDelivery,
	// 										'modelSalesOrder' => $modelSalesOrder,
	// 										'modelsSalesItem' => $modelsSalesItem,
	// 										'modelsDeliveredItem' => $modelsDeliveredItem,
	// 									]);
	// 								}	
	// 								mysqli_close($con);
	// 							} else {
	// 								$salesOnline = SalesOrderOnline::find()->where(['sales_order_no' => $modelSalesOrder->sales_order_no])->one();
	// 								if ( $salesOnline ) {
	// 									$sales = Yii::$app->db2->createCommand('UPDATE sales_order SET status = "Loading" WHERE id = "'.$salesOnline->id.'"');
	// 									$test = $sales->execute();
	// 								}
	// 							}
								
	// 						}

	// 						// point calculation
	// 						if ( $modelSalesOrder->online == 'Y' ) {
	// 							$salesOnline = SalesOrderOnline::find()->where(['sales_order_no' => $modelSalesOrder->sales_order_no])->one();
	// 							if ( $salesOnline ) {
	// 								if (strpos($modelSalesOrder->sales_order_no, 'SOWEB') !== false) {
	// 									// first check if reward point already generated for this sales order.
	// 									$exists = Yii::$app->db2->createCommand("SELECT id FROM reward_point WHERE sales_order_id=" . $salesOnline->id)->queryOne();
	// 									if($exists && isset($exists['id'])) {
	// 										// do nothing
	// 									} else {
	// 										// calculate point from salesItem total and insert into reward points here
	// 										// transport charge has been excluded from point calculation
	// 										$rew_setting = Yii::$app->db2->createCommand("SELECT percentage/100 AS percentage, validity FROM reward_point_settings")->queryOne();

	// 										$total_amt = $modelSalesOrder->sales_order_net_total - $modelSalesOrder->sales_order_transport_charge;
	// 										$point = floor($total_amt * $rew_setting['percentage']);
	// 										$valid_days = $rew_setting['validity'];
	// 										$start_date = date('Y-m-d');
	// 										$expire_date = date('Y-m-d', strtotime($start_date.'+'.$valid_days.'days'));
	// 										Yii::$app->db2->createCommand('INSERT INTO reward_point(client_id, sales_order_id, point, start_date, expire_date) VALUES ('.$salesOnline->client_id.', '.$salesOnline->id.', '.$point.', "'.$start_date.'", "'.$expire_date.'")')->execute();
	// 										// may send SMS here
	// 									}
	// 								}
	// 							}
	// 						}
							
	// 						////////////
							
	// 						//accounting part
	// 						$name = "Journal";
	// 						$entryType = Entrytypes::findOne(['label' => $name]);
	// 						$credit = "STORE";
	// 						$creditLedger = Ledgers::FindOne(['code' => $credit]);
	// 						$yo = "DLV";
	// 						$debitLedger = Ledgers::FindOne(['code' => $yo]);

	// 						//************************************accounting start here------------------------------
	// 						//$modelsEntries->getCreateEntries($entryType->id,$amount,$modelsStockDelivery->stock_delivery_remarks,$modelSalesOrder->sales_order_no,$creditLedger->id,$debitLedger->id);

	// 						//----------entries creation---------------------------------------------------------------

	// 						$modelsEntries->entrytype_id     = $entryType->id;
	// 						$modelsEntries->date             = date('Y-m-d');
	// 						$modelsEntries->dr_total         = $modelsEntries->cr_total = $amount;
	// 						$modelsEntries->narration        = $modelsStockDelivery->stock_delivery_remarks;
	// 						$modelsEntries->reference        = $modelSalesOrder->sales_order_no;
	// 						//------------------------
	// 						$max = Entries::find()->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])->one();
	// 						if ( $max == null ) {
	// 							$modelsEntries->number = 1;
	// 						} else {
	// 							$modelsEntries->number = $max->number + 1;
	// 						}

	// 						//---------------------------------end of entries--------------
	// 						//-------------------------------entries item----------------
	// 						if($flag = $modelsEntries->save(false)) {
	// 							$modelsEntryitemsCredit     = new Entryitems();
	// 							$modelsEntryitemsDebit      = new Entryitems();

	// 							$modelsEntryitemsCredit->entry_id     = $modelsEntries->id;
	// 							$modelsEntryitemsCredit->ledger_id    = $creditLedger->id;
	// 							$modelsEntryitemsCredit->amount       = $amount;
	// 							$modelsEntryitemsCredit->dc           = "C";
	// 							$modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
	// 							if($flag = $modelsEntryitemsCredit->save(false)) {
	// 								$modelsEntryitemsDebit->entry_id     = $modelsEntries->id;
	// 								$modelsEntryitemsDebit->ledger_id    = $debitLedger->id;
	// 								$modelsEntryitemsDebit->amount       = $amount;
	// 								$modelsEntryitemsDebit->dc           = "D";
	// 								$modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
	// 								if(!($flag = $modelsEntryitemsDebit->save(false))) {
	// 									Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
	// 									$transaction->rollBack();
	// 									return $this->render('create',[
	// 											'modelsStockDelivery' => $modelsStockDelivery,
	// 											'modelSalesOrder' => $modelSalesOrder,
	// 											'modelsSalesItem' => $modelsSalesItem,
	// 											'modelsDeliveredItem' =>   $modelsDeliveredItem,
	// 											]);
	// 								}
	// 							} else {
	// 								Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
	// 								$transaction->rollBack();
	// 								 return $this->render('create',[
	// 											'modelsStockDelivery' => $modelsStockDelivery,
	// 											'modelSalesOrder' => $modelSalesOrder,
	// 											'modelsSalesItem' => $modelsSalesItem,
	// 											'modelsDeliveredItem' =>   $modelsDeliveredItem,
	// 											]);
	// 							}
	// 						} else {
	// 							Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
	// 							$transaction->rollBack();
	// 							return $this->render('create',[
	// 											'modelsStockDelivery' => $modelsStockDelivery,
	// 											'modelSalesOrder' => $modelSalesOrder,
	// 											'modelsSalesItem' => $modelsSalesItem,
	// 											'modelsDeliveredItem' =>   $modelsDeliveredItem,
	// 											]);
	// 						}
	// 						//-----------------------end of entries item----------------------------------------------
	// 						//*********************************end of accounting-------------------------------------
	// 						if($flag && $modelSalesOrder->save(false)) {
	// 							// push to client ledger online (for Keithel app)
	// 							$online_client_id = $modelSalesOrder->online_client_id;
	// 							if ($online_client_id) {
	// 								// Check if ledger is to be pushed
	// 								$client = Customer::find()->asArray()->select('include_ledger')->where(['id' => $modelSalesOrder->customer_id])->one();
	// 								if ($client['include_ledger'] == '1') {
	// 									$this->actionUploadLedger($modelSalesOrder->id, $modelsStockDelivery->id);
	// 								}	// else ledger not going to be pushed as client's include_ledger is off
	// 							}

	// 						   $transaction->commit();
							   
	// 						   // stock_transfer if process by another branch
							   
	// 						   $user_branch=UserBranch::find()->where(['user_id'=>Yii::$app->user->identity->id])->one();
	// 						   //echo $user_branch->branch_id;
	// 						   //echo $modelSalesOrder->branch_id;
	// 						   //die();
	// 						   if($user_branch->branch_id!=$modelSalesOrder->branch_id && !Yii::$app->user->can('admin'))
	// 						   {
	// 							//echo $modelSalesOrder->branch_id;
	// 							//die();
	// 								$modelsStockDistribution = new StockDistribution();
	// 								$modelsStockDistribution->stock_transfer($id);
									
	// 						   }
							   
							   
	// 						   return $this->redirect(['view', 'id' => $modelsStockDelivery->id]);
	// 						}
	// 					}
	// 				} catch (Exception $e) {
	// 					$transaction->rollBack();
	// 				}
	// 			} else {
	// 				return $this->render('create',[
	// 				'modelsStockDelivery' => $modelsStockDelivery,
	// 				'modelSalesOrder' => $modelSalesOrder,
	// 				'modelsSalesItem' => $modelsSalesItem,
	// 				'modelsDeliveredItem' =>   $modelsDeliveredItem,
	// 				]);
	// 			}

	// 		} else {
	// 			return $this->render('create', [
	// 				'modelsStockDelivery' => $modelsStockDelivery,
	// 				'modelSalesOrder' => $modelSalesOrder,
	// 				'modelsSalesItem' => $modelsSalesItem,
	// 				'modelsDeliveredItem' => (empty($modelsDeliveredItem)) ? [new DeliveredItem] : $modelsDeliveredItem
	// 			]);
	// 		}
	// 	}
    // }


	public function actionCreate($id)
    {
		//$status = SalesOrder::findOne(['sales_order_id' => '$id']);
		
		$connected = @fsockopen("liandsons.com", 80); 
                                        //website, port  (try 80 or 443)
        if (!$connected){
            Yii::$app->getSession()->setFlash('error',"No Internet Connection");
            return $this->redirect(Yii::$app->request->referrer);
        }
        else
        {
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
				if(!$stock) {
					echo '<h1>Please create stock for item: '.$item_name->item_code.'</h1>'; die;
				}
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

						// Generate adjust_no
						$maxAdjust = StockDelivery::find()->max('adjust_no');

						if ($maxAdjust == null) {
							$modelsStockDelivery->adjust_no = 1;
						} else {
							$modelsStockDelivery->adjust_no = $maxAdjust + 1;
						}

						if ($flag = ($modelsStockDelivery->save(false))) {

							foreach ($modelsDeliveredItem as $i => $modelDeliveredItem)
							{
								if($modelDeliveredItem->alt_item_uom == NULL && $modelDeliveredItem->alt_item_qty == NULL)
								{
									$modelDeliveredItem->stock_delivery_id = $modelsStockDelivery->id;
									
									$modelStockItem = new Stock();
									$stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->count();
									$stockWarehouse = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->all();

									if($stockWarehouseCount > 0)
									{
										foreach($stockWarehouse as $stockwarehouse)
										{
											if($stockwarehouse->item_id == $modelDeliveredItem->item_id && $stockwarehouse->uom_id == $modelDeliveredItem->item_uom) {
												$stockwarehouse->quantity = $stockwarehouse->quantity - $modelDeliveredItem->item_qty;
												$stockwarehouse->last_transaction_type = 'DEL';
                                                $stockwarehouse->last_transaction_id = $modelsStockDelivery->id;
                                                $stockwarehouse->last_transaction_item_id = $modelDeliveredItem->id;
                                                $stockwarehouse->last_transaction_status = 'ACT';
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
								}
								elseif($modelDeliveredItem->alt_item_uom != NULL && $modelDeliveredItem->alt_item_qty != NULL)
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
												$stockwarehouse->last_transaction_type = 'DEL';
                                                $stockwarehouse->last_transaction_id = $modelsStockDelivery->id;
                                                $stockwarehouse->last_transaction_item_id = $modelDeliveredItem->id;
                                                $stockwarehouse->last_transaction_status = 'ACT';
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
								
								// Set required item_price before save
								$modelDeliveredItem->item_price = isset($costOfEachItem[$i])
									? $costOfEachItem[$i]
									: 0;
								
								if ( !($flag = $modelDeliveredItem->save(false)) ) {
									$transaction->rollBack();
									break;
								}

								// varaible used during the accounting
								$amount = $amount + ($costOfEachItem[$i] * $modelDeliveredItem->item_qty);
							}
							
							
						}
						if ($flag) {
							/////////////////////////////////////////
							if ( $modelsStockDelivery->delivery_truck_no == 'Y' ) {
								if ( $modelSalesOrder->online != 'Y' ) {
									// config => host name, user name, password, database name
									$con = mysqli_connect("liandsons.com","root","listeel","marketing_app");
									$flag = false;
									if ( !($con) ) {
										$transaction->rollBack();
										Yii::$app->getSession()->setFlash('error',"Connection Failed. Please Check Your Internet Connection");
										return $this->render('create',[
											'modelsStockDelivery' => $modelsStockDelivery,
											'modelSalesOrder' => $modelSalesOrder,
											'modelsSalesItem' => $modelsSalesItem,
											'modelsDeliveredItem' => $modelsDeliveredItem,
										]);
									}
									// Check connection
									if (mysqli_connect_errno())
									{
										$transaction->rollBack();
										Yii::$app->getSession()->setFlash('error', "Failed to connect to MySQL: " . mysqli_connect_error());
										return $this->render('create',[
											'modelsStockDelivery' => $modelsStockDelivery,
											'modelSalesOrder' => $modelSalesOrder,
											'modelsSalesItem' => $modelsSalesItem,
											'modelsDeliveredItem' => $modelsDeliveredItem,
										]);
									}
									
									$so_id = 0;
									$client_id = 0;
									/// checking for present of customer detail on online client database
									/// and if absent, insert client details, sales order, sales item
									if ( empty($modelSalesOrder->online_client_id) ) {
										$customerID = $modelSalesOrder->customer_id;
										$customer = Customer::findOne(['id' => $customerID]);
										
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
											$client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, phone, email, leikai, active_status, created_date) VALUES( "'.$client_id.'", "'.$customer->customer_name.'", "'.$customer->customer_phone.'", "'.$customer->customer_email.'", "'.$customer->customer_address.'", "A", "'.date("Y-m-d").'" )');
										} else if ( ($customer->customer_phone) && empty($customer->customer_email) ) {
											$client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, phone, leikai, active_status, created_date) VALUES( "'.$client_id.'", "'.$customer->customer_name.'", "'.$customer->customer_phone.'", "'.$customer->customer_address.'", "A", "'.date("Y-m-d").'" )');
										} else if ( ($customer->customer_email) && empty($customer->customer_phone) ) {
											$client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, email, leikai, active_status, created_date) VALUES( "'.$client_id.'", "'.$customer->customer_name.'", "'.$customer->customer_email.'", "'.$customer->customer_address.'", "A", "'.date("Y-m-d").'" )');
										} else {
											$client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, leikai, active_status, created_date) VALUES( "'.$client_id.'", "'.$customer->customer_name.'",  "'.$customer->customer_address.'", "A", "'.date("Y-m-d").'" )');
										}
										
										if( $client->execute() ) {
											$customer->online_id = $client_id;
											$customer->save();	
										} else {
											$transaction->rollBack();
											Yii::$app->getSession()->setFlash('error',"sorry!failed to save data on online database");
											return $this->render('create',[
												'modelsStockDelivery' => $modelsStockDelivery,
												'modelSalesOrder' => $modelSalesOrder,
												'modelsSalesItem' => $modelsSalesItem,
												'modelsDeliveredItem' => $modelsDeliveredItem,
											]);
										}		
										
									} else {
										$client_id = $modelSalesOrder->online_client_id;
									}
									
									// Get the max id from online sales order
									$sql = "SELECT MAX(id) AS temp FROM sales_order";
									$result = $con->query($sql);
										
									if ($result->num_rows > 0) {
										
										// output data of each row
										while($row = $result->fetch_assoc()) {
											$so_id = $row['temp'];
										}
									}
									
									$so_id = $so_id + 1;
									
									$salesOrderInvoice = Salesorderinvoice::findOne(['sales_order_id' => $id]);
									$salesPayment = Salespayment::findOne(['sales_order_invoice_id' => $salesOrderInvoice->id]);
									
									// Insert data into sales order
									// offline sales_order id and no also added // author deepak 2022
									//$salesOrder = Yii::$app->db2->createCommand('INSERT INTO sales_order(id, client_id, date, status, payment_mode,reffer_by,total_amount,offline_sales_order_id,offline_sales_order_no) VALUES("'.$so_id.'",  "'.$client_id.'", "'.date('Y-m-d H:i:s').'", "Loading", "'.$salesPayment->sales_payment_mode.'","'.$modelSalesOrder->refer_by.'","'.$salesOrderInvoice->sales_order_invoice_amount.'","'.$modelSalesOrder->id.'","'.$modelSalesOrder->sales_order_no.'")');
									
									$salesOrder = Yii::$app->db2->createCommand('
														INSERT INTO sales_order
														(
															client_id,
															date,
															status,
															payment_mode,
															reffer_by,
															total_amount,
															cash_discount,
															cash_back,
															quantity_discount,
															offline_sales_order_id,
															offline_sales_order_no
														)
														VALUES
														(
															"'.$client_id.'",
															"'.date('Y-m-d H:i:s').'",
															"Loading",
															"'.$salesPayment->sales_payment_mode.'",
															"'.$modelSalesOrder->refer_by.'",
															"'.$salesOrderInvoice->sales_order_invoice_amount.'",
															"0",
															"0",
															"0",
															"'.$modelSalesOrder->id.'",
															"'.$modelSalesOrder->sales_order_no.'"
														)
													');

											if ($salesOrder->execute()) {

											    $so_id = Yii::$app->db2->getLastInsertID();

												$items = SalesItem::findAll([
													'sales_order_id' => $modelSalesOrder->id
												]);

												foreach ($items as $item) {

													$amt = $item->sales_item_discount_price_with_tax
														* $item->sales_item_qty;

													$salesItems = Yii::$app->db2->createCommand('
														INSERT INTO sales_item
														(
															sales_order_id,
															product_id,
															price,
															dis_price,
															quatity,
															amount,
															quantity_discount,
															remark,
															status
														)
														VALUES
														(
															"'.$so_id.'",
															"'.$item->item_id.'",
															"'.$item->sales_item_price_with_tax.'",
															"'.$item->sales_item_discount_price_with_tax.'",
															"'.$item->sales_item_qty.'",
															"'.$amt.'",
															"0",
															"Sales Order From Offline",
															"A"
														)
													');

													if (!($salesItems->execute())) {

														$transaction->rollBack();

														Yii::$app->getSession()->setFlash(
															'error',
															"sorry! failed to save data on online database"
														);

														return $this->render('create',[
															'modelsStockDelivery' => $modelsStockDelivery,
															'modelSalesOrder' => $modelSalesOrder,
															'modelsSalesItem' => $modelsSalesItem,
															'modelsDeliveredItem' => $modelsDeliveredItem,
														]);
													}
												}

											} else {

												$transaction->rollBack();

												Yii::$app->getSession()->setFlash(
													'error',
													"sorry! failed to save data on online database"
												);

												return $this->render('create',[
													'modelsStockDelivery' => $modelsStockDelivery,
													'modelSalesOrder' => $modelSalesOrder,
													'modelsSalesItem' => $modelsSalesItem,
													'modelsDeliveredItem' => $modelsDeliveredItem,
												]);
											}	
									mysqli_close($con);
								} else {
									$salesOnline = SalesOrderOnline::find()->where(['sales_order_no' => $modelSalesOrder->sales_order_no])->one();
									if ( $salesOnline ) {
										$sales = Yii::$app->db2->createCommand('UPDATE sales_order SET status = "Loading" WHERE id = "'.$salesOnline->id.'"');
										$test = $sales->execute();
									}
								}
								
							}

							// point calculation
							if ( $modelSalesOrder->online == 'Y' ) {
								$salesOnline = SalesOrderOnline::find()->where(['sales_order_no' => $modelSalesOrder->sales_order_no])->one();
								if ( $salesOnline ) {
									if (strpos($modelSalesOrder->sales_order_no, 'SOWEB') !== false) {
										// first check if reward point already generated for this sales order.
										$exists = Yii::$app->db2->createCommand("SELECT id FROM reward_point WHERE sales_order_id=" . $salesOnline->id)->queryOne();
										if($exists && isset($exists['id'])) {
											// do nothing
										} else {
											// calculate point from salesItem total and insert into reward points here
											// transport charge has been excluded from point calculation
											$rew_setting = Yii::$app->db2->createCommand("SELECT percentage/100 AS percentage, validity FROM reward_point_settings")->queryOne();

											$total_amt = $modelSalesOrder->sales_order_net_total - $modelSalesOrder->sales_order_transport_charge;
											$point = floor($total_amt * $rew_setting['percentage']);
											$valid_days = $rew_setting['validity'];
											$start_date = date('Y-m-d');
											$expire_date = date('Y-m-d', strtotime($start_date.'+'.$valid_days.'days'));
											Yii::$app->db2->createCommand('INSERT INTO reward_point(client_id, sales_order_id, point, start_date, expire_date) VALUES ('.$salesOnline->client_id.', '.$salesOnline->id.', '.$point.', "'.$start_date.'", "'.$expire_date.'")')->execute();
											// may send SMS here
										}
									}
								}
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
								// push to client ledger online (for Keithel app)
								// $online_client_id = $modelSalesOrder->online_client_id;
								// if ($online_client_id) {
								// 	// Check if ledger is to be pushed
								// 	$client = Customer::find()->asArray()->select('include_ledger')->where(['id' => $modelSalesOrder->customer_id])->one();
								// 	if ($client['include_ledger'] == '1') {
								// 		$this->actionUploadLedger($modelSalesOrder->id, $modelsStockDelivery->id);
								// 	}	// else ledger not going to be pushed as client's include_ledger is off
								// }

								$online_client_id = $modelSalesOrder->online_client_id;

								if ($online_client_id) {
									$customerTable = Customer::tableName();

									$hasIncludeLedger = Yii::$app->db->schema
										->getTableSchema($customerTable)
										->getColumn('include_ledger');

									if ($hasIncludeLedger) {
										$client = Customer::find()
											->asArray()
											->select('include_ledger')
											->where(['id' => $modelSalesOrder->customer_id])
											->one();

										if ($client && $client['include_ledger'] == '1') {
											$this->actionUploadLedger($modelSalesOrder->id, $modelsStockDelivery->id);
										}
									}
								}

							   $transaction->commit();
							   
							   // stock_transfer if process by another branch
							   
							   $user_branch=UserBranch::find()->where(['user_id'=>Yii::$app->user->identity->id])->one();
							   //echo $user_branch->branch_id;
							   //echo $modelSalesOrder->branch_id;
							   //die();
							   if($user_branch->branch_id!=$modelSalesOrder->branch_id && !Yii::$app->user->can('admin'))
							   {
								//echo $modelSalesOrder->branch_id;
								//die();
									$modelsStockDistribution = new StockDistribution();
									$modelsStockDistribution->stock_transfer($id);
									
							   }
							   
							   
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
						if($modelDeliveredItem->alt_item_uom == NULL && $modelDeliveredItem->alt_item_qty == NULL)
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
     									$stockwarehouse->last_transaction_type = 'DEL';
                                        $stockwarehouse->last_transaction_id = $modelsStockDelivery->id;
                                        $stockwarehouse->last_transaction_item_id = $modelDeliveredItem->id;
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
                            }
                        //-----------------------end of redoing-------------------------------------------------
            		   //----------------------updating stock item(alt)----------------------------------------
					}elseif($modelDeliveredItem->alt_item_uom != NULL && $modelDeliveredItem->alt_item_qty != NULL)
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
                                            $stockwarehouse->last_transaction_type = 'DEL';
	                                        $stockwarehouse->last_transaction_id = $modelsStockDelivery->id;
	                                        $stockwarehouse->last_transaction_item_id = $modelDeliveredItem->id;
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
	
	
	
	public function actionStockaccount()
	{
		
		$model = new \app\modules\sales\models\Salesorder();
		$model->start_date=date('Y-m-d');
		$model->end_date=date('Y-m-d');
		if(Yii::$app->request->post('search')=='search')
        {
        	$model->load(Yii::$app->request->post());
        	$entries = Entryitems::find()->joinWith('entry')->where('entries.reference IN (select sales_order_no from sales_order where created_date between "'.$model->start_date.'" and "'.$model->end_date.'")and entryitems.entry_id = entries.id and entryitems.ledger_id in (30,14)');//->all();
			//echo "<pre>";print_r($entries);die();
	        $dataProvider = new ActiveDataProvider([
	                'query' => $entries,
	                'pagination' => false,
	                ]);
			return $this->render('stock_account', [
					'dataProvider' => $dataProvider,
					'model'=>$model,
				]);

			//die();
		}
		else if(Yii::$app->request->post('update')=='update')
		{
			
			$model->load(Yii::$app->request->post());
			$salesorders=Salesorder::find()->where('created_date between "'.$model->start_date.'" and "'.$model->end_date.'" ')->all();

			//echo "<pre>";print_r($salesorders);die();
			foreach ($salesorders as $key => $salesorder) 
			{
				# code...
				$stock_deliveries = StockDelivery::find()->where(['sales_order_id'=>$salesorder->id])->all();
				//echo "<pre>";print_r($stock_deliveries);die();
				$amount=0;
				foreach ($stock_deliveries as $key => $stock_delivery) 
				{

					$delivery_items= DeliveredItem::find()->where(['stock_delivery_id'=>$stock_delivery->id])->all();
					//echo "<pre>";print_r($delivery_items);die();
					foreach ($delivery_items as $key => $delivery_item) 
					{
						$default=Itemuom::findOne(['item_id'=>$delivery_item->item_id,'uom_id'=>$delivery_item->item_uom]);
						//echo "<pre>";print_r($delivery_item);die();
						$sales_item= Salesitem::find()->where(['sales_order_id'=>$stock_delivery->sales_order_id,'item_id'=>$delivery_item->item_id])->one();
						$delivery_amt=$sales_item->sales_item_cost_price*$delivery_item->item_qty;
						$amount=$amount+$delivery_amt;
	                   

					}
					
				}

				$entries = Entries::find()->joinWith('entryitems')->where('reference="'.$salesorder->sales_order_no.'" and entries.id = entryitems.entry_id and entryitems.ledger_id in (30,14)')->all();
				//echo "<pre>";print_r($entries);die();
				foreach ($entries as $key => $entry) 
				{
					if($key==0)
					{
						//$entry_items=Entryitems::find()->where(['entry_id'=>$entry->id])->all();

						$entry->dr_total=$entry->cr_total=$amount;
						if($entry->save())
						{
							$entry_items=Entryitems::find()->where(['entry_id'=>$entry->id])->all();
							foreach ($entry_items as $i => $entry_item) 
							{
								$entry_item->amount=$amount;
								$entry_item->save();
							}
						
						}
					}
					else
					{
						$entry->dr_total=$entry->cr_total=0;
						if($entry->save())
						{
							$entry_items=Entryitems::find()->where(['entry_id'=>$entry->id])->all();
							foreach ($entry_items as $i => $entry_item) 
							{
								$entry_item->amount=0;
								$entry_item->save();
							}
						
						}
					}
					
				}
			}

            Yii::$app->session->setFlash('success',"Updated Successfully");
		}
		$entries = Entryitems::find()->joinWith('entry')->orderby(['entries.reference'=>SORT_ASC])->where('entries.reference IN (select sales_order_no from sales_order where created_date between "'.$model->start_date.'" and "'.$model->end_date.'")and entryitems.entry_id = entries.id and entryitems.ledger_id in (30,14)');//->all();
		//echo "<pre>";print_r($entries);die();
        $dataProvider = new ActiveDataProvider([
                'query' => $entries,
                'pagination' => false,
                ]);
		return $this->render('stock_account', [
					'dataProvider' => $dataProvider,
					'model'=>$model,
				]);

	}

	public function actionManualUploadLedger($id) {
		$sales_order = SalesOrder::find()
		->select('sales_order.id AS id, sales_order_no, customer_id, online_client_id, include_ledger')
		->leftJoin('customer', 'customer.id = customer_id')
		->where(['sales_order.id' => $id])
		->asArray()->one();

		if (!$sales_order['online_client_id']) {
			return '<h4>Client does not exist in online database.</h4>';
		}

		$sales_order_no = $sales_order['sales_order_no'];

		// is credit uploaded
		$credit_uploaded = Yii::$app->db2->createCommand("SELECT id FROM client_ledger WHERE offline_sales_order_no = '$sales_order_no' AND is_active = '1'")->queryOne();

		$stock_deliveries = StockDelivery::find()
		->select('id')
		->where(['sales_order_id' => $id])
		->asArray()->all();

		$debit_uploaded = false;

		$stock_delivery_data = [];
		foreach ($stock_deliveries as $stock_delivery) {
			$debit_uploaded = Yii::$app->db2->createCommand("SELECT id FROM client_ledger WHERE offline_stock_delivery_id = " . $stock_delivery['id'])->queryOne();

			$stock_delivery_items = DeliveredItem::find()
			->select('item_code, item_id, item_qty, uom_code')
			->leftJoin('uom', 'uom.id = item_uom')
			->leftJoin('item', 'item.id = item_id')
			->where(['stock_delivery_id' => $stock_delivery['id']])
			->asArray()->all();

			$stock_delivery_data[$stock_delivery['id']]['debit_uploaded'] = $debit_uploaded;

			foreach ($stock_delivery_items as &$stock_delivery_item) {
				$stock_delivery_data[$stock_delivery['id']]['items'][] = $stock_delivery_item;
			}
		}

		return $this->renderAjax('manual-upload-ledger', [
			'sales_order' => $sales_order,
			'credit_uploaded' => $credit_uploaded,
			'stock_delivery_data' => $stock_delivery_data,
		]);
	}

	public function actionUploadLedger($sales_order_id, $stock_delivery_id) {
		$sales_order = SalesOrder::find()
		->select('sales_order.id AS id, sales_order_no, online_client_id, created_date')
		->leftJoin('customer', 'customer.id = customer_id')
		->where(['sales_order.id' => $sales_order_id])
		->asArray()->one();

		$sales_order_no = $sales_order['sales_order_no'];
		$online_client_id = $sales_order['online_client_id'];
		$username = Yii::$app->user->identity->username;
		$transaction_date = $sales_order['created_date'] ? date('Y-m-d', strtotime($sales_order['created_date'])) : date('Y-m-d');

		// credit not to be uploaded. to be entered manually.
		// $credit_ledger = Yii::$app->db2->createCommand("SELECT id FROM client_ledger WHERE is_active = '1' AND offline_sales_order_no = '$sales_order_no'")->queryOne();

		// $modelsSalesItem = SalesItem::find()->where(['sales_order_id' => $sales_order_id])->all();

		// if (!$credit_ledger) {
		// 	// push credit ledger
		// 	foreach ($modelsSalesItem as $item) {
		// 		$product_id = $item->item_id;
		// 		$credit = $item->sales_item_qty;

		// 		$inserted = Yii::$app->db2->createCommand("INSERT INTO client_ledger (client_details_id, product_id, credit, transaction_date, entry_by_offline_user_name, remark, offline_sales_order_no) VALUES ($online_client_id, $product_id, $credit, '$transaction_date', '$username', 'Credit for Sales order no.: $sales_order_no', '$sales_order_no')")->execute();

		// 		if (!$inserted) return false;
		// 	}
		// }	// else credit already pushed

		$stock_delivery = StockDelivery::find()->asArray()->select('stock_delivery_updated_on')->where(['id' =>$stock_delivery_id])->one();

		$modelsDeliveredItem = DeliveredItem::find()
		->where(['stock_delivery_id' => $stock_delivery_id])
		->all();

		$transaction_date = $stock_delivery['stock_delivery_updated_on'] ? date('Y-m-d', strtotime($stock_delivery['stock_delivery_updated_on'])) : date('Y-m-d');

		foreach ($modelsDeliveredItem as $item) {
			$product_id = $item->item_id;
			$debit = $item->item_qty;
			$delivered_item_id = $item->id;

			$inserted = Yii::$app->db2->createCommand("INSERT INTO client_ledger (client_details_id, product_id, debit, transaction_date, entry_by_offline_user_name, remark, offline_sales_order_no, offline_stock_delivery_id, offline_delivered_item_id) VALUES ($online_client_id, $product_id, $debit, '$transaction_date', '$username', 'Debit for Sales order no.: $sales_order_no', '$sales_order_no', '$stock_delivery_id', '$delivered_item_id')")->execute();

			if (!$inserted) return false;
		}

		return true;
	}
	
	

}
