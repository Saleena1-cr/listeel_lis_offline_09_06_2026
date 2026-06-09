<?php

namespace app\modules\sales\controllers;

use Yii;
use app\modules\sales\models\SalesOrderOnline;
use app\modules\sales\models\SalesOrderOnlineSearch;
use app\modules\sales\models\SalesItemOnline;
use app\modules\sales\models\SalesItemOnlineTemp;

use app\modules\sales\models\Salesorder;
//use app\modules\sales\models\Item;
use app\modules\sales\models\Uom;
use app\modules\sales\models\Item;
use app\modules\sales\models\Itemuom;
use app\modules\sales\models\Itemtype;
use app\modules\sales\models\Salesitem;
use app\modules\sales\models\Salesitemtemp;
use app\modules\sales\models\Salesitemtax;
use app\modules\sales\models\Salesorderinvoice;
use app\modules\sales\models\Salespayment;
use app\modules\sales\models\Counter;
use app\modules\sales\models\Counterupdate;
use app\modules\sales\models\Itemtax;
use app\modules\sales\models\Model;
use app\modules\sales\models\Stock;
use app\modules\sales\models\Financialyear;
use app\modules\sales\models\Counterdailly;
use app\modules\sales\models\Reserveditem;
use app\modules\sales\models\Paymentoption;

use app\modules\sales\models\Entries;
use app\modules\sales\models\Entryitems;
use app\modules\sales\models\Entrytypes;
use app\modules\setup\models\Ledgers;
use app\modules\setup\models\Branch;
use app\modules\setup\models\Truck;
use app\modules\setup\models\TruckAssign;
use app\modules\setup\models\OnlineStatus;
//use app\modules\stockDelivery\models\StockDelivery;

use app\modules\setup\models\Groups;

use app\modules\setup\models\Customer;
use app\modules\setup\models\Customertype;

use app\modules\sales\controllers\SalesorderController;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use yii\helpers\ArrayHelper;
use Exception;

/**
 * SalesOrderOnlineController implements the CRUD actions for SalesOrderOnline model.
 */
