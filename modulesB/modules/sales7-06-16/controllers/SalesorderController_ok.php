<?php
namespace app\modules\sales\controllers;
use Yii;
use app\modules\sales\models\Salesorder;
use app\modules\sales\models\SalesorderSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

use app\modules\sales\models\Item;
use app\modules\sales\models\Uom;
use app\modules\sales\models\Itemuom;
use app\modules\sales\models\Itemtype;
use app\modules\sales\models\Salesitem;
use app\modules\sales\models\Salesitemtax;
use app\modules\sales\models\Salesorderinvoice;
use app\modules\sales\models\Salespayment;
use app\modules\sales\models\Counter;
use app\modules\sales\models\Counterupdate;
use app\modules\sales\models\Itemtax;
use app\modules\sales\models\Model;
use app\modules\sales\models\Stock;
use app\modules\sales\models\Counterdailly;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;
use app\modules\sales\models\Reserveditem;
use app\modules\sales\models\Reserve;
use yii\filters\AccessControl;
use app\modules\sales\models\Customer;

use app\modules\sales\models\Entries;
use app\modules\sales\models\Entryitems;
use app\modules\sales\models\Entrytypes;
use app\modules\setup\models\Ledgers;

/**
 * SalesorderController implements the CRUD actions for Salesorder model.
 */
class SalesorderController extends Controller
{
/*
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
*/

