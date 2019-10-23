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

use app\modules\sales\models\Entries;
use app\modules\sales\models\Entryitems;
use app\modules\sales\models\Entrytypes;
use app\modules\setup\models\Ledgers;
use app\modules\setup\models\Branch;
use app\modules\stockDelivery\models\StockDelivery;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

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
        $searchModel = new SalesOrderOnlineSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single SalesOrderOnline model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
		$model = SalesOrderOnline::findOne($id);
		 //$model = $this->findModel($id);
		$salesItemDetail = SalesItemOnline::find()->where(['sales_order_id' => $id])->all();
		$salesItemCount = SalesItemOnline::find()->where(['sales_order_id' => $id])->count();
		
		$salesorder = new Salesorder();
        //$salesorder->status = $status;
        $salesitem = [new SalesItemOnlineTemp];
		$salesitem = SalesItemOnlineTemp::find()->where(['sales_order_id' => $id])->all();
		
		foreach ( $salesitem as $sales ) {
			$sales->item_id = $sales->product_id;
			$sales->item_name = $sales->product_id;
			$sales->sales_item_qty = $sales->quantity;
			
		}
		
		if ( isset($_GET['status']) ) {
			$branch_id = $_GET['status'];
			foreach ( $salesitem as $sales ) {
				$product_id = $sales->product_id;
				$item = Item::findOne(['id' => $product_id]);
				$uom_id = $item->item_def_uom;
				$uom = Uom::findOne(['id' => $uom_id ]);
				if( $uom_id == 0 || $uom_id == "0" ) {
					$uom_id = $item->item_def_uom;
				}
				if($itemuom = Itemuom::findOne(['item_id' =>$product_id, 'uom_id'=> $uom_id])) {
					$sales_price = $itemuom->item_sales_price;
				} else {
					$sales_price = 0;
				}
				$tax = $this->getTax($product_id);
				$stock = $this->getStock($product_id,$uom_id,$branch_id);
				$reserve = $this->getReserve($product_id,$uom_id,$branch_id);
				//$temp=array($sales_price,$tax,$stock,$reserve);
				
				
				
				$sales->sales_item_uom = $uom->id;
				$sales->sales_uom = $uom->id;
				$sales->stock = $stock;
				$sales->reserve = $reserve;
				$sales->sales_item_price_with_tax = $sales_price;
				
			}
		}
		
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
		
		if ($salesorder->load(Yii::$app->request->post())) {
			$salespayment->load(Yii::$app->request->post());

			$salesitem = Model::createMultiple(SalesItemOnlineTemp::classname());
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
			$counter_order->value = $counter_order->value + 1;
			$counter_order->save(false);
			$salesorder->id = $counter_order->value;
			$today=date('Y-m-d');
			//-----------------------------------------------------
			$branch = Branch::findOne(['id' => $salesorder->branch_id]);
			$code = $branch->branch_code;//assigning branch wise sales order no
			//---------------------------------------------------
			$counter_order_no = Counterdailly::findOne("sales_order_no_".$code);
			if($counter_order_no == null) {
				$counter_order_no = new Counterdailly();
				$counter_order_no->field_name = "sales_order_no_".$code;
				if(!($flag = $counter_order_no->save(false))) {
					Yii::$app->getSession()->setFlash('error','error in saving counter');
					//$transaction->rollBack();
					return $this->render('view', [
					'model' => $model,
					'salesItem' => $salesItem,
					'salesorder' => $salesorder,
				]);
				}
			}
			if($counter_order_no->day==$today) {
				$counter_order_no->value = $counter_order_no->value+1;
			} else {
				$counter_order_no->value = 1;
				$counter_order_no->day = $today;
			}
			$salesorder->sales_order_no = "SO".$code.date('ymd').$counter_order_no->value;
			$counter_order_no->save(false);
			
			$salesorder->sales_order_status = 'NEW';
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
						
						$salesModel = new Salesitem();
						
						$salesModel->id = $counter_item->value;
						$salesModel->sales_order_id = $salesorder->id;
						
						///////////////////////////////////////////
						
						$salesModel->item_id = $item->item_id;
						$salesModel->sales_item_uom = $item->sales_item_uom;
						$salesModel->sales_item_qty = $item->sales_item_qty;
						
						///////////////////////////////////////////
						
						$default = Itemuom::findOne(['item_id'=>$item->item_id,'uom_id'=>$item->sales_item_uom]);
						//$price=$this->get_salesprice_tax($item->item_id,$item->sales_item_uom);
						$itemdetail=Item::findOne($item->item_id);

						
						
						$salesModel->sales_item_price_with_tax = $default->item_sales_price;
						//for accounting transaction
						$total_sales_item_price_with_tax = $total_sales_item_price_with_tax + ($item->sales_item_price_with_tax * $item->sales_item_qty);
						
						if($item->sales_item_discount_price_with_tax=="" || $item->sales_item_discount_price_with_tax == NULL)
						{
							$salesModel->sales_item_discount_price_with_tax = $item->sales_item_price_with_tax;
						}   
						
						//////////////////
						$salesModel->sales_item_discount_price_with_tax = $item->sales_item_price_with_tax;
						////////////
						
						$salesModel->sales_item_discount_price = $this->get_salesprice_by_totalprice_itemtype($item->sales_item_discount_price_with_tax,$itemdetail->item_type_id);
						//for accounting transaction
						$total_discount_price_with_tax = $total_discount_price_with_tax + ($item->sales_item_discount_price_with_tax * $item->sales_item_qty);
						// $total_discount = ($total_sales_item_price_with_tax - $total_discount_price_with_tax) + $salesorder->sales_order_discount_amt;
						$total_discount = $salesorder->sales_order_discount_amt;
						
						$salesModel->sales_item_cost_price = $default->item_cost_price;
						$salesModel->sales_item_updated_on = date('Y-m-d H:i:s');
						$salesModel->sales_item_updated_by = Yii::$app->user->identity->username;
						$salesModel->sales_item_update_ops = "CRE";
						
						//$salesModel->save(false);
						
						if(!($flag = ($salesModel->save(false) && $counter_item->save(false))))
						{
							Yii::$app->getSession()->setFlash('error','error in saving counter');
							$transaction->rollBack();
							return $this->render('view', [
								'model' => $model,
								'salesItemDetail' => $salesItemDetail,
								'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
								'salesorder' => $salesorder,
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
								
								/* echo  $item->sales_item_discount_price;
								exit(); */
								
								$sales_item_tax->tax_amount = ($item_tax->item_tax_value * $salesModel->sales_item_discount_price * $item->sales_item_qty)/100;
								$total_tax = $total_tax + $sales_item_tax->tax_amount;
								$sales_item_tax->sales_order_id = $salesorder->id;
								if(!($flag = ($sales_item_tax->save(false) && $counter_sales_item_tax->save(false))))
								{
									Yii::$app->getSession()->setFlash('error','error in saving counter');
									$transaction->rollBack();
									return $this->render('view', [
										'model' => $model,
										'salesItemDetail' => $salesItemDetail,
										'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
										'salesorder' => $salesorder,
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
						
						echo $salesorderinvoice->sales_order_invoice_amount;
						exit();

						if(!($flag = ($salesorderinvoice->save(false) && $counter_invoice->save(false))))
						{
							Yii::$app->getSession()->setFlash('error','error in saving counter');
							$transaction->rollBack();
							return $this->render('view', [
										'model' => $model,
										'salesItemDetail' => $salesItemDetail,
										'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
										'salesorder' => $salesorder,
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
							return $this->render('view', [
										'model' => $model,
										'salesItemDetail' => $salesItemDetail,
										'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
										'salesorder' => $salesorder,
										'salespayment' => $salespayment,
									]);
										
						}
                            //end for payment....
                    }

					if($flag)
					{
						$transaction->commit();
						return $this->redirect(['/sales/salesorder/view', 'id' =>$salesorder->id]);
					}else
					{
					   $transaction->rollBack();
						return $this->render('view', [
										'model' => $model,
										'salesItemDetail' => $salesItemDetail,
										'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
										'salesorder' => $salesorder,
										'salespayment' => $salespayment,
									]);
										

					}

                        
                }
				catch (Exception $e)
				{
					$transaction->rollBack();
				   return $this->render('view', [
										'model' => $model,
										'salesItemDetail' => $salesItemDetail,
										'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
										'salesorder' => $salesorder,
										'salespayment' => $salespayment,
									]);
										
				}
			}
			else
			{
				//invalid data....
				return $this->render('view', [
										'model' => $model,
										'salesItemDetail' => $salesItemDetail,
										'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
										'salesorder' => $salesorder,
										'salespayment' => $salespayment,
									]);
										
			}
			//return $this->redirect(['/sales/salesorder/view', 'id' =>$salesorder->id]);
        } else {
		
			return $this->render('view', [
				'model' => $model,
				'salesItemDetail' => $salesItemDetail,
				'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
				'salesorder' => $salesorder,
				'salespayment' => $salespayment,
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
}