class SalesOrderOnlineController extends Controller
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
     * Lists all SalesOrderOnline models.
     * @return mixed
     */
    public function actionIndex()
    {
		$this->Online();
		//SalesorderController::actionOnline();
        $searchModel = new SalesOrderOnlineSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
	
	public function actionIndexCount()
    {
		/* $count = SalesOrderOnline::find()->select('COUNT(id)')->all();
		echo $count->id; */
		
		/* $connection=Yii::app()->db;
		$sql="SELECT COUNT(*) FROM sales_order_online";
		$command=$connection->createCommand();
		$command->text=$sql;
		//$command->bindParam(':uid',$userid, PDO::PARAM_INT);
		$command->execute(); */
		$client = Yii::$app->db->createCommand('SELECT COUNT(*) FROM sales_order_online');
		$test = $client->queryAll();
		var_dump($test);
	}

    // /**
    //  * Displays a single SalesOrderOnline model.
    //  * @param integer $id
    //  * @return mixed
    //  */
    // public function actionView($id)
    // {
	// 	$model = SalesOrderOnline::findOne($id);
	// 	 //$model = $this->findModel($id);
	// 	$salesItemDetail = SalesItemOnline::find()->where(['sales_order_id' => $id])->all();
	// 	$salesItemCount = SalesItemOnline::find()->where(['sales_order_id' => $id])->count();
		
	// 	$salesorder = new Salesorder();
	// 	$salesorder->reward_point_discount = $model->reward_point_discount;
    //     //$salesorder->status = $status;
    //     $salesitem = [new SalesItemOnlineTemp];
	// 	$salesitem = SalesItemOnlineTemp::find()->where(['sales_order_id' => $id])->all();
		
	// 	foreach ( $salesitem as $sales ) {
	// 		$sales->item_id = $sales->product_id;
	// 		$sales->item_name = $sales->product_id;
	// 		$sales->sales_item_qty = $sales->quantity;
	// 		$sales->sales_item_discount_price_with_tax = $sales->dis_price;
	// 	}
		
	// 	$role = '';
	// 	$roles = Yii::$app->authManager->getRolesByUser(Yii::$app->user->getId());
	// 	foreach ( $roles as $data ) {
	// 		if ( $data->name == 'admin' ) {
	// 			$role = $data->name;
	// 			break;
	// 		} 
	// 	}
		
	// 	if ( isset($_GET['status']) ) {
	// 		$branch_id = $_GET['status'];
	// 		foreach ( $salesitem as $sales ) {
	// 			$product_id = $sales->product_id;
	// 			$item = Item::findOne(['id' => $product_id]);
	// 			$uom_id = $item->item_def_uom;
	// 			$uom = Uom::findOne(['id' => $uom_id ]);
	// 			if( $uom_id == 0 || $uom_id == "0" ) {
	// 				$uom_id = $item->item_def_uom;
	// 			}
	// 			if($itemuom = Itemuom::findOne(['item_id' =>$product_id, 'uom_id'=> $uom_id])) {
	// 				$sales_price = $itemuom->item_sales_price;
	// 			} else {
	// 				$sales_price = 0;
	// 			}
	// 			$tax = $this->getTax($product_id);
	// 			$stock = $this->getStock($product_id,$uom_id,$branch_id);
	// 			$reserve = $this->getReserve($product_id,$uom_id,$branch_id);
	// 			//$temp=array($sales_price,$tax,$stock,$reserve);
				
	// 			$sales->sales_item_uom = $uom->id;
	// 			$sales->sales_uom = $uom->id;
	// 			$sales->stock = $stock;
	// 			$sales->reserve = $reserve;
	// 			$sales->sales_item_price_with_tax = $sales_price;
	// 			//sales_item_discount_price_with_tax
	// 		}
	// 	}

    //     $salesorderinvoice = new Salesorderinvoice();
    //     $salespayment = new Salespayment();
    //     $counter_order = new Counter();
    //     $counter_item = new Counter();
    //     $counter_payment = new Counter();
    //     $counter_invoice = new Counter();
		
	// 	$payment = Paymentoption::findOne(['id' => $model->payment_mode]);
	// 	if ($payment ) {
	// 		$salespayment->sales_payment_mode = $payment->id;
	// 	}
		
		
	// 	$maxF = FinancialYear::find()
    //             ->where(['id' => FinancialYear::find()->max('id')])
    //             ->one();
    //     // assigning value to the variable of purchase order
    //     $salesorder->financial_year_id = $maxF->id;
		
	// 	if ($salesorder->load(Yii::$app->request->post())) {
	// 		// return;
	// 		$status = OnlineStatus::findOne(['status_name' => 'Order Placed']);
	// 		$model->status = "Order Placed";
			
	// 		$salespayment->load(Yii::$app->request->post());

	// 		$salesitem = Model::createMultiple(SalesItemOnlineTemp::classname());
	// 		Model::loadMultiple($salesitem, Yii::$app->request->post());
	// 		$valid = $salesorder->validate();
	// 		$valid = Model::validateMultiple($salesitem) && $valid;
	// 		//echo "<pre>";print_r($salesorder);die();
    //             //$valid = $salesitem->validate() && $valid;
    //         if ($valid)
    //         {
    //             $transaction = \Yii::$app->db->beginTransaction();
	// 			try
	// 			{
	// 				//start for salesorder....
					
	// 				$counter_order = Counter::findOne("sales_order");
	// 				$counter_order->value = $counter_order->value + 1;
					
	// 				$counter_invoice = Counter::findOne("invoice_counter");
	// 				$counter_invoice->value = $counter_invoice->value+1;
	// 				$inv = $counter_invoice->value;
	// 				if ( $inv < 10 ) {
	// 					$inv = '00000'.$inv;
	// 				} else if ( $inv < 100 ) {
	// 					$inv = '0000'.$inv;
	// 				} else if ( $inv < 1000 ) {
	// 					$inv = '000'.$inv;
	// 				} else if ( $inv < 10000 ) {
	// 					$inv = '00'.$inv;
	// 				} else if ( $inv < 10000 ) {
	// 					$inv = '0'.$inv;
	// 				}
					
	// 				$counter_invoice->save(false);
	// 				$year =  substr($maxF->financial_year_start_date, 2, 2);
	// 				$salesorder->invoice = 'L'.$year.'INV'.$inv;
					
	// 				$counter_order->save(false);
	// 				$salesorder->id = $counter_order->value;
	// 				$today=date('Y-m-d');
	// 				//-----------------------------------------------------
	// 				$branch = Branch::findOne(['id' => $salesorder->branch_id]);
					
	// 				//---------------------------------------------------
	// 				$counter_order_no = Counterdailly::findOne("sales_online");
	// 				if($counter_order_no == null) {
	// 					$counter_order_no = new Counterdailly();
	// 					$counter_order_no->field_name = "sales_order_no_".$code;
	// 					if(!($flag = $counter_order_no->save(false))) {
	// 						Yii::$app->getSession()->setFlash('error','error in saving counter');
	// 						//$transaction->rollBack();
	// 						return $this->render('view', [
	// 							'model' => $model,
	// 							'salesItem' => $salesItem,
	// 							'salesorder' => $salesorder,
	// 						]);
	// 					}
	// 				}
	// 				if($counter_order_no->day==$today) {
	// 					$counter_order_no->value = $counter_order_no->value+1;
	// 				} else {
	// 					$counter_order_no->value = 1;
	// 					$counter_order_no->day = $today;
	// 				}
	// 				$salesorder->online_client_id = $model->client_id;
	// 				$salesorder->online = 'Y';
					
	// 				$salesorder->sales_order_no = "SOWEB".date('ymd').$counter_order_no->value;
	// 				$counter_order_no->save(false);
					
	// 				$salesorder->sales_order_status = 'NEW';
	// 				$salesorder->sales_order_updated_by = Yii::$app->user->identity->username;
	// 				$salesorder->sales_order_updated_on = date('Y-m-d H:i:s');
	// 				$salesorder->created_date = date('Y-m-d');
	// 				$salesorder->sales_order_update_ops = "CRT";

	// 				$salesorder->delivery_date = $model->delivery_date;

	// 				$model->sales_order_no = $salesorder->sales_order_no;
	// 				// check for duplicate
	// 				if(Salesorder::find()->where(['sales_order_no'=>$model->sales_order_no])->exists()) {
	// 					$transaction->rollback();
	// 					Yii::$app->session->setFlash('danger', 'Tried to create duplicate Sales Order No. Please try again.');
	// 					return $this->redirect(Yii::$app->request->referrer);
	// 				}
	// 				$model->save(false);
	// 				if(!($flag = ($salesorder->save(false) && $counter_order->save(false))))
	// 				{
						
						
	// 					/* $sales = Yii::$app->db2->createCommand()->update('sales_order', [
	// 						'status' => $salesorder->sales_order_status,
	// 					], 'id =:id', [':id' => $model->id]); */
						
	// 					Yii::$app->getSession()->setFlash('error','error in saving counter');
	// 					$transaction->rollBack();
	// 					return $this->render('create', [
	// 						'salesorder' => $salesorder,
	// 						'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
	// 						'salesorderinvoice' => $salesorderinvoice,
	// 						'salespayment' => $salespayment,
	// 					]);
	// 				} 
					
	// 				if ( $flag ) {
	// 					$sales = Yii::$app->db2->createCommand('UPDATE sales_order SET status = "Order Placed" WHERE id = "'.$model->id.'"');
	// 					$test = $sales->execute();
	// 				}
	// 				//End for salesorder....
	// 				if($salesorder->sales_order_transport_charge=="" || $salesorder->sales_order_transport_charge==NULL){
	// 					$salesorder->sales_order_transport_charge = 0;
	// 				}
	// 				$total_discount_price_without_tax = 0;
	// 				$total_discount_price_with_tax = 0;
	// 				$total_sales_item_price_with_tax = 0;

	// 				foreach ($salesitem as $item)
	// 				{
	// 					//start for salesitem....
	// 					$counter_item=Counter::findOne("sales_item");
	// 					$counter_item->value = $counter_item->value+1;
						
	// 					$salesModel = new Salesitem();
						
	// 					$salesModel->id = $counter_item->value;
	// 					$salesModel->sales_order_id = $salesorder->id;
						
	// 					///////////////////////////////////////////
						
	// 					$salesModel->item_id = $item->item_id;
	// 					$salesModel->sales_item_uom = $item->sales_item_uom;
	// 					$salesModel->sales_item_qty_requested = $item->sales_item_qty;
	// 					$salesModel->sales_item_qty = $item->sales_item_qty;
						
	// 					///////////////////////////////////////////
						
	// 					$default = Itemuom::findOne(['item_id'=>$item->item_id,'uom_id'=>$item->sales_item_uom]);
	// 					/*echo "<pre>";
	// 		print_r($default);
	// 		die();*/
	// 					//$price=$this->get_salesprice_tax($item->item_id,$item->sales_item_uom);
	// 					$itemdetail=Item::findOne($item->item_id);

	// 					// for GST
	// 					if(!$default->real_sales_price) {
    //                         $transaction->rollback();
    //                         Yii::$app->session->setFlash('warning', 'Please set <b>REAL SALES PRICE</b> for item: '.$itemdetail->item_code);
    //                         return $this->redirect(Yii::$app->request->referrer);
    //                     }
    //                     $salesModel->real_sales_price = $default->real_sales_price;
						
	// 					//$salesModel->sales_item_price_with_tax = $default->item_sales_price;
	// 					$salesModel->sales_item_price_with_tax = $item->sales_item_price_with_tax;
						
	// 					//for accounting transaction
	// 					$total_sales_item_price_with_tax = $total_sales_item_price_with_tax + ($item->sales_item_price_with_tax * $item->sales_item_qty);
						
	// 					if($item->sales_item_discount_price_with_tax=="" || $item->sales_item_discount_price_with_tax == NULL)
	// 					{
	// 						//$salesModel->sales_item_discount_price_with_tax = $item->sales_item_price_with_tax;
	// 						$salesModel->sales_item_discount_price_with_tax = $item->sales_item_discount_price_with_tax;
	// 					}   
						
	// 					//////////////////
	// 					$salesModel->sales_item_discount_price_with_tax = $item->sales_item_discount_price_with_tax;
	// 					////////////
						
	// 					$salesModel->sales_item_discount_price = $this->get_salesprice_by_totalprice_itemtype($item->sales_item_discount_price_with_tax,$itemdetail->item_type_id);
						
	// 					//for accounting transaction
	// 					$total_discount_price_with_tax = $total_discount_price_with_tax + ($item->sales_item_discount_price_with_tax * $item->sales_item_qty);
	// 					// $total_discount = ($total_sales_item_price_with_tax - $total_discount_price_with_tax) + $salesorder->sales_order_discount_amt;
	// 					$total_discount = $salesorder->sales_order_discount_amt;
						
	// 					$salesModel->sales_item_cost_price = $default->item_cost_price;
	// 					$salesModel->sales_item_updated_on = date('Y-m-d H:i:s');
	// 					$salesModel->sales_item_updated_by = Yii::$app->user->identity->username;
	// 					$salesModel->sales_item_update_ops = "CRE";
						
	// 					//$salesModel->save(false);
	// 					/*echo "<pre>";
	// 					print_r($salesModel);
	// 					die();*/
	// 					if(!($flag = ($salesModel->save(false) && $counter_item->save(false))))
	// 					{
	// 						Yii::$app->getSession()->setFlash('error','error in saving counter');
	// 						$transaction->rollBack();
	// 						return $this->render('view', [
	// 							'model' => $model,
	// 							'salesItemDetail' => $salesItemDetail,
	// 							'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
	// 							'salesorder' => $salesorder,
	// 							'salespayment' => $salespayment,
	// 						]);
	// 					}
	// 					//end for salesitem....


	// 					//start for sales-item tax
	// 					$total_tax = 0;
	// 					if($taxes = Itemtax::findAll(['item_type_id'=>$itemdetail->item_type_id]))
	// 					{
	// 						foreach($taxes as $item_tax)
	// 						{
	// 							$sales_item_tax = new Salesitemtax;
	// 							$counter_sales_item_tax = new Counter;
	// 							$counter_sales_item_tax = Counter::findOne("sales_item_tax");
	// 							$counter_sales_item_tax->value = $counter_sales_item_tax->value+1;
	// 							$sales_item_tax->id = $counter_sales_item_tax->value;
	// 							$sales_item_tax->sales_item_id = $item->id;
	// 							$sales_item_tax->tax_id = $item_tax->item_tax_id;
								
	// 							/* echo  $item->sales_item_discount_price;
	// 							exit(); */
								
	// 							$sales_item_tax->tax_amount = ($item_tax->item_tax_value * $salesModel->sales_item_discount_price * $item->sales_item_qty)/100;
	// 							$total_tax = $total_tax + $sales_item_tax->tax_amount;
	// 							$sales_item_tax->sales_order_id = $salesorder->id;
	// 							if(!($flag = ($sales_item_tax->save(false) && $counter_sales_item_tax->save(false))))
	// 							{
	// 								Yii::$app->getSession()->setFlash('error','error in saving counter');
	// 								$transaction->rollBack();
	// 								return $this->render('view', [
	// 									'model' => $model,
	// 									'salesItemDetail' => $salesItemDetail,
	// 									'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
	// 									'salesorder' => $salesorder,
	// 									'salespayment' => $salespayment,
	// 								]);
	// 													}
	// 						}
	// 					}
    //                         // end for sales-item tax
    //                 }
	// 				//start for invoice....
	// 				if($salesorder->sales_order_status == 'NEW')
	// 				{
	// 					$counter_invoice=Counter::findOne("sales_invoice");
	// 					$counter_invoice->value = $counter_invoice->value+1;
	// 					$salesorderinvoice->id = $counter_invoice->value;
						
						
	// 					//$salesorderinvoice->id = $counter_invoice->value;
	// 					$salesorderinvoice->sales_order_id = $salesorder->id;
						
						
	// 					$salesorderinvoice->sales_order_invoice_amount = $salesorder->sales_order_net_total;

	// 					if(!($flag = ($salesorderinvoice->save(false) && $counter_invoice->save(false))))
	// 					{
	// 						Yii::$app->getSession()->setFlash('error','error in saving counter');
	// 						$transaction->rollBack();
	// 						return $this->render('view', [
	// 									'model' => $model,
	// 									'salesItemDetail' => $salesItemDetail,
	// 									'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
	// 									'salesorder' => $salesorder,
	// 									'salespayment' => $salespayment,
	// 								]);
										
	// 					}
	// 					//end for invoice....

	// 					//start for payment....
	// 					$counter_payment=Counter::findOne("sales_payment");
	// 					$counter_payment->value = $counter_payment->value+1;
	// 					$salespayment->id = $counter_payment->value;
	// 					$salespayment->sales_order_invoice_id = $salesorderinvoice->id;
	// 					$salespayment->sales_payment_date = date('Y-m-d');
	// 					$salespayment->sales_payment_updated_by = Yii::$app->user->identity->username;
	// 					$salespayment->sales_payment_updated_on = date('Y-m-d H:i:s');
	// 					$salespayment->sales_payment_update_ops = "UPD";

    //                     if(!($flag = ($salespayment->save(false) && $counter_payment->save(false))))
    //                     {
	// 						Yii::$app->getSession()->setFlash('error','error in saving counter');
	// 						$transaction->rollBack();
	// 						return $this->render('view', [
	// 									'model' => $model,
	// 									'salesItemDetail' => $salesItemDetail,
	// 									'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
	// 									'salesorder' => $salesorder,
	// 									'salespayment' => $salespayment,
	// 								]);
										
	// 					}
    //                         //end for payment....
    //                 }

	// 				if($flag)
	// 				{
	// 					$transaction->commit();

	// 					$connected = @fsockopen("liandsons.com", 80); 
    //                     if (!$connected){
    //                         // $transaction->rollback();
    //                         Yii::$app->getSession()->setFlash('error',"No Internet Connection");
    //                         //return $this->redirect(Yii::$app->request->referrer);
    //                     } else {
    //                     	// $transaction->commit();
    //                         $this->taskAssignToOnline($salesorder->sales_order_no, 1, $salesorder->branch_id);
    //                     }

	// 					return $this->redirect(['/sales/salesorder/view', 'id' =>$salesorder->id]);
	// 				}else
	// 				{
	// 				   $transaction->rollBack();
	// 					return $this->render('view', [
	// 									'model' => $model,
	// 									'salesItemDetail' => $salesItemDetail,
	// 									'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
	// 									'salesorder' => $salesorder,
	// 									'salespayment' => $salespayment,
	// 								]);
										

	// 				}

                        
    //             }
	// 			catch (Exception $e)
	// 			{
	// 				$transaction->rollBack();
	// 			   return $this->render('view', [
	// 									'model' => $model,
	// 									'salesItemDetail' => $salesItemDetail,
	// 									'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
	// 									'salesorder' => $salesorder,
	// 									'salespayment' => $salespayment,
	// 								]);
										
	// 			}
	// 		}
	// 		else
	// 		{
	// 			//invalid data....
	// 			return $this->render('view', [
	// 									'model' => $model,
	// 									'salesItemDetail' => $salesItemDetail,
	// 									'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
	// 									'salesorder' => $salesorder,
	// 									'salespayment' => $salespayment,
	// 								]);
										
	// 		}
	// 		//return $this->redirect(['/sales/salesorder/view', 'id' =>$salesorder->id]);
    //     } else {
		
	// 		return $this->render('view', [
	// 			'model' => $model,
	// 			'salesItemDetail' => $salesItemDetail,
	// 			'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
	// 			'salesorder' => $salesorder,
	// 			'salespayment' => $salespayment,
	// 		]);
	// 	}
    // }



	/**
	 * Dealer/Sub Dealer discount helper functions.
	 */

	private function getModelAttributeValue($model, $attribute, $default = null)
	{
		return ($model && $model->hasAttribute($attribute) && $model->$attribute !== null && $model->$attribute !== '')
			? $model->$attribute
			: $default;
	}

	private function setModelAttributeValue($model, $attribute, $value)
	{
		if ($model && $model->hasAttribute($attribute)) {
			$model->$attribute = $value;
		}
	}

	private function getFirstModelAttributeValue($model, $attributes, $default = null)
	{
		if (!$model) {
			return $default;
		}

		foreach ($attributes as $attribute) {
			if ($model->hasAttribute($attribute) && $model->$attribute !== null && $model->$attribute !== '') {
				return $model->$attribute;
			}
		}

		return $default;
	}

	private function isDealerOrSubDealer($clientType)
	{
		$clientType = strtolower(trim((string)$clientType));
		$clientType = str_replace(['_', '-'], ' ', $clientType);
		$clientType = preg_replace('/\s+/', ' ', $clientType);

		return in_array($clientType, ['dealer', 'sub dealer', 'subdealer']);
	}

	private function getOnlineClientType($clientId)
	{
		if (empty($clientId)) {
			return '';
		}

		$client = Yii::$app->db2->createCommand("
			SELECT *
			FROM client_details
			WHERE id = :client_id
		")
		->bindValue(':client_id', $clientId)
		->queryOne();

		if (!$client) {
			return '';
		}

		foreach (['client_type', 'client_type_name', 'type', 'customer_type'] as $field) {
			if (isset($client[$field]) && trim($client[$field]) !== '') {
				return $client[$field];
			}
		}

		return '';
	}

	private function getDaysGap($fromDate, $toDate)
	{
		if (empty($fromDate) || empty($toDate)) {
			return null;
		}

		$from = strtotime($fromDate);
		$to = strtotime($toDate);

		if (!$from || !$to) {
			return null;
		}

		return (int)floor(($to - $from) / (60 * 60 * 24));
	}

	private function getOnlinePaymentStatus($onlineOrderId)
	{
		if (empty($onlineOrderId)) {
			return '';
		}

		$row = Yii::$app->db2->createCommand("
			SELECT payment_status
			FROM sales_order
			WHERE id = :id
		")
		->bindValue(':id', $onlineOrderId)
		->queryOne();

		return ($row && isset($row['payment_status'])) ? $row['payment_status'] : '';
	}

	private function syncPaymentStatusToOnlineDb($onlineOrderId, $paymentStatus, $paymentDate = null)
	{
		if (empty($onlineOrderId) || empty($paymentStatus)) {
			return false;
		}

		$paymentDate = $paymentDate ?: date('Y-m-d');

		Yii::$app->db2->createCommand()->update('sales_order', [
			'payment_status' => $paymentStatus,
			'updated_date' => $paymentDate,
		], [
			'id' => $onlineOrderId,
		])->execute();

		$localOrder = SalesOrderOnline::findOne($onlineOrderId);
		if ($localOrder) {
			$this->setModelAttributeValue($localOrder, 'payment_status', $paymentStatus);
			$this->setModelAttributeValue($localOrder, 'updated_date', $paymentDate);
			$localOrder->save(false);
		}

		return true;
	}

	private function getPaymentStatusFromSalesPayment($salespayment, $invoiceAmount = 0)
	{
		$postedStatus = $this->getFirstModelAttributeValue($salespayment, [
			'payment_status',
			'sales_payment_status',
			'status',
		]);

		if (!empty($postedStatus)) {
			return $postedStatus;
		}

		$paidAmount = $this->getFirstModelAttributeValue($salespayment, [
			'sales_payment_amount',
			'payment_amount',
			'amount',
			'paid_amount',
		]);

		if ($paidAmount !== null && $invoiceAmount > 0) {
			return ((float)$paidAmount >= (float)$invoiceAmount) ? 'Fully Paid' : 'Partially Paid';
		}

		if ($paidAmount !== null && (float)$paidAmount > 0) {
			return 'Partially Paid';
		}

		return '';
	}

	private function applyOnlineDealerDiscountRules($model)
	{
		if (!$model) {
			return null;
		}

		$clientType = $this->getOnlineClientType($model->client_id);

		/*
		* Calculate payment_status on spot:
		* - Fully Paid: no due
		* - Partially Paid: some amount paid
		* - No status: no payment
		*/
		$netTotal = (float)$this->getModelAttributeValue($model, 'sales_order_net_total', 0);
		$dueAmount = (float)$this->getModelAttributeValue($model, 'sales_order_due', 0);
		$paymentStatus = '';

		if ($netTotal > 0 && $dueAmount <= 0) {
			$paymentStatus = 'Fully Paid';
		} elseif ($netTotal > 0 && $dueAmount > 0 && $dueAmount < $netTotal) {
			$paymentStatus = 'Partially Paid';
		} else {
			$paymentStatus = '';
		}

		if (!empty($paymentStatus)) {
			$this->setModelAttributeValue($model, 'payment_status', $paymentStatus);
		}

		if (!$this->isDealerOrSubDealer($clientType)) {

			$this->setModelAttributeValue($model, 'total_quantity_discount', 0);
			$this->setModelAttributeValue($model, 'cash_discount', 0);
			$this->setModelAttributeValue($model, 'cash_back_discount', 0);

			$updateData = [
				'total_quantity_discount' => 0,
				'cash_discount' => 0,
				'cash_back_discount' => 0,
			];

			if (!empty($paymentStatus)) {
				$updateData['payment_status'] = $paymentStatus;
			}

			SalesOrderOnline::updateAll($updateData, ['id' => $model->id]);

			SalesItemOnline::updateAll(
				['quantity_discount' => 0],
				['sales_order_id' => $model->id]
			);

			return $model;
		}

		$totalQuantityDiscount = 0;

		$onlineItems = SalesItemOnline::find()
			->where(['sales_order_id' => $model->id])
			->all();

		foreach ($onlineItems as $onlineItem) {
			$totalQuantityDiscount += (float)$this->getModelAttributeValue($onlineItem, 'quantity_discount', 0);
		}

		$this->setModelAttributeValue($model, 'total_quantity_discount', $totalQuantityDiscount);

		if ($totalQuantityDiscount <= 0) {

			$this->setModelAttributeValue($model, 'cash_discount', 0);
			$this->setModelAttributeValue($model, 'cash_back_discount', 0);

			$updateData = [
				'total_quantity_discount' => $totalQuantityDiscount,
				'cash_discount' => 0,
				'cash_back_discount' => 0,
			];

			if (!empty($paymentStatus)) {
				$updateData['payment_status'] = $paymentStatus;
			}

			SalesOrderOnline::updateAll($updateData, ['id' => $model->id]);

			return $model;
		}

		$deliveryDate = $this->getFirstModelAttributeValue($model, [
			'delivery_date',
			'delivered_date',
		]);

		$paymentDate = $this->getFirstModelAttributeValue($model, [
			'updated_date',
			'payment_date',
			'paid_date',
		], date('Y-m-d'));

		$daysGap = $this->getDaysGap($deliveryDate, $paymentDate);

		$isFullyPaid = strtolower(trim((string)$paymentStatus)) == 'fully paid';

		$originalCashDiscount = (float)$this->getModelAttributeValue($model, 'cash_discount', 0);
		$originalCashBackDiscount = (float)$this->getModelAttributeValue($model, 'cash_back_discount', 0);

		if ($isFullyPaid && $daysGap !== null && $daysGap >= 0 && $daysGap <= 7) {
			$this->setModelAttributeValue($model, 'cash_discount', $originalCashDiscount);
		} else {
			$this->setModelAttributeValue($model, 'cash_discount', 0);
		}

		if ($isFullyPaid && $daysGap !== null && $daysGap >= 0 && $daysGap <= 31) {
			$this->setModelAttributeValue($model, 'cash_back_discount', $originalCashBackDiscount);
		} else {
			$this->setModelAttributeValue($model, 'cash_back_discount', 0);
		}

		/*
		* Save only required fields.
		* Never save payment_status as empty string.
		*/
		$updateData = [
			'total_quantity_discount' => $this->getModelAttributeValue($model, 'total_quantity_discount', 0),
			'cash_discount' => $this->getModelAttributeValue($model, 'cash_discount', 0),
			'cash_back_discount' => $this->getModelAttributeValue($model, 'cash_back_discount', 0),
		];

		if (!empty($paymentStatus)) {
			$updateData['payment_status'] = $paymentStatus;
		}

		SalesOrderOnline::updateAll($updateData, ['id' => $model->id]);

		return $model;
	}

	private function carryOnlineDiscountsToSalesOrder($salesorder, $onlineOrder)
	{
		$this->setModelAttributeValue(
			$salesorder,
			'total_quantity_discount',
			$this->getModelAttributeValue($onlineOrder, 'total_quantity_discount', 0)
		);

		$this->setModelAttributeValue(
			$salesorder,
			'cash_discount',
			$this->getModelAttributeValue($onlineOrder, 'cash_discount', 0)
		);

		$this->setModelAttributeValue(
			$salesorder,
			'cash_back_discount',
			$this->getModelAttributeValue($onlineOrder, 'cash_back_discount', 0)
		);
	}


	/**
     * Displays a single SalesOrderOnline model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
{
    $model = SalesOrderOnline::findOne($id);

    if (!$model) {
        throw new \yii\web\NotFoundHttpException('The requested online sales order does not exist.');
    }

    $onlinePaymentStatus = $this->getOnlinePaymentStatus($model->id);

    if (!empty($onlinePaymentStatus)) {
        $this->setModelAttributeValue($model, 'payment_status', $onlinePaymentStatus);
        $model->save(false);
    }

    $model = $this->applyOnlineDealerDiscountRules($model);

    $salesItemDetail = SalesItemOnline::find()
        ->where(['sales_order_id' => $id])
        ->all();

    $salesorder = new Salesorder();
    $salesorder->reward_point_discount = $model->reward_point_discount;

    $this->carryOnlineDiscountsToSalesOrder($salesorder, $model);

    $salesitem = SalesItemOnlineTemp::find()
        ->where(['sales_order_id' => $id])
        ->all();

    foreach ($salesitem as $sales) {
        $sales->item_id = $sales->product_id;
        $sales->item_name = $sales->product_id;
        $sales->sales_item_qty = $sales->quantity;
        $sales->sales_item_discount_price_with_tax = $sales->dis_price;

        $onlineItem = SalesItemOnline::find()
            ->where([
                'sales_order_id' => $id,
                'product_id' => $sales->product_id,
            ])
            ->one();

        if ($onlineItem && $sales->hasAttribute('quantity_discount')) {
            $sales->quantity_discount = ($onlineItem->quantity_discount != '')
                ? (float)$onlineItem->quantity_discount
                : 0;
        }
    }

    if (isset($_GET['status'])) {
        $branch_id = $_GET['status'];

        foreach ($salesitem as $sales) {
            $product_id = $sales->product_id;

            $item = Item::findOne($product_id);

            if (!$item) {
                Yii::$app->session->setFlash('error', 'Item not found: ' . $product_id);
                return $this->redirect(Yii::$app->request->referrer);
            }

            $uom_id = $item->item_def_uom;
            $uom = Uom::findOne($uom_id);

            if (!$uom) {
                Yii::$app->session->setFlash('error', 'UOM not found for item: ' . $product_id);
                return $this->redirect(Yii::$app->request->referrer);
            }

            $itemuom = Itemuom::findOne([
                'item_id' => $product_id,
                'uom_id' => $uom_id,
            ]);

            $sales_price = $itemuom ? $itemuom->item_sales_price : 0;

            $sales->sales_item_uom = $uom->id;
            $sales->sales_uom = $uom->id;
            $sales->stock = $this->getStock($product_id, $uom_id, $branch_id);
            $sales->reserve = $this->getReserve($product_id, $uom_id, $branch_id);
            $sales->sales_item_price_with_tax = $sales_price;
        }
    }

    $salesorderinvoice = new Salesorderinvoice();
    $salespayment = new Salespayment();

    $payment = Paymentoption::findOne(['id' => $model->payment_mode]);

    if ($payment) {
        $salespayment->sales_payment_mode = $payment->id;
    }

    $maxF = FinancialYear::find()
        ->where(['id' => FinancialYear::find()->max('id')])
        ->one();

    if (!$maxF) {
        Yii::$app->session->setFlash('error', 'Financial year not found.');
        return $this->redirect(Yii::$app->request->referrer);
    }

    $salesorder->financial_year_id = $maxF->id;

    if ($salesorder->load(Yii::$app->request->post())) {

        $model = SalesOrderOnline::findOne($id);
        $model = $this->applyOnlineDealerDiscountRules($model);
        $this->carryOnlineDiscountsToSalesOrder($salesorder, $model);

        $model->status = "Order Placed";

        $salespayment->load(Yii::$app->request->post());

        $salesitem = Model::createMultiple(SalesItemOnlineTemp::className());
        Model::loadMultiple($salesitem, Yii::$app->request->post());

        $valid = $salesorder->validate();
        $valid = Model::validateMultiple($salesitem) && $valid;

        if ($valid) {
            $transaction = Yii::$app->db->beginTransaction();

            try {
                $counter_order = Counter::findOne("sales_order");

                if (!$counter_order) {
                    throw new \Exception('Counter sales_order not found.');
                }

                $counter_order->value = $counter_order->value + 1;

                $counter_invoice_main = Counter::findOne("invoice_counter");

                if (!$counter_invoice_main) {
                    throw new \Exception('Counter invoice_counter not found.');
                }

                $counter_invoice_main->value = $counter_invoice_main->value + 1;

                $inv = $counter_invoice_main->value;

                if ($inv < 10) {
                    $inv = '00000' . $inv;
                } else if ($inv < 100) {
                    $inv = '0000' . $inv;
                } else if ($inv < 1000) {
                    $inv = '000' . $inv;
                } else if ($inv < 10000) {
                    $inv = '00' . $inv;
                } else if ($inv < 100000) {
                    $inv = '0' . $inv;
                }

                $year = substr($maxF->financial_year_start_date, 2, 2);
                $salesorder->invoice = 'L' . $year . 'INV' . $inv;

                $salesorder->id = $counter_order->value;

                $today = date('Y-m-d');

                $counter_order_no = Counterdailly::findOne("sales_online");

                if ($counter_order_no == null) {
                    $counter_order_no = new Counterdailly();
                    $counter_order_no->field_name = "sales_online";
                    $counter_order_no->value = 0;
                    $counter_order_no->day = $today;

                    if (!$counter_order_no->save(false)) {
                        throw new \Exception('Failed to save daily sales_online counter.');
                    }
                }

                if ($counter_order_no->day == $today) {
                    $counter_order_no->value = $counter_order_no->value + 1;
                } else {
                    $counter_order_no->value = 1;
                    $counter_order_no->day = $today;
                }

                $post = Yii::$app->request->post();

                $totalQuantityDiscount = 0;
                $cashDiscount = 0;
                $cashBackDiscount = 0;

                if (isset($post['Salesorder']['total_quantity_discount']) && $post['Salesorder']['total_quantity_discount'] != '') {
                    $totalQuantityDiscount = (float)$post['Salesorder']['total_quantity_discount'];
                }

                if (isset($post['Salesorder']['cash_discount']) && $post['Salesorder']['cash_discount'] != '') {
                    $cashDiscount = (float)$post['Salesorder']['cash_discount'];
                }

                if (isset($post['Salesorder']['cash_back_discount']) && $post['Salesorder']['cash_back_discount'] != '') {
                    $cashBackDiscount = (float)$post['Salesorder']['cash_back_discount'];
                }

                $salesorder->online_client_id = $model->client_id;
                $salesorder->online = 'Y';
                $salesorder->sales_order_no = "SOWEB" . date('ymd') . $counter_order_no->value;
                $salesorder->sales_order_status = 'NEW';
                $salesorder->sales_order_updated_by = Yii::$app->user->identity->username;
                $salesorder->sales_order_updated_on = date('Y-m-d H:i:s');
                $salesorder->created_date = date('Y-m-d');
                $salesorder->sales_order_update_ops = "CRT";
                $salesorder->delivery_date = $model->delivery_date;

                $salesorder->total_quantity_discount = $totalQuantityDiscount;
                $salesorder->cash_discount = $cashDiscount;
                $salesorder->cash_back_discount = $cashBackDiscount;

                if ($salesorder->sales_order_transport_charge == "" || $salesorder->sales_order_transport_charge == null) {
                    $salesorder->sales_order_transport_charge = 0;
                }

                if (Salesorder::find()->where(['sales_order_no' => $salesorder->sales_order_no])->exists()) {
                    throw new \Exception('Duplicate Sales Order No generated. Please try again.');
                }

                if (!$salesorder->save(false)) {
                    throw new \Exception('Failed to save sales order.');
                }

                if (!$counter_order->save(false)) {
                    throw new \Exception('Failed to save sales_order counter.');
                }

                if (!$counter_invoice_main->save(false)) {
                    throw new \Exception('Failed to save invoice_counter.');
                }

                if (!$counter_order_no->save(false)) {
                    throw new \Exception('Failed to save daily sales_online counter.');
                }

                              $localOnlineUpdated = SalesOrderOnline::updateAll([
									'sales_order_no' => $salesorder->sales_order_no,
									'status' => 'Order Placed',
									'total_quantity_discount' => $totalQuantityDiscount,
									'cash_discount' => $cashDiscount,
									'cash_back_discount' => $cashBackDiscount,
								], ['id' => $model->id]);

								$onlineUpdated = Yii::$app->db2->createCommand()->update('sales_order', [
									'status' => 'Order Placed',
									'offline_sales_order_no' => $salesorder->sales_order_no,
									'quantity_discount' => $totalQuantityDiscount,
									'cash_discount' => $cashDiscount,
									'cash_back' => $cashBackDiscount,
								], [
									'id' => $model->id,
								])->execute();

                foreach ($salesitem as $item) {
                    $counter_item = Counter::findOne("sales_item");

                    if (!$counter_item) {
                        throw new \Exception('Counter sales_item not found.');
                    }

                    $counter_item->value = $counter_item->value + 1;

                    $salesModel = new Salesitem();

                    $salesModel->id = $counter_item->value;
                    $salesModel->sales_order_id = $salesorder->id;
                    $salesModel->item_id = $item->item_id;
                    $salesModel->sales_item_uom = $item->sales_item_uom;
                    $salesModel->sales_item_qty_requested = $item->sales_item_qty;
                    $salesModel->sales_item_qty = $item->sales_item_qty;

                    $quantityDiscount = 0;

                    if (isset($item->quantity_discount) && $item->quantity_discount != '') {
                        $quantityDiscount = (float)$item->quantity_discount;
                    } else {
                        $onlineItem = SalesItemOnline::find()
                            ->where([
                                'sales_order_id' => $id,
                                'product_id' => $item->item_id,
                            ])
                            ->one();

                        if ($onlineItem && isset($onlineItem->quantity_discount) && $onlineItem->quantity_discount != '') {
                            $quantityDiscount = (float)$onlineItem->quantity_discount;
                        }
                    }

                    $salesModel->quantity_discount = $quantityDiscount;

                    $default = Itemuom::findOne([
                        'item_id' => $item->item_id,
                        'uom_id' => $item->sales_item_uom,
                    ]);

                    if (!$default) {
                        throw new \Exception('Item UOM not found for item ID: ' . $item->item_id);
                    }

                    $itemdetail = Item::findOne($item->item_id);

                    if (!$itemdetail) {
                        throw new \Exception('Item not found: ' . $item->item_id);
                    }

                    if (!$default->real_sales_price) {
                        throw new \Exception('Please set REAL SALES PRICE for item: ' . $itemdetail->item_code);
                    }

                    $salesModel->real_sales_price = $default->real_sales_price;
                    $salesModel->sales_item_price_with_tax = $item->sales_item_price_with_tax;
                    $salesModel->sales_item_discount_price_with_tax = $item->sales_item_discount_price_with_tax;

                    $salesModel->sales_item_discount_price = $this->get_salesprice_by_totalprice_itemtype(
                        $item->sales_item_discount_price_with_tax,
                        $itemdetail->item_type_id
                    );

                    $salesModel->sales_item_cost_price = $default->item_cost_price;
                    $salesModel->sales_item_updated_on = date('Y-m-d H:i:s');
                    $salesModel->sales_item_updated_by = Yii::$app->user->identity->username;
                    $salesModel->sales_item_update_ops = "CRE";

                    if (!$salesModel->save(false)) {
                        throw new \Exception('Failed to save sales item.');
                    }

                    if (!$counter_item->save(false)) {
                        throw new \Exception('Failed to save sales_item counter.');
                    }

                    $taxes = Itemtax::findAll(['item_type_id' => $itemdetail->item_type_id]);

                    if ($taxes) {
                        foreach ($taxes as $item_tax) {
                            $counter_sales_item_tax = Counter::findOne("sales_item_tax");

                            if (!$counter_sales_item_tax) {
                                throw new \Exception('Counter sales_item_tax not found.');
                            }

                            $counter_sales_item_tax->value = $counter_sales_item_tax->value + 1;

                            $sales_item_tax = new Salesitemtax();

                            $sales_item_tax->id = $counter_sales_item_tax->value;
                            $sales_item_tax->sales_item_id = $salesModel->id;
                            $sales_item_tax->sales_order_id = $salesorder->id;
                            $sales_item_tax->tax_id = $item_tax->item_tax_id;

                            $sales_item_tax->tax_amount = (
                                $item_tax->item_tax_value *
                                $salesModel->sales_item_discount_price *
                                $item->sales_item_qty
                            ) / 100;

                            if (!$sales_item_tax->save(false)) {
                                throw new \Exception('Failed to save sales item tax.');
                            }

                            if (!$counter_sales_item_tax->save(false)) {
                                throw new \Exception('Failed to save sales_item_tax counter.');
                            }
                        }
                    }
                }

                if ($salesorder->sales_order_status == 'NEW') {
                    $counter_invoice = Counter::findOne("sales_invoice");

                    if (!$counter_invoice) {
                        throw new \Exception('Counter sales_invoice not found.');
                    }

                    $counter_invoice->value = $counter_invoice->value + 1;

                    $salesorderinvoice->id = $counter_invoice->value;
                    $salesorderinvoice->sales_order_id = $salesorder->id;
                    $salesorderinvoice->sales_order_invoice_amount = $salesorder->sales_order_net_total;

                    if (!$salesorderinvoice->save(false)) {
                        throw new \Exception('Failed to save sales order invoice.');
                    }

                    if (!$counter_invoice->save(false)) {
                        throw new \Exception('Failed to save sales_invoice counter.');
                    }

                    $counter_payment = Counter::findOne("sales_payment");

                    if (!$counter_payment) {
                        throw new \Exception('Counter sales_payment not found.');
                    }

                    $counter_payment->value = $counter_payment->value + 1;

                    $salespayment->id = $counter_payment->value;
                    $salespayment->sales_order_invoice_id = $salesorderinvoice->id;
                    $salespayment->sales_payment_date = date('Y-m-d');
                    $salespayment->sales_payment_updated_by = Yii::$app->user->identity->username;
                    $salespayment->sales_payment_updated_on = date('Y-m-d H:i:s');
                    $salespayment->sales_payment_update_ops = "UPD";

                    if (!$salespayment->save(false)) {
                        throw new \Exception('Failed to save sales payment.');
                    }

                    if (!$counter_payment->save(false)) {
                        throw new \Exception('Failed to save sales_payment counter.');
                    }

                    $invoiceAmount = isset($salesorderinvoice->sales_order_invoice_amount)
                        ? $salesorderinvoice->sales_order_invoice_amount
                        : 0;

                    $paymentStatus = $this->getPaymentStatusFromSalesPayment($salespayment, $invoiceAmount);

                    if (!empty($paymentStatus)) {
                        $this->syncPaymentStatusToOnlineDb(
                            $model->id,
                            $paymentStatus,
                            $salespayment->sales_payment_date
                        );

                        $model = SalesOrderOnline::findOne($id);
                      //  $model = $this->applyOnlineDealerDiscountRules($model);
                    }
                }

                $transaction->commit();

                $connected = @fsockopen("liandsons.com", 80);

                if (!$connected) {
                    Yii::$app->getSession()->setFlash('error', "No Internet Connection");
                } else {
                    $this->taskAssignToOnline($salesorder->sales_order_no, 1, $salesorder->branch_id);
                }

                return $this->redirect([
                    '/sales/salesorder/view',
                    'id' => $salesorder->id,
                ]);

            } catch (\Throwable $e) {
                $transaction->rollBack();

                Yii::$app->session->setFlash(
                    'error',
                    'Save failed: ' . $e->getMessage()
                );

                return $this->render('view', [
                    'model' => $model,
                    'salesItemDetail' => $salesItemDetail,
                    'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
                    'salesorder' => $salesorder,
                    'salespayment' => $salespayment,
                ]);
            }
        } else {
            Yii::$app->session->setFlash(
                'error',
                'Validation failed. Please check sales order or item details.'
            );

            return $this->render('view', [
                'model' => $model,
                'salesItemDetail' => $salesItemDetail,
                'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
                'salesorder' => $salesorder,
                'salespayment' => $salespayment,
            ]);
        }
    }

    return $this->render('view', [
        'model' => $model,
        'salesItemDetail' => $salesItemDetail,
        'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
        'salesorder' => $salesorder,
        'salespayment' => $salespayment,
    ]);
}


    public function taskAssignToOnline($orderno, $tasktype, $branch_id='') {
        // NEW UPDATE SUSHIL STOP
        $taskName = ['1'=>'New Sales Task', '2'=>'Processing', '3'=>'Delivery', '4'=>'Delivered'];

        $orderdetails = null;
        // NEW UPDATE SUSHIL START
        if($tasktype == 1 || $tasktype == 2) {    // NEW task
        // NEW UPDATE SUSHIL STOP
            $orderdetails = array();
            $order = Salesorder::find()->asArray()->select('id')->where(['sales_order_no'=>$orderno])->one();
            $orderitems = Salesitem::find()->asArray()->select('item_id, sales_item_qty, sales_item_uom')->where(['sales_order_id'=>$order['id']])->all();
            foreach($orderitems as $item) {
                $orderdetails[$item['item_id']]['qty'] = $item['sales_item_qty'];
                $orderdetails[$item['item_id']]['uom'] = $item['sales_item_uom'];
            }
            $orderdetails = json_encode($orderdetails);
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,"http://liandsons.com/staging_marketing_app/api/web/v1/taskmanagers/autotaskcreate");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "id=".$orderno."&user=".Yii::$app->user->id."&tasktype=".$tasktype."&od=".$orderdetails."&b=".$branch_id);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $server_output = curl_exec($ch);
        curl_close ($ch);

        $msg = json_decode($server_output);

        if(!$msg || !isset($msg->status) || !$msg->status)
            Yii::$app->session->setflash('warning', 'Unable to auto-assign Task. Please assign task manually from online application!');
        else if($msg->status==1) {
            if($tasktype == 3)
                Yii::$app->session->setflash('success', 'Success!');
            else
                Yii::$app->session->setflash('success', 'Success! '.$taskName[$tasktype].' Task has been assigned to: '.$msg->user);
        }
    }

	
	public function actionProductList($id) {
		$model = SalesOrderOnline::findOne($id);
		$salesItemDetail = SalesItemOnline::find()->where(['sales_order_id' => $id])->all();
		
		return $this->render('productList', [
				'model' => $model,
				'salesItemDetail' => $salesItemDetail,
		]);
	}
	
	public function actionPriceUpdate($id){
		//$model = new SalesOrderOnline();
		$model = SalesItemOnline::find()->where(['id' => $id])->one();
		$salesOrder = SalesOrderOnline::findOne(['id' => $model->sales_order_id]);
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['product-list', 'id' => $salesOrder->id]);
        } else {
            return $this->renderAjax('priceUpdate', [
                'model' => $model,
            ]);
        }
	}
	
	public function actionUpdateSales($id)
	{
		$model = SalesOrderOnline::findOne($id);

		$modelsItems = SalesItemOnline::find()
			->where(['sales_order_id' => $id])
			->all();

		$oldPrice = '';
		$newPrice = '';
		$i = 1;

		foreach ($modelsItems as $item) {
			$oldPrice .= 'Item ' . $i . ' old price: ' . $item->price . '| ';
			$i++;
		}

		if ($model->load(Yii::$app->request->post())) {

			$model->status = 'Reject';

			/*
			* Calculate payment_status on spot.
			* Fully Paid      = no due
			* Partially Paid  = some amount paid
			* Empty           = no payment
			*/
			$netTotal = (float)$this->getModelAttributeValue($model, 'sales_order_net_total', 0);
			$dueAmount = (float)$this->getModelAttributeValue($model, 'sales_order_due', 0);

			$paymentStatus = '';

			if ($netTotal > 0 && $dueAmount <= 0) {
				$paymentStatus = 'Fully Paid';
			} elseif ($netTotal > 0 && $dueAmount > 0 && $dueAmount < $netTotal) {
				$paymentStatus = 'Partially Paid';
			}

			if (!empty($paymentStatus)) {
				$this->setModelAttributeValue($model, 'payment_status', $paymentStatus);
			}

			/*
			* Apply dealer discount rules before save.
			* This updates:
			* - total_quantity_discount
			* - cash_discount
			* - cash_back_discount
			*/
			$model = $this->applyOnlineDealerDiscountRules($model);

			$modelsItems = Model::createMultiple(SalesItemOnline::classname(), $modelsItems);
			Model::loadMultiple($modelsItems, Yii::$app->request->post());

			$valid = $model->validate();
			$valid = Model::validateMultiple($modelsItems) && $valid;

			if ($valid) {
				$transaction = Yii::$app->db->beginTransaction();

				try {

					/*
					* Save only safe fields.
					* Do not allow payment_status = '' to be saved.
					*/
					$updateData = [
						'status' => $model->status,
					];

					if (!empty($paymentStatus)) {
						$updateData['payment_status'] = $paymentStatus;
					}

					if ($model->hasAttribute('total_quantity_discount')) {
						$updateData['total_quantity_discount'] =
							$this->getModelAttributeValue($model, 'total_quantity_discount', 0);
					}

					if ($model->hasAttribute('cash_discount')) {
						$updateData['cash_discount'] =
							$this->getModelAttributeValue($model, 'cash_discount', 0);
					}

					if ($model->hasAttribute('cash_back_discount')) {
						$updateData['cash_back_discount'] =
							$this->getModelAttributeValue($model, 'cash_back_discount', 0);
					}

					SalesOrderOnline::updateAll($updateData, ['id' => $model->id]);

					$flag = true;

					$i = 1;

					foreach ($modelsItems as $item) {
						$item->status = 'Reject';
						$newPrice .= 'Item ' . $i . ' new price: ' . $item->price . ', |';
						$i++;

						if (!$item->save(false)) {
							$transaction->rollBack();
							$flag = false;
							break;
						}
					}

					if ($flag) {
						$transaction->commit();

						$reason = "Price cannot be lower than the given new price. | " . $oldPrice . ". | " . $newPrice;

						Yii::$app->db2->createCommand()
							->update('sales_order', [
								'status' => 'Reject',
								'remark' => $reason,
								'payment_status' => !empty($paymentStatus) ? $paymentStatus : null,
								'cash_discount' => $this->getModelAttributeValue($model, 'cash_discount', 0),
								'cash_back_discount' => $this->getModelAttributeValue($model, 'cash_back_discount', 0),
							], ['id' => $model->id])
							->execute();

						$model->remark = $reason;

						$localUpdateData = [
							'remark' => $reason,
						];

						if (!empty($paymentStatus)) {
							$localUpdateData['payment_status'] = $paymentStatus;
						}

						SalesOrderOnline::updateAll($localUpdateData, ['id' => $model->id]);

						foreach ($modelsItems as $item) {
							Yii::$app->db2->createCommand()
								->update('sales_item', [
									'status' => 'Reject',
									'price' => $item->price,
								], ['id' => $item->id])
								->execute();
						}

						return $this->redirect(['view', 'id' => $model->id]);
					}

				} catch (\Exception $e) {
					$transaction->rollBack();
					throw $e;
				}
			}

		} else {
			return $this->renderAjax('updateSales', [
				'model' => $model,
				'modelsItems' => $modelsItems,
			]);
		}
	}
	
	
	public function getTax($item_type_id) {
		if(Itemtax::findOne(['item_type_id'=>$item_type_id])) {
			return $total_tax = Itemtax::find()->where('item_type_id = '.$item_type_id)->sum('item_tax_value');
		} else {
			return 0;
		}
    }
	
	public function getStock($item_id,$uom_id,$branch_id) {
        $connection = \Yii::$app->getDb();
        $command = $connection->createCommand("SELECT SUM(quantity) as qty FROM stock,warehouse WHERE stock.warehouse_id=warehouse.id AND item_id=".$item_id." AND uom_id=".$uom_id." AND branch_id=".$branch_id);
        $result = $command->queryScalar();
       
        return $result;
    }

    public function getReserve($item_id,$uom_id,$branch_id) {
		$item = Item::findOne($item_id);
		$uom_id = $item->item_def_uom;
		$today = date('Y-m-d');
		
		if ( Reserveditem::find(['item_id'=>$item_id,'uom_id'=>$uom_id])->sum('quantity')) {
			$query = (new \yii\db\Query())->from('reserve, reserved_item')->where('reserved_id=reserve.id AND item_id='.$item_id.' AND uom_id='.$uom_id.' AND reserve_till_date >='.$today.' AND branch_id='.$branch_id);
			$reserve = $query->sum('quantity');
		} else {
			$reserve = 0;
		}
		if ( Salesitem::find(['item_id'=>$item_id,'sales_item_uom'=>$uom_id])->sum('sales_item_qty'))	{
			$query1 = (new \yii\db\Query())->from('sales_order, sales_item')->where('sales_order_id=sales_order.id AND item_id='.$item_id.' AND sales_item_uom='.$uom_id.' AND branch_id='.$branch_id.' AND sales_order_status = "SUB"');
			$sold = $query1->sum('sales_item_qty');
			//$sold = 0;
		} else {
			$sold = 0;
		}
		return $total_reserve = $reserve + $sold;
    }
	
	public function get_salesprice_by_totalprice_itemtype($total_price,$item_type_id)
    {
        $tax_pc = $this->getTax($item_type_id);
        $sales_price= ($total_price * 100)/($tax_pc + 100);
        if($sales_price>0) {
            return $sales_price;
        } else {
            return 0;
        }
    }
	
	public function actionView2($id)
    {
		$model = SalesOrderOnline::findOne($id);
		 //$model = $this->findModel($id);
		$salesItem = SalesItemOnline::find()->where(['sales_order_id' => $id])->all();
        return $this->render('view', [
            'model' => $model,
			'salesItem' => $salesItem,
        ]);
    }

    /**
     * Creates a new SalesOrderOnline model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new SalesOrderOnline();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }
	
	public function actionNewCustomer($id)
	{
		$model = new Customer();
		$modelsLedgers = new Ledgers();
		$recievable = "Recievable";

		$sales = SalesOrderOnline::findOne($id);

		if (!$sales) {
			throw new \yii\web\NotFoundHttpException('Sales order not found.');
		}

		$counter_customer = Counter::findOne("customer_counter");

		if (!$counter_customer) {
			throw new \Exception('Customer counter not found.');
		}

		$counter_customer->value = $counter_customer->value + 1;
		$customer_no = $counter_customer->value;

		if ($customer_no < 10) {
			$customer_no = '1000' . $customer_no;
		} else if ($customer_no < 100) {
			$customer_no = '100' . $customer_no;
		} else if ($customer_no < 1000) {
			$customer_no = '10' . $customer_no;
		} else if ($customer_no < 10000) {
			$customer_no = '1' . $customer_no;
		}

		$model->customer_no = 'LIS-C' . $customer_no;

		if (($modelsGroups = Groups::findOne(['name' => $recievable])) != null) {
			$modelsLedgers->group_id = $modelsGroups->id;
		}

		$client = Yii::$app->db2->createCommand("
			SELECT *
			FROM client_details
			WHERE id = :client_id
		")
		->bindValue(':client_id', $sales->client_id)
		->queryAll();

		$model->customer_updated_on = date('Y-m-d H:i:s');
		$model->customer_update_ops = "CRT";
		$model->customer_updated_by = Yii::$app->user->identity->username;
		$model->customer_active_status = 'y';

		foreach ($client as $data) {
			$model->online_id = $data['id'];
			$model->customer_name = $data['name'] . ' ON' . $model->online_id;
			$model->customer_address = $data['leikai'] . ', Landmark: ' . $data['leikai'] . ', Area ' . $data['area'];
			$model->customer_phone = $data['phone'];
			$model->customer_email = $data['email'];
			$model->geo_location = $data['geo_location'];
		}

		if ($model->load(Yii::$app->request->post())) {

			$transaction = Yii::$app->db->beginTransaction();

			try {

				if (!$model->save(false)) {
					throw new \Exception('Customer save failed.');
				}

				if (!$counter_customer->save(false)) {
					throw new \Exception('Customer counter save failed.');
				}

				$modelsLedgers->name = $model->customer_name;
				$modelsLedgers->code = $model->customer_no;
				$modelsLedgers->op_balance = 0;
				$modelsLedgers->op_balance_dc = "D";
				$modelsLedgers->type = 0;

				// Required field
				$modelsLedgers->notes = '';

				if (!$modelsLedgers->save(false)) {
					throw new \Exception('Ledger save failed.');
				}

				$transaction->commit();

				Yii::$app->getSession()->setFlash('success', 'New Customer added successfully');

				return $this->redirect(['view', 'id' => $id]);

			} catch (\Exception $e) {

				$transaction->rollBack();
				throw $e;
			}

		} else {
			return $this->renderAjax('newCustomer', [
				'model' => $model,
			]);
		}
	}
	
	public function actionCustomerDetail($id)
	{
		$sales = SalesOrderOnline::findOne($id);

		if (!$sales) {
			return Json::encode([]);
		}

		$client = Yii::$app->db2->createCommand("
			SELECT 
				name,
				leikai,
				area,
				phone,
				email,
				geo_location,
				client_type
			FROM client_details
			WHERE id = :client_id
		")
		->bindValue(':client_id', $sales->client_id)
		->queryOne();

		if ($client) {

			$detail = [];

			$detail[] = $client['name'];

			$detail[] = $client['leikai']
				. ', Landmark: '
				. $client['leikai']
				. ', Area '
				. $client['area'];

			$detail[] = $client['phone'];

			$detail[] = $client['email'];

			$detail[] = $client['geo_location'];

			$detail[] = $client['client_type'];

			return Json::encode($detail);
		}

		return Json::encode([]);
	}
	
	public function actionOldCustomerDetail($id) {
		$client = Customer::findOne(['id' => $id]);
		
		if ( $client ) {
			$detail[] = $client->customer_name;
			$detail[] = $client->customer_address;
			$detail[] = $client->customer_phone;
			$detail[] = $client->customer_email;
		}
		
		if ( $client ) {
			return Json::encode($detail);
		} else {
			return false;
		}
	}
	
	public function actionReject($id)
    {
        $model = $this->findModel($id);
		/* $searchModel = new SalesOrderOnlineSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams); */
		$model->scenario = 'update';

        if ($model->load(Yii::$app->request->post()) ) {
			$status = OnlineStatus::findOne(['status_name' => 'Rejected']);
			//$model->status = $status->id;
			$model->status = 'Rejected';
			$model->save();
			//////////////////////////////////
			
			/* $client = Yii::$app->db2->createCommand('SELECT * FROM client_details WHERE id = "'.$sales->client_id.'"'); */
			
			$sales = Yii::$app->db2->createCommand('UPDATE sales_order SET remark = "'. $model->remark .'", status = "Rejected" WHERE id = "'.$model->id.'"');
			//, status = "'. $model->status .'"
			$test = $sales->execute();
			
			//////////////////////////////////
			
			/* $db2Rows = Yii::$app->db2->createCommand('UPDATE sales_order SET remark = "'. $model->remark .'" WHERE id = "'.$model->client_id.'"');
			$test = $db2Rows->queryAll(); */
			
            return $this->redirect(['index']);
        } else {
            return $this->renderAjax('reject', [
                'model' => $model,
            ]);
        }
    }
	
	public function actionRefresh(){
		$this->Online();
		//$this->OnlineUpdate();
		return $this->redirect(['index']);
	}

	// Get the sales order from online marketing app database
	public function Online() {
		
		$connected = @fsockopen("liandsons.com", 80); 

        if (!$connected){

            Yii::$app->getSession()->setFlash('error',"No Internet Connection");

            return $this->redirect(Yii::$app->request->referrer);

        }

        else

        {
		$con = mysqli_connect("liandsons.com","root","listeel","staging");
		$flag = false;
		if ( !($con) ) {
			echo 'Connection Failed. Please Check Your Internet Connection';
		}
		// Check connection
		if (mysqli_connect_errno())
		{
			echo "Failed to connect to MySQL: " . mysqli_connect_error();
		}

		$max = SalesOrderOnline::find()->MAX('id');
		//$sql="SELECT Lastname,Age FROM Persons ORDER BY Lastname";
		
		//if ( $counter_order ) {
			//$sql = "SELECT * FROM sales_order WHERE id > '".$max."' AND status = 'Price Confirmed'";
			$sql = "SELECT * FROM sales_order WHERE status = 'Price Confirmed'";
		/*} else {
			*/
			//$sql = "SELECT * FROM sales_order WHERE status = 'Price Confirmed'";
		//}
		
		$result = $con->query($sql);
		//$new_order = $result->num_rows;
		//$resultSI = $con->query($sqlSI);

		$foo = false;
		$status = OnlineStatus::findOne(['status_name' => 'Price Confirmed']);
		if ($result->num_rows > 0) {
			$counter_order = Counter::findOne("sales_order_online");
			// output data of each row
		 	while($row = $result->fetch_assoc()) 
			{
				$check = SalesOrderOnline::findOne($row["id"]);
				if(!$check)
				{
					$salesorder = new SalesOrderOnline();
					//$counter_order->value = $counter_order->value+1;
					$salesorder->id = $row["id"]; 
					
					$salesorder->client_id = $row["client_id"];
					$salesorder->description = $row["description"];
					$salesorder->date = $row["date"];
					$salesorder->created_by = $row["created_by"];
					$salesorder->updated_by = $row["updated_by"];
					$salesorder->status = 'Price Confirmed';//$row["status"];
					$salesorder->payment_mode = $row["payment_mode"];
					$salesorder->refer_by = $row["reffer_by"];
					$salesorder->new_order = 'Y';
					$salesorder->coupon_code = $row["coupon_code"];
					$salesorder->reward_point_discount = $row["reward_point_discount"];
					$salesorder->delivery_date = $row["delivery_date"];

					/*
					 * Keep payment status and dealer discount values from online DB.
					 */
					if ($salesorder->hasAttribute('payment_status') && isset($row["payment_status"])) {
						$salesorder->payment_status = $row["payment_status"];
					}
					if ($salesorder->hasAttribute('updated_date') && isset($row["updated_date"])) {
						$salesorder->updated_date = $row["updated_date"];
					}
					if ($salesorder->hasAttribute('total_quantity_discount') && isset($row["total_quantity_discount"])) {
						$salesorder->total_quantity_discount = $row["total_quantity_discount"];
					}
					if ($salesorder->hasAttribute('cash_discount') && isset($row["cash_discount"])) {
						$salesorder->cash_discount = $row["cash_discount"];
					}
					if ($salesorder->hasAttribute('cash_back_discount') && isset($row["cash_back_discount"])) {
						$salesorder->cash_back_discount = $row["cash_back_discount"];
					}

					$flag = $salesorder->save(false);
					if ( $flag ) 
					{
						//$counter_order->save(false);
						//echo 'ola<br>';
						$foo = true;
						$sqlSI = "SELECT * FROM sales_item WHERE sales_order_id = '".$row["id"]."'";
						$resultSI = $con->query($sqlSI);
						if ($resultSI->num_rows > 0) 
						{
							while($row = $resultSI->fetch_assoc()) 
							{
								$saleitems = new SalesItemOnline();
								$saleitems->id = $row["id"];
								$saleitems->sales_order_id = $row["sales_order_id"];
								$saleitems->product_id = $row["product_id"];
								$saleitems->price = $row["price"];
								$saleitems->dis_price = $row["dis_price"];
								$saleitems->amount = $row["amount"];
								$saleitems->quantity = $row["quatity"];
								$saleitems->remark = $row["remark"];
								$saleitems->status = 'Price Confirmed';

								/*
								 * Keep per-item quantity discount from online DB.
								 */
								if ($saleitems->hasAttribute('quantity_discount') && isset($row["quantity_discount"])) {
									$saleitems->quantity_discount = $row["quantity_discount"];
								}

								$flag = $saleitems->save(false);
								if ( $flag ) {
									echo 'dum <br>';
								} 
							}
								/* $id = SalesItemOnline::find()->select('id')->limit(1)->orderBy('id desc')->one();
								$counter_item->value = $id->id;
								$counter_item->save(false); */
						}
					}
				} 
			}
				//$id = SalesOrderOnline::find()->select('id')->limit(1)->orderBy('id desc')->one();
				//$mid = SalesOrderOnline::find()->MAX('id');
				$counter_order->value = $max;
				$counter_order->save(false);
		} /* else {
			echo "0 results";
		} */
		
		/* if ($resultSI->num_rows > 0) {
			while($row = $resultSI->fetch_assoc()) {
				$saleitems = new SalesItemOnline();
				$saleitems->id = $row["id"];
				$saleitems->sales_order_id = $row["sales_order_id"];
				$saleitems->product_id = $row["product_id"];
				$saleitems->price = $row["price"];
				$saleitems->amount = $row["amount"];
				$saleitems->quantity = $row["quatity"];
				$saleitems->remark = $row["remark"];
				$saleitems->status = $status->id;
				$flag = $saleitems->save(false);
				if ( $flag ) {
					echo 'dum <br>';
				} 
			}
			$id = SalesItemOnline::find()->select('id')->limit(1)->orderBy('id desc')->one();
			$counter_item->value = $id->id;
			$counter_item->save(false);
		} */

		/* if ($result=mysqli_query($con,$sql))
		{
		  // Fetch one and one row
			while ($row=mysqli_fetch_row($result))
			{
				printf ("%s (%s)\n",$row[0],$row[1]);
			}
		  // Free result set
			mysqli_free_result($result);
		} */

		mysqli_close($con);
	
		return true;
		}
	}
	
	// 
	public function OnlineUpdate() {
		$con = mysqli_connect("globizsdemo.com","gdemo_marappuser","Marketing@54321","gdemo_marketing_app");
		// Check connection
		if (mysqli_connect_errno())
		{
			echo "Failed to connect to MySQL: " . mysqli_connect_error();
		}
		
		$sql = "SELECT * FROM sales_order WHERE status = 'Price Confirmed'";
		
		$result = $con->query($sql);	

		$foo = false;
		if ($result->num_rows > 0) {
			
			// output data of each row
		 	while($row = $result->fetch_assoc()) {
				$id = $row["id"];
				$salesorder = SalesOrderOnline::findOne(['id' => $id]);
				//$counter_order = Counter::findOne("sales_order");
				//$counter_order->value = $counter_order->value+1;
				//$salesorder->id = $row["id"]; 
				
				/* $salesorder->client_id = $row["client_id"];
				$salesorder->description = $row["description"];
				$salesorder->date = $row["date"];
				$salesorder->created_by = $row["created_by"]; */
				//$salesorder->updated_by = $row["updated_by"];
				$salesorder->status = $row["status"];
				//$salesorder->new_order = 'Y';
			 	$flag = $salesorder->save(false);
				$items = SalesItemOnline::find()->where(['sales_order_id' => $id])->all();
				foreach ( $items as $item ) {
					$item->status = 'Price Confirmed';
					$item->save(false);
				}
				if ( $flag ) {
					//$counter_order->save(false);
					//echo 'ola<br>';
					$foo = true;
				}
			} 	
		} 

		mysqli_close($con);
	
		return true;	
	}
	
	public function actionCheckOnline() {
		return "Boom";
		$con = mysqli_connect("globizsdemo.com","gdemo_marappuser","Marketing@54321","gdemo_marketing_app");
		// Check connection
		if (mysqli_connect_errno())
		{
			echo "Failed to connect to MySQL: " . mysqli_connect_error();
		} else {
			return 'Boom';;
		}
	}
	
    /**
     * Updates an existing SalesOrderOnline model.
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
     * Deletes an existing SalesOrderOnline model.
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
     * Finds the SalesOrderOnline model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return SalesOrderOnline the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = SalesOrderOnline::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
	
	public function actionOnlineCreate()
    {
        $salesorder = new Salesorder();
        //$salesorder->status = $status;
        $salesitem = [new Salesitem];
        $salesorderinvoice = new Salesorderinvoice();
        $salespayment = new Salespayment();
        $counter_order = new Counter();
        $counter_item = new Counter();
        $counter_payment = new Counter();
        $counter_invoice = new Counter();

        

        $maxF = FinancialYear::find()
                ->where(['id' => FinancialYear::find()->max('id')])
                ->one();
        // assigning value to the variable of purchase order
        $salesorder->financial_year_id = $maxF->id;

        if($salesorder->load(Yii::$app->request->post()))
        {
			$salespayment->load(Yii::$app->request->post());

			$salesitem = Model::createMultiple(Salesitem::classname());
			Model::loadMultiple($salesitem, Yii::$app->request->post());
			$valid = $salesorder->validate();
			$valid = Model::validateMultiple($salesitem) && $valid;
                //$valid = $salesitem->validate() && $valid;
            if ($valid)
            {
                $transaction = \Yii::$app->db->beginTransaction();
				try
				{
					//start for salesorder....
					
					$counter_order = Counter::findOne("sales_order");
					$counter_order->value = $counter_order->value+1;
					$salesorder->id = $counter_order->value;
					$today = date('Y-m-d');
					//-----------------------------------------------------
					$branch = Branch::findOne(['id' => $salesorder->branch_id]);
					$code = $branch->branch_code;//assigning branch wise sales order no
					//---------------------------------------------------
					if($salesorder->sales_order_no == "")
                    {
						$counter_order_no = Counterdailly::findOne("sales_order_no_".$code);
						if($counter_order_no == null)
						{
							$counter_order_no = new Counterdailly();
							$counter_order_no->field_name = "sales_order_no_".$code;
							if(!($flag = $counter_order_no->save(false)))
							{
								Yii::$app->getSession()->setFlash('error','error in saving counter');
								$transaction->rollBack();
								return $this->render('create', [
								'salesorder' => $salesorder,
								'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
								'salesorderinvoice' => $salesorderinvoice,
								'salespayment' => $salespayment,
								]);
							}
						}

						if($counter_order_no->day == $today)
						{
							$counter_order_no->value = $counter_order_no->value+1;
						}
						else
						{
							$counter_order_no->value = 1;
							$counter_order_no->day = $today;
						}
						$salesorder->sales_order_no = "SO".$code.date('ymd').$counter_order_no->value;
						$counter_order_no->save(false);
					}

					/*if($salesorder->branch_id=="")
					{
						$salesorder->branch_id = 1;
					}*/
					$salesorder->sales_order_updated_by = Yii::$app->user->identity->username;
					$salesorder->sales_order_updated_on = date('Y-m-d H:i:s');
					$salesorder->created_date = date('Y-m-d');
					$salesorder->sales_order_update_ops = "CRT";

					if(!($flag = ($salesorder->save(false) && $counter_order->save(false))))
					{
						Yii::$app->getSession()->setFlash('error','error in saving counter');
						$transaction->rollBack();
						return $this->render('create', [
							'salesorder' => $salesorder,
							'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
							'salesorderinvoice' => $salesorderinvoice,
							'salespayment' => $salespayment,
						]);
					}
					//End for salesorder....
					if($salesorder->sales_order_transport_charge=="" || $salesorder->sales_order_transport_charge==NULL){
						$salesorder->sales_order_transport_charge = 0;
					}
					$total_discount_price_without_tax = 0;
					$total_discount_price_with_tax = 0;
					$total_sales_item_price_with_tax = 0;

					foreach ($salesitem as $item)
					{
						//start for salesitem....
						$counter_item=Counter::findOne("sales_item");
						$counter_item->value = $counter_item->value+1;
						$item->id = $counter_item->value;
						$item->sales_order_id = $salesorder->id;
						$default=Itemuom::findOne(['item_id'=>$item->item_id,'uom_id'=>$item->sales_item_uom]);
						//$price=$this->get_salesprice_tax($item->item_id,$item->sales_item_uom);
						$itemdetail=Item::findOne($item->item_id);

						$item->sales_item_price_with_tax = $default->item_sales_price;
						//for accounting transaction
						$total_sales_item_price_with_tax = $total_sales_item_price_with_tax + ($item->sales_item_price_with_tax * $item->sales_item_qty);

						if($item->sales_item_discount_price_with_tax=="" || $item->sales_item_discount_price_with_tax == NULL)
						{
							$item->sales_item_discount_price_with_tax = $item->sales_item_price_with_tax;
						}   
						$item->sales_item_discount_price = $this->get_salesprice_by_totalprice_itemtype($item->sales_item_discount_price_with_tax,$itemdetail->item_type_id);
						//for accounting transaction
						$total_discount_price_with_tax = $total_discount_price_with_tax + ($item->sales_item_discount_price_with_tax * $item->sales_item_qty);
						// $total_discount = ($total_sales_item_price_with_tax - $total_discount_price_with_tax) + $salesorder->sales_order_discount_amt;
						$total_discount = $salesorder->sales_order_discount_amt;

						$item->sales_item_cost_price = $default->item_cost_price;
						$item->sales_item_updated_on = date('Y-m-d H:i:s');
						$item->sales_item_updated_by = Yii::$app->user->identity->username;
						$item->sales_item_update_ops = "CRE";
						

						if(!($flag = ($item->save(false) && $counter_item->save(false))))
						{
							Yii::$app->getSession()->setFlash('error','error in saving counter');
							$transaction->rollBack();
							return $this->render('create', [
							'salesorder' => $salesorder,
							'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
							'salesorderinvoice' => $salesorderinvoice,
							'salespayment' => $salespayment,
							]);
						}
						//end for salesitem....


						//start for sales-item tax
						$total_tax = 0;
						if($taxes = Itemtax::findAll(['item_type_id'=>$itemdetail->item_type_id]))
						{
							foreach($taxes as $item_tax)
							{
								$sales_item_tax = new Salesitemtax;
								$counter_sales_item_tax = new Counter;
								$counter_sales_item_tax = Counter::findOne("sales_item_tax");
								$counter_sales_item_tax->value = $counter_sales_item_tax->value+1;
								$sales_item_tax->id = $counter_sales_item_tax->value;
								$sales_item_tax->sales_item_id = $item->id;
								$sales_item_tax->tax_id = $item_tax->item_tax_id;
								$sales_item_tax->tax_amount = ($item_tax->item_tax_value * $item->sales_item_discount_price * $item->sales_item_qty)/100;
								$total_tax = $total_tax + $sales_item_tax->tax_amount;
								$sales_item_tax->sales_order_id = $salesorder->id;
								if(!($flag = ($sales_item_tax->save(false) && $counter_sales_item_tax->save(false))))
								{
									Yii::$app->getSession()->setFlash('error','error in saving counter');
									$transaction->rollBack();
									return $this->render('create', [
									'salesorder' => $salesorder,
									'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
									'salesorderinvoice' => $salesorderinvoice,
									'salespayment' => $salespayment,
									]);
								}
							}
						}
                            // end for sales-item tax
                    }
					//start for invoice....
					if($salesorder->sales_order_status == 'NEW')
					{
						$counter_invoice=Counter::findOne("sales_invoice");
						$counter_invoice->value = $counter_invoice->value+1;
						$salesorderinvoice->id = $counter_invoice->value;
						//$salesorderinvoice->id = $counter_invoice->value;
						$salesorderinvoice->sales_order_id = $salesorder->id;
						$salesorderinvoice->sales_order_invoice_amount = $salesorder->sales_order_net_total;

						if(!($flag = ($salesorderinvoice->save(false) && $counter_invoice->save(false))))
						{
							Yii::$app->getSession()->setFlash('error','error in saving counter');
							$transaction->rollBack();
							return $this->render('create', [
									'salesorder' => $salesorder,
									'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
									'salesorderinvoice' => $salesorderinvoice,
									'salespayment' => $salespayment,
							]);
						}
						//end for invoice....

						//start for payment....
						$counter_payment=Counter::findOne("sales_payment");
						$counter_payment->value = $counter_payment->value+1;
						$salespayment->id = $counter_payment->value;
						$salespayment->sales_order_invoice_id = $salesorderinvoice->id;
						$salespayment->sales_payment_date = date('Y-m-d');
						$salespayment->sales_payment_updated_by = Yii::$app->user->identity->username;
						$salespayment->sales_payment_updated_on = date('Y-m-d H:i:s');
						$salespayment->sales_payment_update_ops = "UPD";

                        if(!($flag = ($salespayment->save(false) && $counter_payment->save(false))))
                        {
							Yii::$app->getSession()->setFlash('error','error in saving counter');
							$transaction->rollBack();
							return $this->render('create', [
									'salesorder' => $salesorder,
									'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
									'salesorderinvoice' => $salesorderinvoice,
									'salespayment' => $salespayment,
							]);
						}
                            //end for payment....
                    }

					if($flag)
					{
						$transaction->commit();
						return $this->redirect(['view', 'id' =>$salesorder->id]);
					}else
					{
					   $transaction->rollBack();
						return $this->render('create', [
							'salesorder' => $salesorder,
							'salesitem' => $salesitem,
							'salesorderinvoice' => $salesorderinvoice,
							'salespayment' => $salespayment,
							]);

					}                       
                }
				catch (Exception $e)
				{
					$transaction->rollBack();
				   return $this->render('create', [
					'salesorder' => $salesorder,
					'salesitem' => $salesitem,
					'salesorderinvoice' => $salesorderinvoice,
					'salespayment' => $salespayment,
					]);
				}
			}
			else
			{
				//invalid data....
				return $this->render('create', [
				'salesorder' => $salesorder,
				'salesitem' => $salesitem,
				'salesorderinvoice' => $salesorderinvoice,
				'salespayment' => $salespayment,
				]);
			}
        }
      /*   else
		{
			//render to default page when data is not set...............
			return $this->render('create', [
			'salesorder' => $salesorder,
			'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
			'salesorderinvoice' => $salesorderinvoice,
			'salespayment' => $salespayment,
			]);
		} */
    }
	 
	// Insert Into online database for marketing app
	public function actionInsertType() {
		$types = Itemtype::find()->all();
		foreach ( $types as $type ) {
			$sales = Yii::$app->db2->createCommand('INSERT INTO product_type ( name, description, status ) VALUES ( "'.$type->item_type.'", "'.$type->item_type_desc.'", "Y" )');
			$test = $sales->execute();
			if ( $test ) {
				echo 'boom';
			} else {
				echo 'foos';
			}
		}
		return true;  //INSERT INTO `tbl_user` (`name`, `email`) VALUES (:name, :email)
	}
	
	public function actionInsertProduct() {
		$types = Item::find()->all();
		foreach ( $types as $type ) {
			$sales = Yii::$app->db2->createCommand('INSERT INTO product ( product_type_id, name, details, status ) VALUES ( "'.$type->item_type_id.'", "'.$type->item_code.'", "'.$type->item_desc.'", "Y" )');
			$test = $sales->execute();
			if ( $test ) {
				echo 'boom ';
			} else {
				echo 'foos ';
			}
		}
		return true;  //INSERT INTO `tbl_user` (`name`, `email`) VALUES (:name, :email)
	}
	
	public function actionTruck($id) {
		$truck = Truck::findOne(['id' => $id]);
		return $truck->registration_no;
		//return 1;
	}
	
	public function actionTruckDriver($id) {
		$truck = Truck::findOne(['registration_no' => $id]);
		$truckAssign = TruckAssign::find()->where(['truck_id' => $truck->id])->all();
		$countTruck = TruckAssign::find()->where(['truck_id' => $truck->id])->count();
		//return $truck;
		if ( $countTruck > 0 ) {
			echo '<option value="" selected="selected">--Select Driver--</option>';
			foreach ( $truckAssign as $truck ) {
				echo '<option value="' . $truck->driver_id . '">' . $truck->driver->driver_name . '</option>';
			}
		} else {
			echo '<option value="" selected="selected"></option>';
		}
		//return 1;
	}

	// calculate dealer quantity discount

	private function getDealerPriceRule($itemId, $clientType, $quantity, $orderDate)
	{
		$orderDate = date('Y-m-d', strtotime($orderDate));

		return Yii::$app->db->createCommand("
			SELECT *
			FROM dealer_quantity_discount
			WHERE product_id = :product_id
			AND client_type = :client_type
			AND is_active = 1
			AND :quantity BETWEEN min_quantity AND max_quantity
			AND :order_date BETWEEN start_date AND end_date
			ORDER BY id DESC
			LIMIT 1
		")
		->bindValue(':product_id', (int)$itemId)
		->bindValue(':client_type', trim($clientType))
		->bindValue(':quantity', (float)$quantity)
		->bindValue(':order_date', $orderDate)
		->queryOne();
	}
}