    /**
     * Lists all Salesorder models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SalesorderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Salesorder model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionPrint($id)
    {
        return $this->render('print', [
            'model' => $this->findModel($id),
        ]);
    }
    /**
     * Creates a new Salesorder model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $salesorder = new Salesorder();
		//$salesorder->status = $status;
        $salesitem = [new Salesitem];
        $salesorderinvoice = new Salesorderinvoice();
        $salespayment = new Salespayment();
        $counter_order= new Counter();
		$counter_item= new Counter();
		$counter_payment= new Counter();
		$counter_invoice= new Counter();
		
		if(isset($_GET['id']))
			{
			$oid=$_GET['id'];
			$salesorder = Salesorder::findOne(['sales_order_no'=>$oid]);
        	$salesitem = $salesorder->salesItems;
			}

		if(isset($_GET['s']))
			{
			$status = $_GET['s'];
			if($status=='rsv' || $status=='RSV')
				$salesorder->sales_order_status = 'RSV';
			else 
				$salesorder->sales_order_status = 'SUB';
			}
		else {
			$salesorder->sales_order_status = 'SUB';
			}
			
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
                try {
                	//start for salesorder....
                	$counter_order=Counter::findOne("sales_order");
                	$counter_order->value = $counter_order->value+1;
                	$salesorder->id = $counter_order->value;
					$today=date('Y-m-d');
                	$counter_order_no=Counterdailly::findOne("sales_order_no");
					if($counter_order_no->day==$today)
						{
						$counter_order_no->value = $counter_order_no->value+1;
						}
					else
						{
						$counter_order_no->value = 1;
						$counter_order_no->day = $today;
						}
					$salesorder->sales_order_no="SOR".date('dmy').$counter_order_no->value;
					
                    if($salesorder->branch_id=="")
	            		{
	            		$salesorder->branch_id = 1;
	            		}
					$salesorder->sales_order_updated_by = "ADMIN";
                    $salesorder->sales_order_updated_on = date('Y-m-d H:i:s');
					$salesorder->sales_order_update_ops = "CRT";
					
                    $salesorder->save(false);
                    $counter_order->save(false);
					$counter_order_no->save(false);
                	//End for salesorder....
                	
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
						//for transaction
						$total_sales_item_price_with_tax = $total_sales_item_price_with_tax + ($item->sales_item_price_with_tax * $item->sales_item_qty);
						
						if($item->sales_item_discount_price_with_tax=="" || $item->sales_item_discount_price_with_tax == NULL)
							$item->sales_item_discount_price_with_tax = $item->sales_item_price_with_tax;
						$item->sales_item_discount_price = $this->get_salesprice_by_totalprice_itemtype($item->sales_item_discount_price_with_tax,$itemdetail->item_type_id);
						//for transaction
						$total_discount_price_with_tax = $total_discount_price_with_tax + ($item->sales_item_discount_price_with_tax * $item->sales_item_qty);
						$total_discount = ($total_sales_item_price_with_tax - $total_discount_price_with_tax) + $salesorder->sales_order_discount_amt;
												
						$item->sales_item_cost_price = $default->item_cost_price;
                    	$item->sales_item_updated_on = date('Y-m-d H:i:s');
                    	$item->sales_item_updated_by = "Guest";
                    	$item->sales_item_update_ops = "CRE";

                        $item->save(false);
                        $counter_item->save(false);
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
									$sales_item_tax->tax_id = $item_tax->id;
									$sales_item_tax->tax_amount = ($item_tax->item_tax_value * $item->sales_item_discount_price * $item->sales_item_qty)/100;
									$total_tax = $total_tax + $sales_item_tax->tax_amount;
									$sales_item_tax->sales_order_id = $salesorder->id;
				                    $sales_item_tax->save(false);
				                    $counter_sales_item_tax->save(false);									
								}
							}
                		// end for sales-item tax
                    	}
                	//start for invoice....
                	if($salesorder->sales_order_status == 'SUB')
						{
	                    $counter_invoice=Counter::findOne("sales_invoice");
	                	$counter_invoice->value = $counter_invoice->value+1;
	                	$salesorderinvoice->id = $counter_invoice->value;
	                    //$salesorderinvoice->id = $counter_invoice->value;
	                    $salesorderinvoice->sales_order_id = $salesorder->id;
	                    $salesorderinvoice->sales_order_invoice_amount = $salesorder->sales_order_net_total;
	
	                    $salesorderinvoice->save(false);
	                    $counter_invoice->save(false);
	                	//end for invoice....
	
	                	//start for payment....
		                $counter_payment=Counter::findOne("sales_payment");
		                $counter_payment->value = $counter_payment->value+1;
		                $salespayment->id = $counter_payment->value;
	                    $salespayment->id = $counter_payment->value;
	                    $salespayment->sales_order_invoice_id = $salesorderinvoice->id;
						$salespayment->sales_payment_date = date('Y-m-d');
						$salespayment->sales_payment_updated_by = "ADMIN";
	                    $salespayment->sales_payment_updated_on = date('Y-m-d H:i:s');
						$salespayment->sales_payment_update_ops = "UPD";
	                    
	                    $salespayment->save(false);
	                    $counter_payment->save(false);
	                	//end for payment....
	                	}
					
           	      	$transaction->commit();
		                //for accouting...
		                $customer = Customer::findOne($salesorder->customer_id);
		                $customer_ledger = Ledgers::findOne(['name'=>$customer->customer_name]);
		                $entries = new Entries();
						$entry_type = Entrytypes::FindOne(['label' => 'journal']);
						$entries->insert_entries($entry_type->id,$total_sales_item_price_with_tax,$salesorder->sales_order_remarks,$salesorder->sales_order_no);
						if($entries->save())
							{
							$entries_item1= new Entryitems;
							$entries_item2= new Entryitems;
							$entries_item3= new Entryitems;
			                $sales_ledger = Ledgers::FindOne(['code' => "2000"]);
			                $tax_ledger = Ledgers::FindOne(['code' => "TAX"]);
			                //$debitLedger = Ledgers::FindOne(['code' => 'custo']);
	
							$entries_item1->insert_entry_item($entries->id,$customer_ledger->id,$total_discount_price_with_tax,"D");
							$total_sales_amt = $total_discount_price_with_tax - $total_tax;
							$entries_item2->insert_entry_item($entries->id,$sales_ledger->id,$total_sales_amt,"C");
							$entries_item3->insert_entry_item($entries->id,$tax_ledger->id,$total_tax,"C");
							}
						if($total_sales_item_price_with_tax > $total_discount_price_with_tax || $salesorder->sales_order_discount_amt > 0)
							{
							$discount_entries = new Entries();
							$discount_ledger = Ledgers::FindOne(['code' => 'DISCOUNT']);
							//for discount accounting
							$entry_type = Entrytypes::FindOne(['label' => 'journal']);
							$discount_entries->getCreateEntries($entry_type->id,$total_discount,$salesorder->sales_order_remarks,$salesorder->sales_order_no,$customer_ledger->id,$discount_ledger->id);

							}
						if( $salespayment->sales_payment_amt > 0)
							{
							$payment_entries = new Entries();
							if($salespayment->sales_payment_mode=="CASH")
		                		{
		                		$cash_ledger = Ledgers::FindOne(['code' => 'Cash']);
		                		}
		                	else
		                		{
		                		$cash_ledger = Ledgers::FindOne(['code' => 'Bank']);
		                		}
							//for payment accounting
							$entry_type2 = Entrytypes::FindOne(['label' => 'receipt']);
							$payment_entries->getCreateEntries($entry_type2->id,$salespayment->sales_payment_amt,$salesorder->sales_order_remarks,$salesorder->sales_order_no,$customer_ledger->id,$cash_ledger->id);

							}
                  	return $this->redirect(['view', 'id' =>$salesorder->id]);
                	}
                catch (Exception $e) {
                    $transaction->rollBack();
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
        else {
        	//render to default page when data is not set...............
            return $this->render('create', [
                'salesorder' => $salesorder,
                'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
            	'salesorderinvoice' => $salesorderinvoice,
            	'salespayment' => $salespayment,                
            ]);
        }
    }

    /**
     * Updates an existing Salesorder model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $salesorderinvoice = new Salesorderinvoice();
        $salespayment = new Salespayment();
        $counter_order= new Counter();
		$counter_item= new Counter();
		$counter_payment= new Counter();
		$counter_invoice= new Counter();
		$counter_update= new Counterupdate();		

			$salesorder = Salesorder::findOne($id);
        	$salesitem = $salesorder->salesItems;
			$new_salesorder = new Salesorder();

		if(isset($_GET['s']))
			$status = $_GET['s'];	
		else
			$status = 'SUB';
		
		$salesorder->sales_order_status = 'SUB';
			
        if($new_salesorder->load(Yii::$app->request->post()))
        	{
        	$salespayment->load(Yii::$app->request->post());
			if($status=='SUB')
				{
				$temp_oid = explode("_",$new_salesorder->sales_order_no);
				if(Counterupdate::findOne(['field_name'=>'sales_order_no','id_name'=>$temp_oid[0]]))
					{
					$counter_update = Counterupdate::findOne(['field_name'=>'sales_order_no','id_name'=>$temp_oid[0]]);
					$counter_update->value = $counter_update->value + 1;
					}
				else 
					{
					$counter_update->field_name = "sales_order_no";
					$counter_update->id_name = $temp_oid[0];
					$counter_update->value = 1;
					}
				$new_salesorder->sales_order_no = $temp_oid[0]."_".$counter_update->value;
				}
			
			$salesitem = Model::createMultiple(Salesitem::classname());
            Model::loadMultiple($salesitem, Yii::$app->request->post());
            $valid = $new_salesorder->validate();
            $valid = Model::validateMultiple($salesitem) && $valid;
            //$valid = $salesitem->validate() && $valid;
            if ($valid)
            	{            	
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                	//start for salesorder....
                	$counter_order=Counter::findOne("sales_order");
                	$counter_order->value = $counter_order->value+1;
                	$new_salesorder->id = $counter_order->value;

                    if($new_salesorder->branch_id=="")
	            		{
	            		$new_salesorder->branch_id = 1;
	            		}
					
					$new_salesorder->sales_order_updated_by = "ADMIN";
                    $new_salesorder->sales_order_updated_on = date('Y-m-d H:i:s');
					$new_salesorder->sales_order_update_ops = "UPD";
					
                    $new_salesorder->save(false);
                    $counter_order->save(false);
					$counter_update->save(false);
                	//End for salesorder....
                	
                    foreach ($salesitem as $item)
                    	{
                		//start for salesitem....
		                $counter_item=Counter::findOne("sales_item");
		                $counter_item->value = $counter_item->value+1;
		                $item->id = $counter_item->value;
						$item->sales_order_id = $new_salesorder->id;
                    	$default=Itemuom::findOne(['item_id'=>$item->item_id,'uom_id'=>$item->sales_item_uom]);
                    	//$price=$this->get_salesprice_tax($item->item_id,$item->sales_item_uom);
						$itemdetail=Item::findOne($item->item_id);
						$item->sales_item_price_with_tax = $default->item_sales_price;
						
						if($item->sales_item_discount_price_with_tax=="" || $item->sales_item_discount_price_with_tax == NULL)
							$item->sales_item_discount_price_with_tax = $item->sales_item_price_with_tax;
						$item->sales_item_discount_price = $this->get_salesprice_by_totalprice_itemtype($item->sales_item_discount_price_with_tax,$itemdetail->item_type_id);

						$item->sales_item_cost_price = $default->item_cost_price;
                    	$item->sales_item_updated_on = date('Y-m-d H:i:s');
                    	$item->sales_item_updated_by = "Guest";
                    	$item->sales_item_update_ops = "CRE";

                        $item->insert(false);
                        $counter_item->save(false);
                		//end for salesitem....
                		
                		
                		//start for sales-item tax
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
									$sales_item_tax->tax_id = $item_tax->id;
									$sales_item_tax->tax_amount = ($item_tax->item_tax_value * $item->sales_item_discount_price * $item->sales_item_qty)/100;
									$sales_item_tax->sales_order_id = $new_salesorder->id;
				                    $sales_item_tax->insert(false);
				                    $counter_sales_item_tax->save(false);									
								}
							}
                		// end for sales-item tax
                    	}
                	//start for invoice....
                    $counter_invoice=Counter::findOne("sales_invoice");
                	$counter_invoice->value = $counter_invoice->value+1;
                	$salesorderinvoice->id = $counter_invoice->value;
                    //$salesorderinvoice->id = $counter_invoice->value;
                    $salesorderinvoice->sales_order_id = $new_salesorder->id;
                    $salesorderinvoice->sales_order_invoice_amount = $salesorder->sales_order_net_total;

                    $salesorderinvoice->insert(false);
                    $counter_invoice->save(false);
                	//end for invoice....

                	//start for payment....
	                $counter_payment=Counter::findOne("sales_payment");
	                $counter_payment->value = $counter_payment->value+1;
	                $salespayment->id = $counter_payment->value;
                    $salespayment->id = $counter_payment->value;
                    $salespayment->sales_order_invoice_id = $salesorderinvoice->id;
					$salespayment->sales_payment_date = date('Y-m-d');
					$salespayment->sales_payment_updated_by = "ADMIN";
                    $salespayment->sales_payment_updated_on = date('Y-m-d H:i:s');
					$salespayment->sales_payment_update_ops = "UPD";
					
                    $salespayment->insert(false);
                    $counter_payment->save(false);
                	//end for payment....

           	      	$transaction->commit();
                  	return $this->redirect(['view', 'id' =>$new_salesorder->id]);
                	}
                catch (Exception $e) {
                    $transaction->rollBack();
                	}
            	}
			else
				{
				//invalid data....
            	return $this->render('create', [
            	    'salesorder' => $new_salesorder,
            	    'salesitem' => $salesitem,
            	    'salesorderinvoice' => $salesorderinvoice,
            	    'salespayment' => $salespayment,
            		]);
				}
            }
        else {
        	//render to default page when data is not set...............
            return $this->render('create', [
                'salesorder' => $salesorder,
                'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
            	'salesorderinvoice' => $salesorderinvoice,
            	'salespayment' => $salespayment,                
            ]);
        }
    }




    public function actionReservesales($id)
    {
        $salesorderinvoice = new Salesorderinvoice();
        $salespayment = new Salespayment();
        $counter_order= new Counter();
		$counter_item= new Counter();
		$counter_payment= new Counter();
		$counter_invoice= new Counter();
		$counter_update= new Counterupdate();		

			$salesorder = Salesorder::findOne($id);
        	$salesitem = $salesorder->salesItems;
		
		$salesorder->sales_order_status = 'SUB';
			
        if($salesorder->load(Yii::$app->request->post()))
        	{
        	$salespayment->load(Yii::$app->request->post());
			$oldIDs = ArrayHelper::map($salesitem, 'id', 'id');
			$salesitem = Model::createMultiple(Salesitem::classname());
            Model::loadMultiple($salesitem, Yii::$app->request->post());
			$deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($salesitem, 'id', 'id')));
			
            $valid = $salesorder->validate();
            $valid = Model::validateMultiple($salesitem) && $valid;
            //$valid = $salesitem->validate() && $valid;
            if ($valid)
            	{            	
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                	//start for salesorder....
                    if($salesorder->branch_id=="")
	            		{
	            		$salesorder->branch_id = 1;
	            		}
					
					$salesorder->sales_order_updated_by = "ADMIN";
                    $salesorder->sales_order_updated_on = date('Y-m-d H:i:s');
					$salesorder->sales_order_update_ops = "UPD";
					
                    $salesorder->save(false);
                    //$counter_order->save(false);
					//$counter_update->save(false);
                	//End for salesorder....
                	
                    foreach ($salesitem as $item)
                    	{
                    	if (! empty($deletedIDs)) {
                            Salesitem::deleteAll(['id' => $deletedIDs]);
                        	}
                		//start for salesitem....
		                $counter_item=Counter::findOne("sales_item");
		                $counter_item->value = $counter_item->value+1;
		                $item->id = $counter_item->value;
						$item->sales_order_id = $salesorder->id;
                    	$default=Itemuom::findOne(['item_id'=>$item->item_id,'uom_id'=>$item->sales_item_uom]);
                    	//$price=$this->get_salesprice_tax($item->item_id,$item->sales_item_uom);
						$itemdetail=Item::findOne($item->item_id);
						$item->sales_item_price_with_tax = $default->item_sales_price;
						
						if($item->sales_item_discount_price_with_tax=="" || $item->sales_item_discount_price_with_tax == NULL)
							$item->sales_item_discount_price_with_tax = $item->sales_item_price_with_tax;
						$item->sales_item_discount_price = $this->get_salesprice_by_totalprice_itemtype($item->sales_item_discount_price_with_tax,$itemdetail->item_type_id);

						$item->sales_item_cost_price = $default->item_cost_price;
                    	$item->sales_item_updated_on = date('Y-m-d H:i:s');
                    	$item->sales_item_updated_by = "Guest";
                    	$item->sales_item_update_ops = "CRE";

                        $item->insert(false);
                        $counter_item->save(false);
                		//end for salesitem....
                		
                		
                		//start for sales-item tax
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
									$sales_item_tax->tax_id = $item_tax->id;
									$sales_item_tax->tax_amount = ($item_tax->item_tax_value * $item->sales_item_discount_price * $item->sales_item_qty)/100;
									$sales_item_tax->sales_order_id = $salesorder->id;
				                    $sales_item_tax->insert(false);
				                    $counter_sales_item_tax->save(false);									
								}
							}
                		// end for sales-item tax
                    	}
                	//start for invoice....
                    $counter_invoice=Counter::findOne("sales_invoice");
                	$counter_invoice->value = $counter_invoice->value+1;
                	$salesorderinvoice->id = $counter_invoice->value;
                    //$salesorderinvoice->id = $counter_invoice->value;
                    $salesorderinvoice->sales_order_id = $salesorder->id;
                    $salesorderinvoice->sales_order_invoice_amount = $salesorder->sales_order_net_total;

                    $salesorderinvoice->insert(false);
                    $counter_invoice->save(false);
                	//end for invoice....

                	//start for payment....
	                $counter_payment=Counter::findOne("sales_payment");
	                $counter_payment->value = $counter_payment->value+1;
	                $salespayment->id = $counter_payment->value;
                    $salespayment->id = $counter_payment->value;
                    $salespayment->sales_order_invoice_id = $salesorderinvoice->id;
                	if($salespayment->sales_payment_mode == NULL || $salespayment->sales_payment_mode == NULL)
						$salespayment->sales_payment_mode = "CASH";
					$salespayment->sales_payment_date = date('Y-m-d');
					$salespayment->sales_payment_updated_by = "ADMIN";
                    $salespayment->sales_payment_updated_on = date('Y-m-d H:i:s');
					$salespayment->sales_payment_update_ops = "UPD";
					
                    $salespayment->insert(false);
                    $counter_payment->save(false);
                	//end for payment....

           	      	$transaction->commit();
                  	return $this->redirect(['view', 'id' =>$salesorder->id]);
                	}
                catch (Exception $e) {
                    $transaction->rollBack();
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
        else {
        	//render to default page when data is not set...............
            return $this->render('create', [
                'salesorder' => $salesorder,
                'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
            	'salesorderinvoice' => $salesorderinvoice,
            	'salespayment' => $salespayment,                
            ]);
        }
    }
    /**
     * Deletes an existing Salesorder model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    
    public function actionCancel($id)
    {
    	$salesorder = $this->findModel($id);
		$salesorder->sales_order_status = 'CAN';
        $salesorder->save();
        $model_entries = Entries::find()->where(['reference' => $salesorder->sales_order_no])->orderBy('id')->all();

		foreach($model_entries as $entries)
			{
			$new_entries = new Entries();
			$old_entry_id = $entries->id;
			//$entries->id = NULL;
			$new_entries->entrytype_id = $entries->entrytype_id;
			$new_entries->dr_total = $entries->dr_total;
			$new_entries->cr_total = $entries->cr_total;

			$new_entries->date = date('Y-m-d');
			$new_entries->narration = "Cancelation of Sales";
			$new_entries->reference = $entries->reference."_C";
			$new_entries->save();
		    $model_entryitems = Entryitems::find()->where(['entry_id' => $old_entry_id])->orderBy('id')->all();
			foreach($model_entryitems as $entryitems)
				{
				$new_entryitems = new Entryitems();
				$new_entryitems->entry_id = $new_entries->id;
				$new_entryitems->ledger_id = $entryitems->ledger_id;
				$new_entryitems->amount = $entryitems->amount;

				if($entryitems->dc == "C")
					$new_entryitems->dc = "D";
				else
					$new_entryitems->dc = "C";
				$new_entryitems->reconciliation_date = date('Y-m-d');
				//$entryitems->id = NULL;
				$new_entryitems->save();
				}
			
			}
		//makes changes to the Acounting also
		//delete or update status of respective sales_order_invoice, sales payment, sales items, sales_item_tax, sales_return, sales return item, etc
        return $this->render('view',['id'=>$id, 'model'=>$salesorder]);
    }
 
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }


public function getStock($item_id,$uom_id,$branch_id) {
/*
    	if(Stock::find(['item_id'=>$item_id,'uom_id'=>$uom_id])->sum('quantity'))
			{
			return $stock = Stock::find()->where('item_id = '.$item_id.' AND uom_id = '.$uom_id)->sum('quantity');
			}
		else
			{
			return 0;
			}
*/
$connection = \Yii::$app->getDb();
$command = $connection->createCommand("SELECT SUM(quantity) as qty FROM stock,warehouse WHERE stock.warehouse_id=warehouse.id AND item_id=".$item_id." AND uom_id=".$uom_id." AND branch_id=".$branch_id);
$result = $command->queryScalar();
//return $result['qty'];
//return $result->qty;
//return $result.qty;
return $result;
//return 111;
}

public function getReserve($item_id,$uom_id,$branch_id) {
		$item = Item::findOne($item_id);
		$uom_id = $item->item_def_uom;
		$today = date('Y-m-d');
    	if(Reserveditem::find(['item_id'=>$item_id,'uom_id'=>$uom_id])->sum('quantity'))
			{
			//$reserve = Reserveditem::find(['item_id'=>$item_id,'uom_id'=>$uom_id])->joinWith('reserve')->sum('quantity');
				
			//$model1 = $connection->createCommand('SELECT SUM(quantity) as r FROM reserved_item, reserve WHERE reserved_id=reserve.id AND item_id=$item_id AND uom_id=$uom_id');
			//$reserve_temp = $model1->queryScalar();
			//$reserve = $reserve_temp['r'];
			$query = (new \yii\db\Query())->from('reserve, reserved_item')->where('reserved_id=reserve.id AND item_id='.$item_id.' AND uom_id='.$uom_id.' AND reserve_till_date >='.$today.' AND branch_id='.$branch_id);
			$reserve = $query->sum('quantity');
			}
		else
			{
			$reserve = 0;
			}
    	if(Salesitem::find(['item_id'=>$item_id,'sales_item_uom'=>$uom_id])->sum('sales_item_qty'))
			{
			$query1 = (new \yii\db\Query())->from('sales_order, sales_item')->where('sales_order_id=sales_order.id AND item_id='.$item_id.' AND sales_item_uom='.$uom_id.' AND branch_id='.$branch_id.' AND sales_order_status = "SUB"');
			$sold = $query1->sum('sales_item_qty');
			//$sold = 0;
			}
		else
			{
			$sold = 0;
			}
		return $total_reserve = $reserve + $sold;
		//return $reserve;
}

public function getTax($item_type_id)
	{
		if(Itemtax::findOne(['item_type_id'=>$item_type_id]))
			{
			return $total_tax = Itemtax::find()->where('item_type_id = '.$item_type_id)->sum('item_tax_value');
			}
		else
			{
			return 0;
			}
	}

    public function actionGetitemdetail($item_id,$uom_id,$branch_id)
    {
	$item = Item::findOne(['id'=>$item_id]);
    if($uom_id==0 || $uom_id=="0")
    	{
		$uom_id=$item->item_def_uom;
		}
    if($itemuom = Itemuom::findOne(['item_id'=>$item_id,'uom_id'=>$uom_id]))
		{
		$sales_price=$itemuom->item_sales_price;
		}
	else 
		{
		$sales_price=0;
		}
	$tax = $this->getTax($item->item_type_id);
	$stock = $this->getStock($item_id,$uom_id,$branch_id);
	$reserve = $this->getReserve($item_id,$uom_id,$branch_id);
	$temp=array($sales_price,$tax,$stock,$reserve);
    echo Json::encode($temp);
    }
	
	public function get_salesprice_tax($item_id,$uom_id)
    {
	$item = Item::findOne(['id'=>$item_id]);
    if($uom_id==0 || $uom_id=="0")
    	{
		$uom_id=$item->item_def_uom;
		}
    if($itemuom = Itemuom::findOne(['item_id'=>$item_id,'uom_id'=>$uom_id]))
		{
		$sales_price_with_tax=$itemuom->item_sales_price;
		}
	else 
		{
		$sales_price_with_tax=0;
		}
	$tax_pc = $this->getTax($item->item_type_id);
	$sales_price= ($sales_price_with_tax * 100)/($tax_pc + 100);
	$tax = ($tax_pc*$sales_price)/100;
	return $temp=array($sales_price,$tax);
    //echo Json::encode($temp);
    }
	
	public function get_salesprice_by_totalprice_itemtype($total_price,$item_type_id)
    {
	$tax_pc = $this->getTax($item_type_id);
	$sales_price= ($total_price * 100)/($tax_pc + 100);
	if($sales_price>0)
		{
		return $sales_price;
		}
	else {
		return 0;
		}
	//$tax = ($tax_pc*$sales_price)/100;
	//return $temp=array($sales_price,$tax);
    //echo Json::encode($temp);
    }
	
	
    public function actionChangeuom($item_id,$uom_id)
    {
    // function to find the Item details on select an item in sales order
    	$item = Item::findOne($item_id);
    	echo Json::encode($item);
    }

    public function actionUomlist($id)
    {
    	$items = new Itemuom;
		$item = Item::findOne($id);
		
    	$items = Itemuom::findAll(['item_id'=>$id]);
    	foreach($items as $i)
    		{
    		$d_uom = Uom::findOne($i->uom_id);
			if($item->item_def_uom==$i->uom_id)
    			echo '<option value="'.$i->uom_id.'" selected="select">'.$d_uom->uom_code.'</option>';
			else
				echo '<option value="'.$i->uom_id.'">'.$d_uom->uom_code.'</option>';
    		}
    }

    /**
     * Finds the Salesorder model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Salesorder the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Salesorder::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
