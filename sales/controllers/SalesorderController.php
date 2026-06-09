<?php
namespace app\modules\sales\controllers;
use Yii;
use app\modules\sales\models\Salesorder;
use app\modules\sales\models\SalesorderSearch;
use app\modules\sales\models\SalesOrderOnline;
use app\modules\sales\models\SalesOrderOnlineSearch;
use app\modules\sales\models\SalesItemOnline;
 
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
use app\modules\setup\models\Branch;
use app\modules\setup\models\FinancialYear;
use app\modules\stockDelivery\models\StockDelivery;
use kartik\mpdf\Pdf;

use yii\data\ActiveDataProvider;
use app\modules\sales\models\Salesorder_refer_Search;
use app\modules\sales\models\DealerPrice;
/**
 * SalesorderController implements the CRUD actions for Salesorder model.
 */
class SalesorderController extends Controller
{

    // to create Job Listing for the Labour Charge application
    public function createJob($sales_order_no) {
        $so = Salesorder::find()->asArray()->select('id')->where(['sales_order_no'=>$sales_order_no])->one();
        $items = Salesitem::find()->asArray()->where(['sales_order_id'=>$so['id']])->all();

        $transaction = Yii::$app->db3->beginTransaction();

        $username = Yii::$app->user->identity->username;
        $jobListing = Yii::$app->db3->createCommand("INSERT INTO job_listing(sales_order_no, created_by) VALUE('".$sales_order_no."', '".$username."')")->execute();

        if($jobListing) {
            // order by desc added in case labour job is created twice, then the items will be added under the latest job created
            $jobListing = Yii::$app->db3->createCommand("SELECT job_listing_id FROM job_listing where sales_order_no='".$sales_order_no."' AND record_status='1' ORDER BY job_listing_id DESC")->queryOne();
            $jobListingId = $jobListing['job_listing_id'];
            $itemArray = [];
            foreach ($items as $item) {
                $itemArray[] = [$jobListingId, $item['item_id'], $item['sales_item_qty'], $username];
            }
            // print_r($itemArray);die;
            $flag = Yii::$app->db3->createCommand()->batchInsert('job_listing_items', ['job_listing_id', 'product_id', 'qty', 'created_by'], $itemArray)->execute();
            if($flag) {
                $so = Salesorder::find()->where(['sales_order_no'=>$sales_order_no])->one();
                $so->labour_lock = '2';
                $so->labour_by = Yii::$app->user->identity->username;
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

    // labour create confirmation form
    public function actionLabour($sales_order_no) {
        return $this->renderAjax('labour', [
            'sales_order_no' => $sales_order_no
        ]);
    }

    public function actionCreateJob($sales_order_no) {
        $this->createJob($sales_order_no);

        return $this->redirect(Yii::$app->request->referrer);
    }

    // when labour charge is not needed
    public function actionNolabour($sales_order_no) {
        $so = Salesorder::find()->where(['sales_order_no'=>$sales_order_no])->one();
        $so->labour_lock = '3';
        $so->labour_by = Yii::$app->user->identity->username;
        $so->save(false);
        Yii::$app->session->setFlash('info', 'Labour Charge skipped for this sales order');
        return $this->redirect(Yii::$app->request->referrer);
    }
    
     public function actionSalesreport()
    {
        $searchModel = new Salesorder_refer_Search();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Salesorder();
        /*$query = Salesorder::find();//->where('refer_by != Null');
        

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 30,
            ],
        ]);*/

        if($model->load(Yii::$app->request->post()))
        {

            $query = Salesorder::find()->where(['between', 'created_date', $model->start_date , $model->end_date])->andwhere(['refer_by'=>$model->refer_by]);//->where('refer_by != Null');
       

            $dataProvider = new ActiveDataProvider([
                'query' => $query,
                'pagination' => [
                    'pageSize' => 30,
                ],
            ]);

            return $this->render('refer_report', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'model' => $model,
            ]);

        }
        else
        {
            return $this->render('refer_report', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'model' => $model,
            ]);
        }
    }
    /**
     * Lists all SalesOrderOnline models.
     * @return mixed
     */
    public function actionIndexOnline()
    {
        $searchModel = new SalesOrderOnlineSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('indexOnline', [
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
        /* $current_user = Yii::app->user->getId();
        Yii::app->session['userView'.$current_user.'returnURL']=Yii::app->request->Url; */

        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionProcess($id)
    {
        $model = $this->findModel($id);
        $status = $model->sales_order_status;

        if ( $status == 'NEW' ) {
            $model->sales_order_status = "PRO";
			$model->sales_order_updated_by = Yii::$app->user->identity->username;
            $model->sales_order_updated_on = date('Y-m-d H:i:s');
            $flag = $model->save();
            
            
            //////////////////////////////
            /// Update the online database
            // $salesOnline = SalesOrderOnline::find()->where(['sales_order_no' => $model->sales_order_no])->one();
            // if ( $salesOnline ) {
                
            //     $sales = Yii::$app->db2->createCommand('UPDATE sales_order SET status = "Order Processing" WHERE id = "'.$salesOnline->id.'"');
            //     $test = $sales->execute();
            // }
            
            //////////////////////////////
			// Updated Sushil start
            // add code for auto task here
            if($flag) {
                $connected = @fsockopen("liandsons.com", 80); 
                if (!$connected){
                    //$transaction->rollback();
                    Yii::$app->getSession()->setFlash('danger',"No Internet Connection available for Task Assignment!");
                    //return $this->redirect(Yii::$app->request->referrer);
                } else {
					//$transaction->commit();
					// NEW UPDATED BRANCH FEATURE
					$this->taskAssign($model->sales_order_no, 2, $model->branch_id);
				}
            } else {
                Yii::$app->getSession()->setFlash('danger', "Failed to updated! " . json_encode($model->errors));
            }
            // Updated Sushil stop
            
            return $this->render('view', [
                'model' => $this->findModel($id),
                
            ]);
            
        } elseif ( $status == 'PRO' ) {
            Yii::$app->getSession()->setFlash('error','This salesorder already has been processed');
            return $this->render('view', [
                'model' => $this->findModel($id),
            ]);
        }
    }

    public function actionPrint($id)
    {
        $model = $this->findModel($id);
        $status = $model->sales_order_status;
        /* if ( $status != 'NEW' ) {
            return $this->render('print', [
            'model' => $model,
        ]);
        } else {
            //$current_user=Yii::app()->user->id;
            //return $this->redirect(Yii::app()->session['userView'.$current_user.'returnURL']);
            //return Yii::app->user->returnUrl = Yii::app->request->urlReferrer;
            //Yii::$app->getSession()->setFlash('error','This salesorder already has been processed');
            return $this->redirect(['warning']);
        } */
        return $this->render('print', [
            'model' => $model,
        ]);
    }
    
    public function actionPrint_tax_free($id)
    {
        $model = $this->findModel($id);
        $status = $model->sales_order_status;
        /* if ( $status != 'NEW' ) {
            return $this->render('print', [
            'model' => $model,
        ]);
        } else {
            //$current_user=Yii::app()->user->id;
            //return $this->redirect(Yii::app()->session['userView'.$current_user.'returnURL']);
            //return Yii::app->user->returnUrl = Yii::app->request->urlReferrer;
            //Yii::$app->getSession()->setFlash('error','This salesorder already has been processed');
            return $this->redirect(['warning']);
        } */
        return $this->render('tax_free_print', [
            'model' => $model,
        ]);
    }

    
    public function actionBill($id)
    {
        $message = $id;             
        $id = $this->encrypt_decrypt('decrypt', $message);
        $model = $this->findModel($id);
        $status = $model->sales_order_status;
        
        $content = $this->renderPartial('bill', [
                'model' => $model,
            ]);

            $orientation = Pdf::ORIENT_PORTRAIT;
            $filename = 'LIS'.date('Y-m-d');

            $this->PDF($content, $orientation, $filename);
    
        /* return $this->render('bill', [
            'model' => $model,
        ]); */
    }
    
    public function actionPrintBill($id)
    {
        $model = $this->findModel($id);
        $status = $model->sales_order_status;
        
        return $this->render('printBill', [
            'model' => $model,
        ]);
    }
    
    public function actionPrintAdmin($id)
    {
        $model = $this->findModel($id);
        $status = $model->sales_order_status;
        
        return $this->render('printAdmin', [
            'model' => $model,
        ]);
    }
    
    public function actionWarning() {
        return $this->render('warning');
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

                    $salesorder->sales_order_updated_by = Yii::$app->user->identity->username;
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

   public function actionCancelonly($id)
    {
        $salesorder = $this->findModel($id);
        $salesorder->sales_order_status = 'CAN';
		$salesorder->sales_order_updated_by = Yii::$app->user->identity->username;
        $salesorder->sales_order_updated_on = date('Y-m-d H:i:s');
        if($salesorder->save()){
            return $this->redirect(['index']);
        }else{
            Yii::$app->getSession()->setFlash('error',"can't cancel");
            return $this->redirect(['index']);
        }
    }

    
    public function actionDelete($id)
    {
        //$this->findModel($id)->delete();

        //return $this->redirect(['index']);
    }


    public function getStock($item_id,$uom_id,$branch_id)
    {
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

    public function getReserve($item_id,$uom_id,$branch_id) 
    {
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

    public function actionGetitemdetail($item_id, $uom_id, $branch_id = null)
    {
        $item = Item::findOne(['id' => $item_id]);

        if (!$item) {
            echo Json::encode([0, 0, 0, 0]);
            return;
        }

        if ($uom_id == 0 || $uom_id == "0" || empty($uom_id)) {
            $uom_id = $item->item_def_uom;
        }

        if (empty($branch_id)) {
            $branch_id = Yii::$app->request->get('branch_id');

            if (empty($branch_id)) {
                $branch_id = !empty(Yii::$app->user->identity->branchs)
                    ? Yii::$app->user->identity->branchs
                    : 1;
            }
        }

        $itemuom = Itemuom::findOne([
            'item_id' => $item_id,
            'uom_id' => $uom_id
        ]);

        $sales_price = $itemuom ? $itemuom->item_sales_price : 0;

        $tax = $this->getTax($item->item_type_id);
        $stock = $this->getStock($item_id, $uom_id, $branch_id);
        $reserve = $this->getReserve($item_id, $uom_id, $branch_id);

        $temp = [$sales_price, $tax, $stock, $reserve];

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

//-----------------------------------------------------------------------
    public function actionCustomer($id)
    {
        $customer = Customer::findOne($id);

        $clientType = '';

        if ($customer && !empty($customer->online_id)) {

            $onlineClient = Yii::$app->db2->createCommand("
                SELECT client_type
                FROM client_details
                WHERE id = :id
            ")
            ->bindValue(':id', $customer->online_id)
            ->queryOne();

            if ($onlineClient && isset($onlineClient['client_type'])) {
                $clientType = $onlineClient['client_type'];
            }
        }

        return json_encode([
            'customer_address' => $customer ? $customer->customer_address : '',
            'client_type' => $clientType,
        ]);
    }


    // public function actionUpdate($id)
    // {
    //     $salesorder = $this->findModel($id);
    //     $salesitem = $salesorder->salesItems;
    //     $salesorderinvoice = $salesorder->salesOrderInvoices; 
    //     $salespayment = Salespayment::FindOne(['sales_order_invoice_id' => $salesorderinvoice->id]);
        
    //     $salesorder->customeraddress = $salesorder->customer->customer_address;
		
	// 	// Updated Sushil start
    //     $actQtyArray = [];
    //     $connected = @fsockopen("liandsons.com", 80);
    //     if (!$connected){
    //         Yii::$app->getSession()->setFlash('danger',"Unable to retrieve actual QTY from online.");
    //     } else {
    //         $actualQty = Yii::$app->db2->createCommand('SELECT product_id, actual_qty FROM task_manager_order_details WHERE sales_order_no="'.$salesorder->sales_order_no.'"')->queryAll();
    //         foreach ($actualQty as $actQty) {
    //             if($actQty['actual_qty'] != null) {     // 0 is acceptable
    //                 $actQtyArray[$actQty['product_id']] = $actQty['actual_qty'];
    //             }
    //         }
    //     }//print_r($actualQty);die;
		
    //     // Updated Sushil stop

    //     foreach ($salesitem as $key => $item) {
    //         $item->stock = $this->getStock($item->item_id,$item->sales_item_uom,$salesorder->branch_id);
    //         $item->reserve = $this->getReserve($item->item_id,$item->sales_item_uom,$salesorder->branch_id);
			
	// 		if(isset($actQtyArray[$item->item_id]))
    //             $item->sales_item_qty = $actQtyArray[$item->item_id];
    //     }

    //     if ($salesorder->load(Yii::$app->request->post()) && $salespayment->load(Yii::$app->request->post())) {

    //         $oldIDs = ArrayHelper::map($salesitem, 'id', 'id');
    //         $salesitem = Model::createMultiple(Salesitem::classname(), $salesitem);
    //         Model::loadMultiple($salesitem, Yii::$app->request->post());
    //         $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($salesitem, 'id', 'id')));

    //         // validate all models
    //         $valid = $salesorder->validate();
    //         $valid = Model::validateMultiple($salesitem) && $valid;

    //         // print_r($salesorder);die;
    //         /*echo $salesorder->sales_order_status;
    //         die();*/
    //         if($salesorder->sales_order_status=="NEW" || $salesorder->sales_order_status=="PRO")
    //         {
    //             if ($valid) {
    //                 $transaction = \Yii::$app->db->beginTransaction();
    //                 try {
	// 						$salesorder->sales_order_updated_by = Yii::$app->user->identity->username;
	// 						$salesorder->sales_order_updated_on = date('Y-m-d H:i:s');
    //                         if ($flag = ($salesorder->save(false)) ) 
    //                         {
    //                             if (! empty($deletedIDs)) 
    //                             {
    //                                 Salesitem::deleteAll(['id' => $deletedIDs]);
    //                             }
                                
    //                         if($salesorder->sales_order_transport_charge=="" || $salesorder->sales_order_transport_charge==NULL){
    //                             $salesorder->sales_order_transport_charge = 0;
    //                         }    
    //                         $total_discount_price_without_tax = 0;
    //                         $total_discount_price_with_tax = 0;
    //                         $total_sales_item_price_with_tax = 0;
    //                             foreach ($salesitem as $item)
    //                             {
    //                                 //start for salesitem....
    //                                 $counter_item=Counter::findOne("sales_item");
    //                                 $counter_item->value = $counter_item->value+1;
    //                                 $item->id = $counter_item->value;
    //                                 $item->sales_order_id = $salesorder->id;
    //                                 $default=Itemuom::findOne(['item_id'=>$item->item_id,'uom_id'=>$item->sales_item_uom]);

    //                                 //for GST
    //                                 if(!$default->real_sales_price) {
    //                                     $transaction->rollback();
    //                                     $itemdetail=Item::findOne($item->item_id);
    //                                     Yii::$app->session->setFlash('warning', 'Please set <b>REAL SALES PRICE</b> for item: '.$itemdetail->item_code);
    //                                     return $this->redirect(Yii::$app->request->referrer);
    //                                 }
    //                                 $item->real_sales_price = $default->real_sales_price;

    //                                 //$price=$this->get_salesprice_tax($item->item_id,$item->sales_item_uom);
    //                                 $itemdetail=Item::findOne($item->item_id);

    //                                 $item->sales_item_price_with_tax = $default->item_sales_price;//this price is not used its is for showing the current sales price we use sales_item_discount_price
    //                                 //for accounting transaction
    //                                 $total_sales_item_price_with_tax = $total_sales_item_price_with_tax + ($item->sales_item_price_with_tax * $item->sales_item_qty);

    //                                 if($item->sales_item_discount_price_with_tax=="" || $item->sales_item_discount_price_with_tax == NULL)
    //                                 {
    //                                     $item->sales_item_discount_price_with_tax = $item->sales_item_price_with_tax;
    //                                 }   
    //                                 $item->sales_item_discount_price = $this->get_salesprice_by_totalprice_itemtype($item->sales_item_discount_price_with_tax,$itemdetail->item_type_id);
    //                                 //for accounting transaction
    //                                 $total_discount_price_with_tax = $total_discount_price_with_tax + ($item->sales_item_discount_price_with_tax * $item->sales_item_qty);
    //                                 // $total_discount = ($total_sales_item_price_with_tax - $total_discount_price_with_tax) + $salesorder->sales_order_discount_amt;
    //                                 $total_discount = $salesorder->sales_order_discount_amt;

    //                                 $item->sales_item_cost_price = $default->item_cost_price;
    //                                 $item->sales_item_updated_on = date('Y-m-d H:i:s');
    //                                 $item->sales_item_updated_by = Yii::$app->user->identity->username;
    //                                 $item->sales_item_update_ops = "CRE";
                                    
                                    
    //                                 //update qty to online if online salesorder
    //                                 if($salesorder->online=="Y")
    //                                 {
                                        
    //                                     $online_sales_order=SalesOrderOnline::find()->where(['sales_order_no'=>$salesorder->sales_order_no])->one();
    //                                     if(!$online_sales_order) {
    //                                         echo 'Online Sales Order Not Found:' . $salesorder->sales_order_no.'<br>Please check for duplicate and replace the other order.';die;
    //                                     }else if(!$itemdetail) {
    //                                         echo 2;die;
    //                                     }
    //                                     $online_sales_item= SalesItemOnline::find()->where(['sales_order_id'=>$online_sales_order->id,'product_id'=>$itemdetail->id])->one();
    //                                     if(!$online_sales_item) {
    //                                         echo '<h1>New item addition from online sales order not yet implemented</h1>';die;
    //                                         // echo $online_sales_order->id.' - '.$itemdetail->id;die;
    //                                     }
                                        
    //                                     $amount = $item->sales_item_discount_price_with_tax*$item->sales_item_qty;
    //                                     $online_sales_item->quantity=$item->sales_item_qty;
    //                                     $online_sales_item->amount=$amount;
    //                                     $online_sales_item->dis_price=$item->sales_item_discount_price_with_tax;
    //                                     /*echo "<pre>";
    //                                     print_r($online_sales_item);
    //                                     die();*/
    //                                     $online_sales_item->save(false);

    //                                     /*$online_item= SalesItemOnline::find()->where(['sales_order_id'=>$salesOnline->id])->all();
    //                                     foreach ($online_item as $key => $value) {*/
    //                                         # code...
    //                                     $salesitem = Yii::$app->db2->createCommand('UPDATE sales_item SET dis_price = "'.$online_sales_item->dis_price.'",amount = "'.$online_sales_item->amount.'", quatity = "'.$online_sales_item->quantity.'" WHERE sales_order_id = "'.$online_sales_order->id.'" and product_id = "'.$online_sales_item->product_id.'" ');
    //                                         $test = $salesitem->execute();

    //                                         /*echo $value->quantity;
    //                                         echo "<pre>";
    //                                         print_r($salesitem);
    //                                         die();*/

    //                                     //}
                                        
    //                                 }
                                    
                                    
    //                                 if(!($flag = ($item->save(false) && $counter_item->save(false))))
    //                                 {
    //                                     Yii::$app->getSession()->setFlash('error','error in saving counter');
    //                                     $transaction->rollBack();
    //                                     return $this->render('update', [
    //                                             'salesorder' => $salesorder,
    //                                             'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
    //                                             'salesorderinvoice' => $salesorderinvoice,
    //                                             'salespayment' => $salespayment,
    //                                     ]);
    //                                 }
    //                                 //end for salesitem....
                                

    //                                 //start for sales-item tax
    //                                 $total_tax = 0;
    //                                 if($taxes = Itemtax::findAll(['item_type_id'=>$itemdetail->item_type_id]))
    //                                 {
    //                                     foreach($taxes as $item_tax)
    //                                     {
    //                                         $sales_item_tax = new Salesitemtax;
    //                                         $counter_sales_item_tax = new Counter;
    //                                         $counter_sales_item_tax = Counter::findOne("sales_item_tax");
    //                                         $counter_sales_item_tax->value = $counter_sales_item_tax->value+1;
    //                                         $sales_item_tax->id = $counter_sales_item_tax->value;
    //                                         $sales_item_tax->sales_item_id = $item->id;
    //                                         $sales_item_tax->tax_id = $item_tax->id;
    //                                         $sales_item_tax->tax_amount = ($item_tax->item_tax_value * $item->sales_item_discount_price * $item->sales_item_qty)/100;
    //                                         $total_tax = $total_tax + $sales_item_tax->tax_amount;
    //                                         $sales_item_tax->sales_order_id = $salesorder->id;
    //                                         if(!($flag = ($sales_item_tax->save(false) && $counter_sales_item_tax->save(false))))
    //                                         {
    //                                             Yii::$app->getSession()->setFlash('error','error in saving counter');
    //                                             $transaction->rollBack();
    //                                             return $this->render('update', [
    //                                             'salesorder' => $salesorder,
    //                                             'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
    //                                             'salesorderinvoice' => $salesorderinvoice,
    //                                             'salespayment' => $salespayment,
    //                                             ]);
    //                                         }
    //                                     }
    //                                 }
    //                                 // end for sales-item tax
    //                             }


    //                         //start for invoice....
                                
    //                             $salesorderinvoice->sales_order_invoice_amount = $salesorder->sales_order_net_total;

    //                             if(!($flag = ($salesorderinvoice->save(false))))
    //                             {
    //                                 Yii::$app->getSession()->setFlash('error','error in saving invoice');
    //                                 $transaction->rollBack();
    //                                 return $this->render('submitupdate', [
    //                                         'salesorder' => $salesorder,
    //                                         'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
    //                                         'salesorderinvoice' => $salesorderinvoice,
    //                                         'salespayment' => $salespayment,
    //                                 ]);
    //                             }
    //                         //end for invoice....

    //                         //start for payment....
    //                             $salespayment->sales_order_invoice_id = $salesorderinvoice->id;
    //                             $salespayment->sales_payment_date = date('Y-m-d');
    //                             $salespayment->sales_payment_updated_by = Yii::$app->user->identity->username;
    //                             $salespayment->sales_payment_updated_on = date('Y-m-d H:i:s');
    //                             $salespayment->sales_payment_update_ops = "UPD";

    //                             if(!($flag = ($salespayment->save(false))))
    //                             {
    //                                 Yii::$app->getSession()->setFlash('error','error in saving counter');
    //                                 $transaction->rollBack();
    //                                 return $this->render('submitupdate', [
    //                                         'salesorder' => $salesorder,
    //                                         'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
    //                                         'salesorderinvoice' => $salesorderinvoice,
    //                                         'salespayment' => $salespayment,
    //                                 ]);
    //                             }
    //                         //end for payment....
                            

                            
    //                         }
    //                         if ($flag) {
    //                             $transaction->commit();
	// 						    $this->updateTaskOrderDetails($salesorder);
    //                             return $this->redirect(['view', 'id' =>$salesorder->id]);
    //                         }
    //                     } catch (Exception $e) {
    //                     $transaction->rollBack();
    //                 }
    //             }
    //         }
    //         else
    //         {
    //             Yii::$app->getSession()->setFlash('error',"Can't Update this order");
    //             return $this->redirect(['index']);
                
    //         }
    //     }
    //     return $this->render('update', [
    //                      'salesorder' => $salesorder,
    //                             'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
    //                             'salesorderinvoice' => $salesorderinvoice,
    //                             'salespayment' => $salespayment,
    //                             ]);

    // }

    public function actionUpdate($id)
    {  
        $salesorder = $this->findModel($id);
        $salesitem = $salesorder->salesItems;
        $salesorderinvoice = $salesorder->salesOrderInvoices;
        $salespayment = Salespayment::findOne(['sales_order_invoice_id' => $salesorderinvoice->id]);

        if (!$salespayment) {
            $salespayment = new Salespayment();
        }

        $customer = Customer::findOne($salesorder->customer_id);
        $salesorder->customeraddress = $customer ? $customer->customer_address : '';

        $clientType = $this->getClientType($customer);

        foreach ($salesitem as $item) {
            $item->stock = $this->getStock($item->item_id, $item->sales_item_uom, $salesorder->branch_id);
            $item->reserve = $this->getReserve($item->item_id, $item->sales_item_uom, $salesorder->branch_id);
        }

        if ($salesorder->load(Yii::$app->request->post()) && $salespayment->load(Yii::$app->request->post())) {

            $oldIDs = ArrayHelper::map($salesitem, 'id', 'id');
            $salesitem = Model::createMultiple(Salesitem::className(), $salesitem);
            Model::loadMultiple($salesitem, Yii::$app->request->post());
            $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($salesitem, 'id', 'id')));

            $valid = $salesorder->validate();
            $valid = Model::validateMultiple($salesitem) && $valid;

            if (!$valid) {
                return $this->render('update', [
                    'salesorder' => $salesorder,
                    'salesitem' => $salesitem,
                    'salesorderinvoice' => $salesorderinvoice,
                    'salespayment' => $salespayment,
                ]);
            }

            if ($salesorder->sales_order_status != "NEW" && $salesorder->sales_order_status != "PRO") {
                Yii::$app->getSession()->setFlash('error', "Can't Update this order");
                return $this->redirect(['index']);
            }
                  
            $transaction = Yii::$app->db->beginTransaction();

            try {
                       
                $salesorder->sales_order_updated_by = Yii::$app->user->identity->username; 
                $salesorder->sales_order_updated_on = date('Y-m-d H:i:s');
                $salesorder->sales_order_update_ops = "UPD";

                $salesorder->total_quantity_discount = 0;
                $salesorder->cash_discount = 0;
                $salesorder->cash_back_discount = 0;

                if ($salesorder->sales_order_transport_charge == "" || $salesorder->sales_order_transport_charge == null) {
                    $salesorder->sales_order_transport_charge = 0;
                }

                if ($salesorder->sales_order_discount_amt == "" || $salesorder->sales_order_discount_amt == null) {
                    $salesorder->sales_order_discount_amt = 0;
                }

                if ($salesorder->reward_point_discount == "" || $salesorder->reward_point_discount == null) {
                    $salesorder->reward_point_discount = 0;
                }

                if ($salesorder->cash_discount == "" || $salesorder->cash_discount == null) {
                    $salesorder->cash_discount = 0;
                }

                if (!$salesorder->save(false)) {
                    throw new \Exception('Unable to save sales order');
                }

                if (!empty($deletedIDs)) {
                    Salesitem::deleteAll(['id' => $deletedIDs]);
                }

                $totalDiscountPriceWithTax = 0;
                $cashBackDiscountTotal = 0;

                foreach ($salesitem as $item) {

                    $counter_item = Counter::findOne("sales_item");
                    $counter_item->value = $counter_item->value + 1;

                    $item->id = $counter_item->value;
                    $item->sales_order_id = $salesorder->id;

                    $default = Itemuom::findOne([
                        'item_id' => $item->item_id,
                        'uom_id' => $item->sales_item_uom
                    ]);

                    if (!$default) {
                        throw new \Exception('Unable to fetch UOM');
                    }

                    $itemdetail = Item::findOne($item->item_id);

                    if (!$default->real_sales_price) {
                        $transaction->rollBack();
                        Yii::$app->session->setFlash('warning', 'Please set <b>REAL SALES PRICE</b> for item: ' . $itemdetail->item_code);
                        return $this->redirect(Yii::$app->request->referrer);
                    }

                    $item->real_sales_price = $default->real_sales_price;
                    $item->sales_item_price_with_tax = $default->item_sales_price;

                    if ($item->sales_item_discount_price_with_tax == "" || $item->sales_item_discount_price_with_tax == null) {
                        $item->sales_item_discount_price_with_tax = $item->sales_item_price_with_tax;
                    }

                    $item->quantity_discount = 0;
                     
                    if ($this->isDealerClient($clientType)) { 

                        $month = date('m', strtotime($salesorder->created_date));
                        $year = date('Y', strtotime($salesorder->created_date));

                        $previousQty = Salesitem::find()
                            ->from('sales_item si')
                            ->innerJoin('sales_order so', 'so.id = si.sales_order_id')
                            ->where([
                                'so.customer_id' => $salesorder->customer_id,
                                'si.item_id' => $item->item_id,
                            ])
                            ->andWhere(['<>', 'so.id', $salesorder->id])
                            ->andWhere(['MONTH(so.created_date)' => $month])
                            ->andWhere(['YEAR(so.created_date)' => $year])
                            ->sum('si.sales_item_qty');

                        $previousQty = $previousQty ?: 0;
                        $totalMonthlyQty = $previousQty + $item->sales_item_qty;

                        $dealerPrice = $this->getDealerPriceRule(
                            $item->item_id,
                            $clientType,
                            $totalMonthlyQty,
                            $salesorder->created_date
                        );  

                        if ($dealerPrice) {

                            $item->quantity_discount = (float)$dealerPrice['discount_per_unit'];

                            $salesorder->total_quantity_discount += (
                                $item->quantity_discount * $item->sales_item_qty
                            );

                            $item->sales_item_discount_price_with_tax =
                                $item->sales_item_price_with_tax - $item->quantity_discount;

                            if ($item->sales_item_discount_price_with_tax < 0) {
                                $item->sales_item_discount_price_with_tax = 0;
                            }
                        }

                        $item->save(false);

                        $cashBackRule = $this->getCashBackRule(
                            $item->item_id,
                            $clientType,
                            $totalMonthlyQty
                        );

                        if ($cashBackRule) {
                            $cashBackDiscountTotal += ((float)$cashBackRule['cashback_per_unit'] * $item->sales_item_qty);
                        }
                    }

                    $item->sales_item_discount_price = $this->get_salesprice_by_totalprice_itemtype(
                        $item->sales_item_discount_price_with_tax,
                        $itemdetail->item_type_id
                    );

                    $totalDiscountPriceWithTax += ($item->sales_item_discount_price_with_tax * $item->sales_item_qty);

                    $item->sales_item_cost_price = $default->item_cost_price;
                    $item->sales_item_updated_on = date('Y-m-d H:i:s');
                    $item->sales_item_updated_by = Yii::$app->user->identity->username;
                    $item->sales_item_update_ops = "CRE";
                  //  $item->quantity_discount = $item->quantity_discount;

                    if (!$item->save(false) || !$counter_item->save(false)) {
                        throw new \Exception('Unable to save sales item');
                    }

                    if ($salesorder->online == "Y") {
                        $this->updateOnlineSalesItemDiscount($salesorder, $item, $itemdetail);
                    }

                    if ($taxes = Itemtax::findAll(['item_type_id' => $itemdetail->item_type_id])) {
                        foreach ($taxes as $item_tax) {

                            $sales_item_tax = new Salesitemtax;
                            $counter_sales_item_tax = Counter::findOne("sales_item_tax");
                            $counter_sales_item_tax->value = $counter_sales_item_tax->value + 1;

                            $sales_item_tax->id = $counter_sales_item_tax->value;
                            $sales_item_tax->sales_item_id = $item->id;
                            $sales_item_tax->tax_id = $item_tax->item_tax_id;
                            $sales_item_tax->tax_amount = ($item_tax->item_tax_value * $item->sales_item_discount_price * $item->sales_item_qty) / 100;
                            $sales_item_tax->sales_order_id = $salesorder->id;

                            if (!$sales_item_tax->save(false) || !$counter_sales_item_tax->save(false)) {
                                throw new \Exception('Unable to save sales item tax');
                            }
                        }
                    }
                }

                $salespayment->sales_order_invoice_id = $salesorderinvoice->id;
                $salespayment->sales_payment_date = date('Y-m-d');
                $salespayment->sales_payment_updated_by = Yii::$app->user->identity->username;
                $salespayment->sales_payment_updated_on = date('Y-m-d H:i:s');
                $salespayment->sales_payment_update_ops = "UPD";

                $salesorder = $this->applyDealerCashDiscountAndCashback(
                        $salesorder,
                        $salespayment,
                        $totalDiscountPriceWithTax,
                        $clientType,
                        $cashBackDiscountTotal);

                if (!$salesorder->save(false)) {
                    throw new \Exception('Unable to save discount values');
                }

                if ($salesorder->online == "Y") {
                    $this->updateOnlineSalesOrderDiscount($salesorder);
                }

                $salesorderinvoice->sales_order_invoice_amount = $salesorder->sales_order_net_total;

                if (!$salesorderinvoice->save(false)) {
                    throw new \Exception('Unable to save invoice');
                }

                if (!$salespayment->save(false)) {
                    throw new \Exception('Unable to save payment');
                }

                $transaction->commit();

                $this->updateTaskOrderDetails($salesorder);

                return $this->redirect(['view', 'id' => $salesorder->id]);

            } catch (\Exception $e) {

                $transaction->rollBack();

                Yii::$app->session->setFlash('error', $e->getMessage());

                return $this->render('update', [
                    'salesorder' => $salesorder,
                    'salesitem' => $salesitem,
                    'salesorderinvoice' => $salesorderinvoice,
                    'salespayment' => $salespayment,
                ]);
            }
        }

        return $this->render('update', [
            'salesorder' => $salesorder,
            'salesitem' => empty($salesitem) ? [new Salesitem] : $salesitem,
            'salesorderinvoice' => $salesorderinvoice,
            'salespayment' => $salespayment,
        ]);
    }


    // public function actionCreate()
    // {
    //     $salesorder = new Salesorder();
    //     //$salesorder->status = $status;
    //     $salesitem = [new Salesitem];
    //     $salesorderinvoice = new Salesorderinvoice();
    //     $salespayment = new Salespayment();
    //     $counter_order = new Counter();
    //     $counter_item = new Counter();
    //     $counter_payment = new Counter();
    //     $counter_invoice = new Counter();

    //     if(isset($_GET['id'])) {
    //         $oid=$_GET['id'];
    //         $salesorder = Salesorder::findOne(['sales_order_no'=>$oid]);
    //         $salesitem = $salesorder->salesItems;
    //     }

    //     if(isset($_GET['s'])) {
    //         $status = $_GET['s'];
    //         if($status=='rsv' || $status=='RSV')
    //             $salesorder->sales_order_status = 'RSV';
    //         else
    //             $salesorder->sales_order_status = 'NEW';
    //     } else {
    //         $salesorder->sales_order_status = 'NEW';
    //     }

    //     $maxF = FinancialYear::find()
    //             ->where(['id' => FinancialYear::find()->max('id')])
    //             ->one();
    //     // assigning value to the variable of purchase order
    //     $salesorder->financial_year_id = $maxF->id;

    //     if($salesorder->load(Yii::$app->request->post())) {
    //         $salespayment->load(Yii::$app->request->post());

    //         $salesitem = Model::createMultiple(Salesitem::classname());
    //         Model::loadMultiple($salesitem, Yii::$app->request->post());
    //         $valid = $salesorder->validate();
    //         $valid = Model::validateMultiple($salesitem) && $valid;
    //         //$valid = $salesitem->validate() && $valid;
    //         if ($valid)
    //         {
    //             $transaction = \Yii::$app->db->beginTransaction();
    //             try
    //             {
    //                 //start for salesorder....
                    
    //                 $counter_order=Counter::findOne("sales_order");
    //                 $counter_order->value = $counter_order->value+1;
                    
    //                 $counter_invoice = Counter::findOne("invoice_counter");
    //                 $counter_invoice->value = $counter_invoice->value+1;
    //                 $inv = $counter_invoice->value;
    //                 if ( $inv < 10 ) {
    //                     $inv = '00000'.$inv;
    //                 } else if ( $inv < 100 ) {
    //                     $inv = '0000'.$inv;
    //                 } else if ( $inv < 1000 ) {
    //                     $inv = '000'.$inv;
    //                 } else if ( $inv < 10000 ) {
    //                     $inv = '00'.$inv;
    //                 } else if ( $inv < 10000 ) {
    //                     $inv = '0'.$inv;
    //                 }
                    
                    
    //                 $counter_invoice->save(false);
    //                 $year =  substr($maxF->financial_year_start_date, 2, 2);
    //                 $salesorder->invoice = 'L'.$year.'INV'.$inv;
                    
    //                 $salesorder->id = $counter_order->value;
    //                 $today=date('Y-m-d');
    //                 //-----------------------------------------------------
    //                 $branch = Branch::findOne(['id' => $salesorder->branch_id]);
    //                 $code = $branch->branch_code;//assigning branch wise sales order no
    //                 //---------------------------------------------------
    //                 if( $salesorder->sales_order_no=="" )
    //                 {
    //                     $counter_order_no = Counterdailly::findOne("sales_order_no_".$code);
    //                     if($counter_order_no == null)
    //                     {
    //                         $counter_order_no = new Counterdailly();
    //                         $counter_order_no->field_name = "sales_order_no_".$code;
    //                         if(!($flag = $counter_order_no->save(false)))
    //                         {
    //                             Yii::$app->getSession()->setFlash('error','error in saving counter');
    //                             $transaction->rollBack();
    //                             return $this->render('create', [
    //                             'salesorder' => $salesorder,
    //                             'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
    //                             'salesorderinvoice' => $salesorderinvoice,
    //                             'salespayment' => $salespayment,
    //                             ]);
    //                         }
    //                     }

    //                     if($counter_order_no->day==$today)
    //                     {
    //                         $counter_order_no->value = $counter_order_no->value+1;
    //                     }
    //                     else
    //                     {
    //                         $counter_order_no->value = 1;
    //                         $counter_order_no->day = $today;
    //                     }
    //                     $salesorder->sales_order_no = "SO".$code.date('ymd').$counter_order_no->value;
    //                      $counter_order_no->save(false);
    //                 }
                    
                    
    //                 //$salesorder->invoice = 'LIS'.$inv;

    //                 /*if($salesorder->branch_id=="")
    //                 {
    //                     $salesorder->branch_id = 1;
    //                 }*/
    //                 $salesorder->sales_order_updated_by = Yii::$app->user->identity->username;
    //                 $salesorder->sales_order_updated_on = date('Y-m-d H:i:s');
    //                 $salesorder->created_date = date('Y-m-d');
    //                 $salesorder->sales_order_update_ops = "CRT";
    //                 $customer = Customer::findOne(['id' => $salesorder->customer_id]);
    //                 if ( !empty($customer->online_id)  ) {
    //                     $salesorder->online_client_id = $customer->online_id;
    //                 }
    //                 $salesorder->online = 'N';
    //                 if(!($flag = ($salesorder->save(false) && $counter_order->save(false))))
    //                 {
    //                     //$counter_invoice->save(false);
    //                     Yii::$app->getSession()->setFlash('error','error in saving counter');
    //                     $transaction->rollBack();
    //                     return $this->render('create', [
    //                         'salesorder' => $salesorder,
    //                         'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
    //                         'salesorderinvoice' => $salesorderinvoice,
    //                         'salespayment' => $salespayment,
    //                     ]);
    //                 } /* else {
    //                     if ( ($counter_invoice->save(false)) ) {
                            
    //                     }
    //                 } */
    //                 //End for salesorder....
    //                 if($salesorder->sales_order_transport_charge=="" || $salesorder->sales_order_transport_charge==NULL){
    //                     $salesorder->sales_order_transport_charge = 0;
    //                 }
    //                 $total_discount_price_without_tax = 0;
    //                 $total_discount_price_with_tax = 0;
    //                 $total_sales_item_price_with_tax = 0;

    //                 foreach ($salesitem as $item)
    //                 {
    //                     //start for salesitem....
    //                     $counter_item=Counter::findOne("sales_item");
    //                     $counter_item->value = $counter_item->value+1;
    //                     $item->id = $counter_item->value;
    //                     $item->sales_order_id = $salesorder->id;
    //                     $default=Itemuom::findOne(['item_id'=>$item->item_id,'uom_id'=>$item->sales_item_uom]);
    //                     if(!$default) {
    //                         if(!$item->sales_item_uom) {
    //                             $itemdetail=Item::findOne($item->item_id);
    //                             $item->sales_item_uom = $itemdetail->item_def_uom;
    //                             $default=Itemuom::findOne(['item_id'=>$item->item_id,'uom_id'=>$item->sales_item_uom]);
    //                             if(!$default) {
    //                                 $transaction->rollback();
    //                                 Yii::$app->session->setFlash('warning', 'Unable to fetch UOM for item: <b>'.$itemdetail->item_code.'</b>');
    //                                 return $this->redirect(['create']);
    //                             }
    //                         } else {
    //                             $transaction->rollback();
    //                             $itemdetail=Item::findOne($item->item_id);
    //                             Yii::$app->session->setFlash('warning', 'Unable to fetch item: <b>'.$itemdetail->item_code.'</b>. Please try again.');
    //                             return $this->redirect(['create']);
    //                         }
    //                     }

    //                     //$price=$this->get_salesprice_tax($item->item_id,$item->sales_item_uom);
    //                     $itemdetail=Item::findOne($item->item_id);

    //                     $item->sales_item_price_with_tax = $default->item_sales_price;

    //                     // for GST
    //                     if(!$default->real_sales_price) {
    //                         $transaction->rollback();
    //                         Yii::$app->session->setFlash('warning', 'Please set <b>REAL SALES PRICE</b> for item: '.$itemdetail->item_code);
    //                         return $this->redirect(['create']);
    //                     }
    //                     $item->real_sales_price = $default->real_sales_price;

    //                     //for accounting transaction
    //                     $total_sales_item_price_with_tax = $total_sales_item_price_with_tax + ($item->sales_item_price_with_tax * $item->sales_item_qty);

    //                     if($item->sales_item_discount_price_with_tax=="" || $item->sales_item_discount_price_with_tax == NULL)
    //                     {
    //                         $item->sales_item_discount_price_with_tax = $item->sales_item_price_with_tax;
    //                     }   
    //                     $item->sales_item_discount_price = $this->get_salesprice_by_totalprice_itemtype($item->sales_item_discount_price_with_tax,$itemdetail->item_type_id);
    //                     //for accounting transaction
    //                     $total_discount_price_with_tax = $total_discount_price_with_tax + ($item->sales_item_discount_price_with_tax * $item->sales_item_qty);
    //                     // $total_discount = ($total_sales_item_price_with_tax - $total_discount_price_with_tax) + $salesorder->sales_order_discount_amt;
    //                     $total_discount = $salesorder->sales_order_discount_amt;
						
	// 					// Updated Sushil start
    //                     $item->sales_item_qty_requested = $item->sales_item_qty;        // // Updated Sushil stop
    //                     $item->sales_item_qty_requested = $item->sales_item_qty;        // // Updated Sushil stop

    //                     $item->sales_item_cost_price = $default->item_cost_price;
    //                     $item->sales_item_updated_on = date('Y-m-d H:i:s');
    //                     $item->sales_item_updated_by = Yii::$app->user->identity->username;
    //                     $item->sales_item_update_ops = "CRE";

    //                     if(!($flag = ($item->save(false) && $counter_item->save(false))))
    //                     {
    //                         Yii::$app->getSession()->setFlash('error','error in saving counter');
    //                         $transaction->rollBack();
    //                         return $this->render('create', [
    //                         'salesorder' => $salesorder,
    //                         'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
    //                         'salesorderinvoice' => $salesorderinvoice,
    //                         'salespayment' => $salespayment,
    //                         ]);
    //                     }
    //                     //end for salesitem....


    //                     //start for sales-item tax
    //                     $total_tax = 0;
    //                     if($taxes = Itemtax::findAll(['item_type_id'=>$itemdetail->item_type_id]))
    //                     {
    //                         foreach($taxes as $item_tax)
    //                         {
    //                             $sales_item_tax = new Salesitemtax;
    //                             $counter_sales_item_tax = new Counter;
    //                             $counter_sales_item_tax = Counter::findOne("sales_item_tax");
    //                             $counter_sales_item_tax->value = $counter_sales_item_tax->value+1;
    //                             $sales_item_tax->id = $counter_sales_item_tax->value;
    //                             $sales_item_tax->sales_item_id = $item->id;
    //                             $sales_item_tax->tax_id = $item_tax->item_tax_id;
    //                             $sales_item_tax->tax_amount = ($item_tax->item_tax_value * $item->sales_item_discount_price * $item->sales_item_qty)/100;
    //                             $total_tax = $total_tax + $sales_item_tax->tax_amount;
    //                             $sales_item_tax->sales_order_id = $salesorder->id;
    //                             if(!($flag = ($sales_item_tax->save(false) && $counter_sales_item_tax->save(false))))
    //                             {
    //                                 Yii::$app->getSession()->setFlash('error','error in saving counter');
    //                                 $transaction->rollBack();
    //                                 return $this->render('create', [
    //                                 'salesorder' => $salesorder,
    //                                 'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
    //                                 'salesorderinvoice' => $salesorderinvoice,
    //                                 'salespayment' => $salespayment,
    //                                 ]);
    //                             }
    //                         }
    //                     }
    //                         // end for sales-item tax
    //                 }
    //                 //start for invoice....
    //                 if($salesorder->sales_order_status == 'NEW') {
    //                     $counter_invoice=Counter::findOne("sales_invoice");
    //                     $counter_invoice->value = $counter_invoice->value+1;
    //                     $salesorderinvoice->id = $counter_invoice->value;
    //                     //$salesorderinvoice->id = $counter_invoice->value;
    //                     $salesorderinvoice->sales_order_id = $salesorder->id;
    //                     $salesorderinvoice->sales_order_invoice_amount = $salesorder->sales_order_net_total;

    //                     if(!($flag = ($salesorderinvoice->save(false) && $counter_invoice->save(false)))) {
    //                         Yii::$app->getSession()->setFlash('error','error in saving counter');
    //                         $transaction->rollBack();
    //                         return $this->render('create', [
    //                                 'salesorder' => $salesorder,
    //                                 'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
    //                                 'salesorderinvoice' => $salesorderinvoice,
    //                                 'salespayment' => $salespayment,
    //                         ]);
    //                     }
    //                     //end for invoice....

    //                     //start for payment....
    //                     $counter_payment=Counter::findOne("sales_payment");
    //                     $counter_payment->value = $counter_payment->value+1;
    //                     $salespayment->id = $counter_payment->value;
    //                     $salespayment->sales_order_invoice_id = $salesorderinvoice->id;
    //                     $salespayment->sales_payment_date = date('Y-m-d');
    //                     $salespayment->sales_payment_updated_by = Yii::$app->user->identity->username;
    //                     $salespayment->sales_payment_updated_on = date('Y-m-d H:i:s');
    //                     $salespayment->sales_payment_update_ops = "UPD";

    //                     if(!($flag = ($salespayment->save(false) && $counter_payment->save(false))))
    //                     {
    //                         Yii::$app->getSession()->setFlash('error','error in saving counter');
    //                         $transaction->rollBack();
    //                         return $this->render('create', [
    //                                 'salesorder' => $salesorder,
    //                                 'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
    //                                 'salesorderinvoice' => $salesorderinvoice,
    //                                 'salespayment' => $salespayment,
    //                         ]);
    //                     }
    //                         //end for payment....
    //                 }

    //                 if($flag)
    //                 {
    //                     $transaction->commit();
	// 					// updated sushil start
	// 					$connected = @fsockopen("liandsons.com", 80); 
    //                     if (!$connected){
    //                         // $transaction->rollback();
    //                         Yii::$app->getSession()->setFlash('error',"No Internet Connection");
    //                         //return $this->redirect(Yii::$app->request->referrer);
    //                     } else {
    //                         $this->taskAssign($salesorder->sales_order_no, 1, $salesorder->branch_id);
    //                     }
	// 					// updated sushil end
    //                     return $this->redirect(['view', 'id' =>$salesorder->id]);
    //                 }else
    //                 {
    //                    $transaction->rollBack();
    //                     return $this->render('create', [
    //                         'salesorder' => $salesorder,
    //                         'salesitem' => $salesitem,
    //                         'salesorderinvoice' => $salesorderinvoice,
    //                         'salespayment' => $salespayment,
    //                         ]);

    //                 }

                        
    //             }
    //             catch (Exception $e)
    //             {
    //                 $transaction->rollBack();
    //                return $this->render('create', [
    //                 'salesorder' => $salesorder,
    //                 'salesitem' => $salesitem,
    //                 'salesorderinvoice' => $salesorderinvoice,
    //                 'salespayment' => $salespayment,
    //                 ]);
    //             }
    //         } else {
    //             //invalid data....
    //             return $this->render('create', [
    //             'salesorder' => $salesorder,
    //             'salesitem' => $salesitem,
    //             'salesorderinvoice' => $salesorderinvoice,
    //             'salespayment' => $salespayment,
    //             ]);
    //         }
    //     } else {
    //         //render to default page when data is not set...............
    //         return $this->render('create', [
    //         'salesorder' => $salesorder,
    //         'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
    //         'salesorderinvoice' => $salesorderinvoice,
    //         'salespayment' => $salespayment,
    //         ]);
    //     }
    // }


    public function actionCreate()
    {  
        $salesorder = new Salesorder();
        $salesitem = [new Salesitem];
        $salesorderinvoice = new Salesorderinvoice();
        $salespayment = new Salespayment();

        if (isset($_GET['id'])) {
            $oid = $_GET['id'];
            $salesorder = Salesorder::findOne(['sales_order_no' => $oid]);
            $salesitem = $salesorder->salesItems;
        }
        

        if (isset($_GET['s'])) {
            $status = $_GET['s'];
            $salesorder->sales_order_status = ($status == 'rsv' || $status == 'RSV') ? 'RSV' : 'NEW';
        } else {
            $salesorder->sales_order_status = 'NEW';
        }

        $maxF = FinancialYear::find()
            ->where(['id' => FinancialYear::find()->max('id')])
            ->one();

        $salesorder->financial_year_id = $maxF->id;

        if ($salesorder->load(Yii::$app->request->post())) {

            $salespayment->load(Yii::$app->request->post());

            $salesitem = Model::createMultiple(Salesitem::className());
            Model::loadMultiple($salesitem, Yii::$app->request->post());

            $valid = $salesorder->validate();
            $valid = Model::validateMultiple($salesitem) && $valid;

            if (!$valid) {
                return $this->render('create', [
                    'salesorder' => $salesorder,
                    'salesitem' => $salesitem,
                    'salesorderinvoice' => $salesorderinvoice,
                    'salespayment' => $salespayment,
                ]);
            }

            $transaction = Yii::$app->db->beginTransaction();

            try {

                $counter_order = Counter::findOne("sales_order");
                $counter_order->value = $counter_order->value + 1;

                $counter_invoice = Counter::findOne("invoice_counter");
                $counter_invoice->value = $counter_invoice->value + 1;

                $inv = $counter_invoice->value;

                if ($inv < 10) {
                    $inv = '00000' . $inv;
                } elseif ($inv < 100) {
                    $inv = '0000' . $inv;
                } elseif ($inv < 1000) {
                    $inv = '000' . $inv;
                } elseif ($inv < 10000) {
                    $inv = '00' . $inv;
                } else {
                    $inv = '0' . $inv;
                }

                $counter_invoice->save(false);

                $year = substr($maxF->financial_year_start_date, 2, 2);
                $salesorder->invoice = 'L' . $year . 'INV' . $inv;
                $salesorder->id = $counter_order->value;

                $today = date('Y-m-d');

                $branch = Branch::findOne(['id' => $salesorder->branch_id]);
                $code = $branch->branch_code;

                if ($salesorder->sales_order_no == "") {

                    $counter_order_no = Counterdailly::findOne("sales_order_no_" . $code);

                    if ($counter_order_no == null) {
                        $counter_order_no = new Counterdailly();
                        $counter_order_no->field_name = "sales_order_no_" . $code;

                        if (!$counter_order_no->save(false)) {
                            Yii::$app->getSession()->setFlash('error', 'error in saving counter');
                            $transaction->rollBack();

                            return $this->render('create', [
                                'salesorder' => $salesorder,
                                'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
                                'salesorderinvoice' => $salesorderinvoice,
                                'salespayment' => $salespayment,
                            ]);
                        }
                    }

                    if ($counter_order_no->day == $today) {
                        $counter_order_no->value = $counter_order_no->value + 1;
                    } else {
                        $counter_order_no->value = 1;
                        $counter_order_no->day = $today;
                    }

                    $salesorder->sales_order_no = "SO" . $code . date('ymd') . $counter_order_no->value;
                    $counter_order_no->save(false);
                }

                $salesorder->sales_order_updated_by = Yii::$app->user->identity->username;
                $salesorder->sales_order_updated_on = date('Y-m-d H:i:s');
                $salesorder->created_date = date('Y-m-d');
                $salesorder->sales_order_update_ops = "CRT";

                $customer = Customer::findOne(['id' => $salesorder->customer_id]);

                if (!empty($customer->online_id)) {
                    $salesorder->online_client_id = $customer->online_id;
                }

                $clientType = 'Normal';

                if (!empty($salesorder->online_client_id)) {

                    $onlineClient = Yii::$app->db2->createCommand("
                        SELECT client_type
                        FROM client_details
                        WHERE id = :online_client_id
                        LIMIT 1
                    ")
                    ->bindValue(':online_client_id', $salesorder->online_client_id)
                    ->queryOne();

                    if (!empty($onlineClient['client_type'])) {
                        $clientType = $onlineClient['client_type'];
                    }

                } else {
                    $clientType = $customer ? $customer->client_type : 'Normal';
                }

                $salesorder->online = 'N';

                $salesorder->quantity_discount = 0;
                $salesorder->cash_discount = 0;
                $salesorder->cash_back = 0;

                if (!$salesorder->save(false) || !$counter_order->save(false)) {
                    Yii::$app->getSession()->setFlash('error', 'error in saving counter');
                    $transaction->rollBack();

                    return $this->render('create', [
                        'salesorder' => $salesorder,
                        'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
                        'salesorderinvoice' => $salesorderinvoice,
                        'salespayment' => $salespayment,
                    ]);
                }

                if ($salesorder->sales_order_transport_charge == "" || $salesorder->sales_order_transport_charge == null) {
                    $salesorder->sales_order_transport_charge = 0;
                }

                $clientType = $customer ? $customer->client_type : 'Normal';

                $total_discount_price_with_tax = 0;
                $total_sales_item_price_with_tax = 0;

                foreach ($salesitem as $item) {

                    $counter_item = Counter::findOne("sales_item");
                    $counter_item->value = $counter_item->value + 1;

                    $item->id = $counter_item->value;
                    $item->sales_order_id = $salesorder->id;

                    $default = Itemuom::findOne([
                        'item_id' => $item->item_id,
                        'uom_id' => $item->sales_item_uom
                    ]);

                    if (!$default) {

                        if (!$item->sales_item_uom) {

                            $itemdetail = Item::findOne($item->item_id);
                            $item->sales_item_uom = $itemdetail->item_def_uom;

                            $default = Itemuom::findOne([
                                'item_id' => $item->item_id,
                                'uom_id' => $item->sales_item_uom
                            ]);

                            if (!$default) {
                                $transaction->rollBack();
                                Yii::$app->session->setFlash('warning', 'Unable to fetch UOM for item: <b>' . $itemdetail->item_code . '</b>');
                                return $this->redirect(['create']);
                            }

                        } else {
                            $transaction->rollBack();
                            $itemdetail = Item::findOne($item->item_id);
                            Yii::$app->session->setFlash('warning', 'Unable to fetch item: <b>' . $itemdetail->item_code . '</b>. Please try again.');
                            return $this->redirect(['create']);
                        }
                    }

                    $itemdetail = Item::findOne($item->item_id);

                    $item->sales_item_price_with_tax = $default->item_sales_price;

                    if (!$default->real_sales_price) {
                        $transaction->rollBack();
                        Yii::$app->session->setFlash('warning', 'Please set <b>REAL SALES PRICE</b> for item: ' . $itemdetail->item_code);
                        return $this->redirect(['create']);
                    }

                    $item->real_sales_price = $default->real_sales_price;

                    $total_sales_item_price_with_tax += ($item->sales_item_price_with_tax * $item->sales_item_qty);

                    if ($item->sales_item_discount_price_with_tax == "" || $item->sales_item_discount_price_with_tax == null) {
                        $item->sales_item_discount_price_with_tax = $item->sales_item_price_with_tax;
                    }

                    $item->sales_item_discount_price = $this->get_salesprice_by_totalprice_itemtype(
                        $item->sales_item_discount_price_with_tax,
                        $itemdetail->item_type_id
                    );

                    $item->quantity_discount = 0;

                    /*
                    * Dealer/Sub Dealer only:
                    * Apply dealer price/quantity discount from DealerPrice table.
                    * Normal client remains unchanged.
                    */
                    if ($this->isDealerClient($clientType)) {

                        $month = date('m', strtotime($salesorder->created_date));
                        $year = date('Y', strtotime($salesorder->created_date));

                        $previousQty = Salesitem::find()
                            ->alias('si')
                            ->innerJoin('sales_order so', 'so.id = si.sales_order_id')
                            ->where([
                                'so.customer_id' => $salesorder->customer_id,
                                'si.item_id' => $item->item_id,
                            ])
                            ->andWhere(['MONTH(so.created_date)' => $month])
                            ->andWhere(['YEAR(so.created_date)' => $year])
                            ->sum('si.sales_item_qty');

                        if (!$previousQty) {
                            $previousQty = 0;
                        }

                        $totalMonthlyQty = $previousQty + $item->sales_item_qty;
                          
                        $dealerPrice = $this->getDealerPriceRule(
                            $item->item_id,
                            $clientType,
                            $totalMonthlyQty
                        );
                           echo $dealerPrice; die;
                        if ($dealerPrice) {  echo (float)$dealerPrice->discount; die;

                            $item->quantity_discount = (float)$dealerPrice->discount;

                            $item->sales_item_discount_price_with_tax =
                                $item->sales_item_discount_price_with_tax - $item->quantity_discount;

                            if ($item->sales_item_discount_price_with_tax < 0) {
                                $item->sales_item_discount_price_with_tax = 0;
                            }

                            $item->sales_item_discount_price = $this->get_salesprice_by_totalprice_itemtype(
                                $item->sales_item_discount_price_with_tax,
                                $itemdetail->item_type_id
                            );

                            $salesorder->quantity_discount += (
                                $item->quantity_discount * $item->sales_item_qty
                            );
                        }
                    }

                    $total_discount_price_with_tax += ($item->sales_item_discount_price_with_tax * $item->sales_item_qty);

                    $total_discount = $salesorder->sales_order_discount_amt;

                    $item->sales_item_qty_requested = $item->sales_item_qty;
                    $item->sales_item_cost_price = $default->item_cost_price;
                    $item->sales_item_updated_on = date('Y-m-d H:i:s');
                    $item->sales_item_updated_by = Yii::$app->user->identity->username;
                    $item->sales_item_update_ops = "CRE";

                    if (!$item->save(false) || !$counter_item->save(false)) {
                        Yii::$app->getSession()->setFlash('error', 'error in saving counter');
                        $transaction->rollBack();

                        return $this->render('create', [
                            'salesorder' => $salesorder,
                            'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
                            'salesorderinvoice' => $salesorderinvoice,
                            'salespayment' => $salespayment,
                        ]);
                    }

                    $total_tax = 0;

                    if ($taxes = Itemtax::findAll(['item_type_id' => $itemdetail->item_type_id])) {

                        foreach ($taxes as $item_tax) {

                            $sales_item_tax = new Salesitemtax;

                            $counter_sales_item_tax = Counter::findOne("sales_item_tax");
                            $counter_sales_item_tax->value = $counter_sales_item_tax->value + 1;

                            $sales_item_tax->id = $counter_sales_item_tax->value;
                            $sales_item_tax->sales_item_id = $item->id;
                            $sales_item_tax->tax_id = $item_tax->item_tax_id;
                            $sales_item_tax->tax_amount = ($item_tax->item_tax_value * $item->sales_item_discount_price * $item->sales_item_qty) / 100;
                            $sales_item_tax->sales_order_id = $salesorder->id;

                            $total_tax += $sales_item_tax->tax_amount;

                            if (!$sales_item_tax->save(false) || !$counter_sales_item_tax->save(false)) {
                                Yii::$app->getSession()->setFlash('error', 'error in saving counter');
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
                }

                /*
                * Dealer/Sub Dealer only:
                * Apply cash discount and cashback.
                * Normal client remains unchanged.
                */
                $salesorder = $this->applyDealerCashDiscountAndCashback(
                        $salesorder,
                        $salespayment,
                        $totalDiscountPriceWithTax,
                        $clientType,
                        $cashBackDiscountTotal
                    );

                $salesorder->save(false);

                if ($salesorder->sales_order_status == 'NEW') {

                    $counter_invoice = Counter::findOne("sales_invoice");
                    $counter_invoice->value = $counter_invoice->value + 1;

                    $salesorderinvoice->id = $counter_invoice->value;
                    $salesorderinvoice->sales_order_id = $salesorder->id;
                    $salesorderinvoice->sales_order_invoice_amount = $salesorder->sales_order_net_total;

                    if (!$salesorderinvoice->save(false) || !$counter_invoice->save(false)) {
                        Yii::$app->getSession()->setFlash('error', 'error in saving counter');
                        $transaction->rollBack();

                        return $this->render('create', [
                            'salesorder' => $salesorder,
                            'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
                            'salesorderinvoice' => $salesorderinvoice,
                            'salespayment' => $salespayment,
                        ]);
                    }

                    $counter_payment = Counter::findOne("sales_payment");
                    $counter_payment->value = $counter_payment->value + 1;

                    $salespayment->id = $counter_payment->value;
                    $salespayment->sales_order_invoice_id = $salesorderinvoice->id;
                    $salespayment->sales_payment_date = date('Y-m-d');
                    $salespayment->sales_payment_updated_by = Yii::$app->user->identity->username;
                    $salespayment->sales_payment_updated_on = date('Y-m-d H:i:s');
                    $salespayment->sales_payment_update_ops = "UPD";

                    if (!$salespayment->save(false) || !$counter_payment->save(false)) {
                        Yii::$app->getSession()->setFlash('error', 'error in saving counter');
                        $transaction->rollBack();

                        return $this->render('create', [
                            'salesorder' => $salesorder,
                            'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
                            'salesorderinvoice' => $salesorderinvoice,
                            'salespayment' => $salespayment,
                        ]);
                    }
                }

                $transaction->commit();

                $connected = @fsockopen("liandsons.com", 80);

                if (!$connected) {
                    Yii::$app->getSession()->setFlash('error', "No Internet Connection");
                } else {
                    $this->taskAssign($salesorder->sales_order_no, 1, $salesorder->branch_id);
                }

                return $this->redirect(['view', 'id' => $salesorder->id]);

            } catch (\Exception $e) {

                $transaction->rollBack();

                return $this->render('create', [
                    'salesorder' => $salesorder,
                    'salesitem' => $salesitem,
                    'salesorderinvoice' => $salesorderinvoice,
                    'salespayment' => $salespayment,
                ]);
            }
        }

        return $this->render('create', [
            'salesorder' => $salesorder,
            'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
            'salesorderinvoice' => $salesorderinvoice,
            'salespayment' => $salespayment,
        ]);
    }


    private function isDealerClient($clientType)
    {
        $clientType = strtolower(trim($clientType));

        return in_array($clientType, [
            'dealer',
            'sub dealer',
            'subdealer',
            'sub-dealer'
        ]);
    }


    private function getClientType($customer)
    {
        $clientType = 'Normal';

        if ($customer && !empty($customer->online_id)) {
            $onlineClient = Yii::$app->db2->createCommand("
                SELECT client_type
                FROM client_details
                WHERE id = :id
                LIMIT 1
            ")
            ->bindValue(':id', $customer->online_id)
            ->queryOne();

            if (!empty($onlineClient['client_type'])) {
                return $onlineClient['client_type'];
            }
        }

        if ($customer && !empty($customer->client_type)) {
            $clientType = $customer->client_type;
        }

        return $clientType;
    }

    private function getDealerPriceRule($itemId, $clientType, $quantity, $orderDate)
    {    
        $orderDate = date('Y-m-d', strtotime($orderDate));
        $quantity = (int)$quantity;

        return Yii::$app->db->createCommand("
            SELECT *
            FROM dealer_quantity_discount
            WHERE product_id = :product_id
            AND client_type = :client_type
            AND is_active = 1
            AND min_quantity <= :quantity
            AND max_quantity >= :quantity
            AND start_date <= :order_date
            AND end_date >= :order_date
            ORDER BY min_quantity DESC
            LIMIT 1
        ")
        ->bindValue(':product_id', (int)$itemId)
        ->bindValue(':client_type', trim($clientType))
        ->bindValue(':quantity', $quantity)
        ->bindValue(':order_date', $orderDate)
        ->queryOne();
    }

    private function getCashBackRule($itemId, $clientType, $quantity)
    {
        return Yii::$app->db->createCommand("
            SELECT *
            FROM cashback_discount
            WHERE product_id = :product_id
            AND LOWER(client_type) = LOWER(:client_type)
            AND :quantity BETWEEN min_quantity AND max_quantity
            AND is_active = 1
            LIMIT 1
        ")
        ->bindValue(':product_id', $itemId)
        ->bindValue(':client_type', $clientType)
        ->bindValue(':quantity', $quantity)
        ->queryOne();
    }

    private function applyDealerCashDiscountAndCashback($salesorder, $salespayment, $totalDiscountPriceWithTax, $clientType, $cashBackDiscountTotal)
    {
        /*
        * Keep manually entered cash discount before resetting.
        * Cash discount is NOT percentage based.
        */
        $enteredCashDiscount = (float)($salesorder->cash_discount ?: 0);

        $salesorder->cash_discount = 0;
        $salesorder->cash_back_discount = 0;

        $transportCharge = (float)($salesorder->sales_order_transport_charge ?: 0);
        $manualDiscount = (float)($salesorder->sales_order_discount_amt ?: 0);
        $rewardPointDiscount = (float)($salesorder->reward_point_discount ?: 0);

        $payableAmount = $totalDiscountPriceWithTax
            + $transportCharge
            - $manualDiscount
            - $rewardPointDiscount;

        if ($payableAmount < 0) {
            $payableAmount = 0;
        }

        if (!$this->isDealerClient($clientType)) {
            $salesorder->cash_discount = 0;
            $salesorder->cash_back_discount = 0;
            $salesorder->sales_order_net_total = round($payableAmount, 2);

            return $salesorder;
        }

        $paidAmount = (float)($salespayment->sales_payment_amt ?: 0);

        $deliveryDate = $salesorder->delivery_date;

        $paymentDate = !empty($salespayment->sales_payment_date)
            ? $salespayment->sales_payment_date
            : date('Y-m-d');

        $daysFromDelivery = null;

        if (!empty($deliveryDate)) {
            $delivery = new \DateTime($deliveryDate);
            $payment = new \DateTime($paymentDate);
            $daysFromDelivery = (int)$delivery->diff($payment)->format('%r%a');
        }

        /*
        * First calculate possible discounts.
        */
        $eligibleCashDiscount = 0;
        $eligibleCashBackDiscount = 0;

        if (
            $daysFromDelivery !== null &&
            $daysFromDelivery >= 0 &&
            $daysFromDelivery <= 7 &&
            $enteredCashDiscount > 0
        ) {
            $eligibleCashDiscount = $enteredCashDiscount;
        }

        if (
            $daysFromDelivery !== null &&
            $daysFromDelivery >= 0 &&
            $daysFromDelivery <= 31 &&
            $cashBackDiscountTotal > 0
        ) {
            $eligibleCashBackDiscount = round($cashBackDiscountTotal, 2);
        }

        /*
        * Net total after eligible discounts.
        */
        $netTotalAfterDiscount = $payableAmount
            - $eligibleCashDiscount
            - $eligibleCashBackDiscount;

        if ($netTotalAfterDiscount < 0) {
            $netTotalAfterDiscount = 0;
        }

        /*
        * Apply discounts only when paid amount covers final payable amount.
        */
        if ($paidAmount >= $netTotalAfterDiscount) {
            $salesorder->cash_discount = round($eligibleCashDiscount, 2);
            $salesorder->cash_back_discount = round($eligibleCashBackDiscount, 2);
            $salesorder->sales_order_net_total = round($netTotalAfterDiscount, 2);
        } else {
            $salesorder->cash_discount = 0;
            $salesorder->cash_back_discount = 0;
            $salesorder->sales_order_net_total = round($payableAmount, 2);
        }

        return $salesorder;
    }

    private function updateOnlineSalesItemDiscount($salesorder, $item, $itemdetail)
    {
        $onlineSalesOrder = SalesOrderOnline::find()
            ->where(['sales_order_no' => $salesorder->sales_order_no])
            ->one();

        if (!$onlineSalesOrder) {
            return;
        }

        $onlineSalesItem = SalesItemOnline::find()
            ->where([
                'sales_order_id' => $onlineSalesOrder->id,
                'product_id' => $itemdetail->id
            ])
            ->one();

        if (!$onlineSalesItem) {
            return;
        }

        $amount = $item->sales_item_discount_price_with_tax * $item->sales_item_qty;

        $onlineSalesItem->quantity = $item->sales_item_qty;
        $onlineSalesItem->amount = $amount;
        $onlineSalesItem->dis_price = $item->sales_item_discount_price_with_tax;
        $onlineSalesItem->quantity_discount = $item->quantity_discount;
        $onlineSalesItem->save(false);

        Yii::$app->db2->createCommand("
            UPDATE sales_item
            SET 
                dis_price = :dis_price,
                amount = :amount,
                quatity = :quantity,
                quantity_discount = :quantity_discount
            WHERE sales_order_id = :sales_order_id
            AND product_id = :product_id
        ")
        ->bindValue(':dis_price', $onlineSalesItem->dis_price)
        ->bindValue(':amount', $onlineSalesItem->amount)
        ->bindValue(':quantity', $onlineSalesItem->quantity)
        ->bindValue(':quantity_discount', $onlineSalesItem->quantity_discount)
        ->bindValue(':sales_order_id', $onlineSalesOrder->id)
        ->bindValue(':product_id', $onlineSalesItem->product_id)
        ->execute();
    }

    private function updateOnlineSalesOrderDiscount($salesorder)
    {
        $onlineSalesOrder = SalesOrderOnline::find()
            ->where(['sales_order_no' => $salesorder->sales_order_no])
            ->one();

        if (!$onlineSalesOrder) {
            return;
        }

        $onlineSalesOrder->total_quantity_discount = $salesorder->total_quantity_discount;
        $onlineSalesOrder->cash_discount = $salesorder->cash_discount;
        $onlineSalesOrder->cash_back_discount = $salesorder->cash_back_discount;
        $onlineSalesOrder->save(false);

        Yii::$app->db2->createCommand("
                UPDATE sales_order
                SET
                    quantity_discount = :quantity_discount,
                    cash_discount = :cash_discount,
                    cash_back = :cash_back
                WHERE id = :id
            ")
            ->bindValue(':quantity_discount', $salesorder->total_quantity_discount)
            ->bindValue(':cash_discount', $salesorder->cash_discount)
            ->bindValue(':cash_back', $salesorder->cash_back_discount)
            ->bindValue(':id', $onlineSalesOrder->id)
            ->execute();
    }
    
    public function actionSubmit($id)
    {
        $salesorder = Salesorder::findOne($id);
        $status = $salesorder->sales_order_status;
        
        if ( $status == 'PRO' ) {
            $salesitem = $salesorder->salesItems;
            $salesorderinvoice = $salesorder->salesOrderInvoices; 
            $salespayment = Salespayment::FindOne(['sales_order_invoice_id' => $salesorderinvoice->id]);

            $total_discount_price_without_tax = 0;
            $total_discount_price_with_tax = 0;
            $total_sales_item_price_with_tax = 0;

            $salesorder->sales_order_status = 'SUB';
			$salesorder->sales_order_updated_by = Yii::$app->user->identity->username;
            $salesorder->sales_order_updated_on = date('Y-m-d H:i:s');
			
            if($salesorder->sales_order_transport_charge == NULL){
                $salesorder->sales_order_transport_charge = 0;
            }

            if($salesorder->sales_order_discount_amt == NULL){
                $salesorder->sales_order_discount_amt = 0;
            }
            $total_tax = 0;
            foreach ($salesitem as $item)
            {
                //start for salesitem....
                $default=Itemuom::findOne(['item_id'=>$item->item_id,'uom_id'=>$item->sales_item_uom]);
                $itemdetail=Item::findOne($item->item_id);

                $item->sales_item_price_with_tax = $default->item_sales_price;
                //for accounting transaction
                $total_sales_item_price_with_tax = $total_sales_item_price_with_tax + ($item->sales_item_price_with_tax * $item->sales_item_qty);

                /*if($item->sales_item_discount_price_with_tax=="" || $item->sales_item_discount_price_with_tax == NULL)
                            {
                                $item->sales_item_discount_price_with_tax = $item->sales_item_price_with_tax;
                            }   
                */
                /*$item->sales_item_discount_price = $this->get_salesprice_by_totalprice_itemtype($item->sales_item_discount_price_with_tax,$itemdetail->item_type_id);
                */
                //for accounting transaction
                $total_discount_price_with_tax = $total_discount_price_with_tax + ($item->sales_item_discount_price_with_tax * $item->sales_item_qty);

                $total_discount = $salesorder->sales_order_discount_amt;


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
                        $total_tax = $total_tax + $sales_item_tax->tax_amount;
                        $sales_item_tax->sales_order_id = $salesorder->id;
                        
                        
                    }
                }
            // end for sales-item tax
            }
            $total_discount_price_with_tax = $total_discount_price_with_tax - $salesorder->reward_point_discount;
            //print_r($total_tax);
            //die();
            $transaction = \Yii::$app->db->beginTransaction();
            try
            {
                if($salesorder->save(false))
                {
                    //////////////////////////////
                    /// Update the online database
                    $salesOnline = SalesOrderOnline::find()->where(['sales_order_no' => $salesorder->sales_order_no])->one();
                    if ( $salesOnline ) {
                        $sales = Yii::$app->db2->createCommand('UPDATE sales_order SET status = "Order Submitted" WHERE id = "'.$salesOnline->id.'"');
                        $test = $sales->execute();
                    }
                    
                    //////////////////////////////
                    
                    //for accouting...
                    $customer = Customer::findOne($salesorder->customer_id);
                    $customer_ledger = Ledgers::findOne(['code'=>$customer->customer_no]);
					if(!$customer_ledger) {
						echo "<h2>Customer Ledger not found!</h2>";
						echo "<pre>";print_r($customer); echo "</pre>";die();
					}
                    $entry_type = Entrytypes::FindOne(['label' => 'journal']);
                    $total_sales_item_price_with_tax_and_transport = $total_discount_price_with_tax + $salesorder->sales_order_transport_charge;

                    $entries = new Entries();
                    $entries->entrytype_id  = $entry_type->id;
                    $max = Entries::find()->where(['number' => Entries::find()->where(['entrytype_id'=>$entry_type->id])->max('number')])->one();
                    if($max == null)
                    {
                        $entries->number =  1;
                    }else{
                        $entries->number = $max->number + 1;
                    }

                    $entries->date          = date('Y-m-d');
//                    $entries->dr_total      = $entries->cr_total = $total_sales_item_price_with_tax_and_transport + $total_tax;
                    $entries->dr_total      = $entries->cr_total = $total_sales_item_price_with_tax_and_transport;
                    $entries->narration     = $salesorder->sales_order_remarks;
                    $entries->reference     = $salesorder->sales_order_no;
                    if(!($flag = $entries->save(false)))
                    {
                        Yii::$app->getSession()->setFlash('error','error in saving counter');
                        $transaction->rollBack();
                        return $this->redirect(['view', 'id' =>$salesorder->id]);
                    }
                    
                    
                    // entry tax
                    $entriesTax = new Entries();
                    $entriesTax->entrytype_id  = $entry_type->id;
                    $max = Entries::find()->where(['number' => Entries::find()->where(['entrytype_id'=>$entry_type->id])->max('number')])->one();
                    if($max == null)
                    {
                        $entriesTax->number =  1;
                    }else{
                        $entriesTax->number = $max->number + 1;
                    }

                    $entriesTax->date          = date('Y-m-d');
                    //$entries->dr_total      = $entries->cr_total = $total_sales_item_price_with_tax_and_transport + $total_tax;
                    $entriesTax->dr_total      = $entriesTax->cr_total = $total_tax;
                    $entriesTax->narration     = $salesorder->sales_order_remarks;
                    $entriesTax->reference     = $salesorder->sales_order_no;


                    if(!($flag = $entriesTax->save(false)))
                    {
                        Yii::$app->getSession()->setFlash('error','error in saving counter');
                        $transaction->rollBack();
                        return $this->redirect(['view', 'id' =>$salesorder->id]);
                    }

                    $entries_item1 = new Entryitems;
                    $entries_item_dis = new Entryitems;
                    $entries_item2 = new Entryitems;
                    $entries_item3 = new Entryitems;
                    $entries_item4 = new Entryitems;
                    $entries_item5 = new Entryitems;
                    $entries_item6 = new Entryitems;
                    $sales_ledger = Ledgers::FindOne(['code' => "2000"]);
                    // sales tax-type selection
                    $tax_ledger_c = Ledgers::FindOne(['code' => "OCGST"]);
                    $tax_ledger_s = Ledgers::FindOne(['code' => "OSGST"]);
                    $tax_ledger_t = Ledgers::FindOne(['code' => "TAXCLTD"]);
                    ////
                    $transport_ledger = Ledgers::FindOne(['code' => "TRANSDEL"]);
                    $total_sales_amt = $total_discount_price_with_tax - $total_tax;

                   
                    $entries_item1->entry_id    = $entries->id;
                    $entries_item1->ledger_id   = $customer_ledger->id;
                    $entries_item1->amount      = ($total_sales_item_price_with_tax_and_transport - $total_discount ) ;
                    $entries_item1->dc          = 'D';
                    $entries_item1->reconciliation_date = date('Y-m-d');
                    if(!($flag = $entries_item1->save(false)))
                    {
                        Yii::$app->getSession()->setFlash('error','error in saving counter #1');
                        $transaction->rollBack();
                        return $this->redirect(['view', 'id' =>$salesorder->id]);
                    }

                    //$entries_item2->insert_entry_item($entries->id,$sales_ledger->id,$total_sales_amt,"C");
                    $entries_item2->entry_id    = $entries->id;
                    $entries_item2->ledger_id   = $sales_ledger->id;
                    $entries_item2->amount      = $total_discount_price_with_tax;
                    //$entries_item2->amount      = $total_sales_amt;
                    
                    $entries_item2->dc          = 'C';
                    $entries_item2->reconciliation_date = date('Y-m-d');
                    if(!($flag = $entries_item2->save(false)))
                    {
                        Yii::$app->getSession()->setFlash('error','error in saving counter #2');
                        $transaction->rollBack();
                        return $this->redirect(['view', 'id' =>$salesorder->id]);
                    }
                    //$entries_item3->insert_entry_item($entries->id,$tax_ledger->id,$total_tax,"C");
                    $entries_item3->entry_id    = $entriesTax->id;
                    $entries_item3->ledger_id   = $tax_ledger_c->id;
                    $entries_item3->amount      = $total_tax / 2;
                    $entries_item3->dc          = 'C';
                    $entries_item3->reconciliation_date = date('Y-m-d');
                    
                    $entries_item4->entry_id    = $entriesTax->id;
                    $entries_item4->ledger_id   = $tax_ledger_s->id;
                    $entries_item4->amount      = $total_tax / 2;
                    $entries_item4->dc          = 'C';
                    $entries_item4->reconciliation_date = date('Y-m-d');
                    if(!($flag = $entries_item3->save(false) && $flag = $entries_item4->save(false)) )
                    {
                        Yii::$app->getSession()->setFlash('error','error in saving counter #3');
                        $transaction->rollBack();
                        return $this->redirect(['view', 'id' =>$salesorder->id]);
                    }
                     // $entries_item4->insert_entry_item($entries->id,$transport_ledger->id,$salesorder->sales_order_transport_charge,"C");
                    $entries_item5->entry_id    = $entries->id;
                    $entries_item5->ledger_id   = $transport_ledger->id;
                    $entries_item5->amount      = $salesorder->sales_order_transport_charge;
                    $entries_item5->dc          = 'C';
                    $entries_item5->reconciliation_date = date('Y-m-d');
                    if(!($flag = $entries_item5->save(false)))
                    {
                        Yii::$app->getSession()->setFlash('error','error in saving counter #4');
                        $transaction->rollBack();
                        return $this->redirect(['view', 'id' =>$salesorder->id]);
                    }
                     //discount 
//                    $entries_item5= new Entryitems;

                    $discount_ledger = Ledgers::FindOne(['code' => 'DISCOUNT']);
                    $entries_item6->entry_id    = $entries->id;
                    $entries_item6->ledger_id   = $discount_ledger->id;
                    $entries_item6->amount      = $total_discount;
                    $entries_item6->dc          = 'D';
                    $entries_item6->reconciliation_date = date('Y-m-d');
                    if(!($flag = $entries_item6->save(false)))
                    {
                        Yii::$app->getSession()->setFlash('error','error in saving counter #5');
                        $transaction->rollBack();
                        return $this->redirect(['view', 'id' =>$salesorder->id]);
                    }
                    
                    //tax collected entry
                    $entries_item7 = new Entryitems;
                    $entries_item7->entry_id    = $entriesTax->id;
                    $entries_item7->ledger_id   = $tax_ledger_t->id;
                    $entries_item7->amount      = $total_tax;
                    $entries_item7->dc          = 'D';
                    $entries_item7->reconciliation_date = date('Y-m-d');
                    if(!($flag = $entries_item7->save(false)))
                    {
                        Yii::$app->getSession()->setFlash('error','error in saving counter #4');
                        $transaction->rollBack();
                        return $this->redirect(['view', 'id' =>$salesorder->id]);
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
                            $flag = $payment_entries->getCreateEntries($entry_type2->id,$salespayment->sales_payment_amt,$salesorder->sales_order_remarks,$salesorder->sales_order_no,$customer_ledger->id,$cash_ledger->id);

                    }else
                    {
                        $flag = 'true';
                    }
                    if($flag == "true")
                    {
                        $transaction->commit();
						// updated sushil
                        $connected = @fsockopen("liandsons.com", 80); 
                        if (!$connected){
                            //$transaction->rollback();
                            Yii::$app->getSession()->setFlash('error',"No Internet Connection");
                            //return $this->redirect(Yii::$app->request->referrer);
                        } else {
                            $this->taskAssign($salesorder->sales_order_no, 3, $salesorder->branch_id);
                        }
						// updated sushil

                        return $this->redirect(['view', 'id' =>$salesorder->id]);
                    }else
                    {
                        $transaction->rollBack();
                        Yii::$app->getSession()->setFlash('error','error in payment entery');
                        return $this->redirect(['view', 'id' =>$salesorder->id]);
                    }
                }
            }catch (Exception $e)
            {
                $transaction->rollBack();
                           Yii::$app->getSession()->setFlash('error','error in try');
                             return $this->redirect(['view', 'id' =>$salesorder->id]);
            }
        } elseif ( $status ==  'SUB') {
            Yii::$app->getSession()->setFlash('error','This salesorder has been already submitted');
            return $this->redirect(['view', 'id' =>$salesorder->id]);
        } elseif ( $status ==  'PRO' ) {
            Yii::$app->getSession()->setFlash('error','This salesorder has been processed');
            return $this->render('view', [
                'model' => $this->findModel($id),
            ]);
        } elseif ( $status ==  'FDL' ) {
            Yii::$app->getSession()->setFlash('error','This salesorder has been fully submitted');
            return $this->render('view', [
                'model' => $this->findModel($id),
            ]);
        } else {
            return $this->render('view', [
                'model' => $this->findModel($id),
            ]);
        }
    }

//----------------------showing detail for today sales-----------------------

    public function actionTodayDetail(){
        $currentDate = DATE('Y-m-s');

        $sales = (new \Yii\db\Query())
                 ->select('SUM(s.sales_order_net_total) as today_sales, SUM(s.sales_order_discount_amt) as today_discount, s.branch_id,  DATE(s.sales_order_updated_on) AS date_sales')
                 ->from(['s' => 'sales_order'])
                 ->Where('DATE(`s`.`sales_order_updated_on`) = CURDATE()')
                 ->groupBy(["s.branch_id"])
                 ->all()
                 ;

        $expenditure = (new \Yii\db\Query())
                        ->select('branch_id as eBranch,SUM(amount) as expenses')
                        ->from('expenditure')
                        ->Where('DATE(`updated_on`) = CURDATE()')
                        ->groupBy(["branch_id"])
                        ->all();

        $recovery = (new \Yii\db\Query())
                        ->select('branch_id as rBranch,SUM(amount) as recover')
                        ->from('recovery')
                        ->Where('DATE(`updated_on`) = CURDATE()')
                        ->groupBy(["branch_id"])
                        ->all();
                        

        $payment  = (new \Yii\db\Query())
                    ->select('s.id,s.sales_order_no,s.customer_id as customer,s.sales_order_status, s.branch_id as pBranch, i.id AS invoice_id, SUM(p.sales_payment_amt) AS Total_payment, s.sales_order_net_total AS Total_amount, p.sales_payment_mode, p.recovery_id')
                    ->from(['s' => 'sales_order'])
                    ->join('join','sales_order_invoice i','s.id = i.sales_order_id')
                    ->join('join','sales_payment p','i.id = p.sales_order_invoice_id')
                    ->Where('DATE(`sales_payment_date`) = CURDATE()')
                    ->andFilterWhere(['not like','sales_order_status',['or',"CAN","NEW"]])
                    ->groupBy(['p.sales_payment_mode'])
                    ;


        $querySalesPayment = (new \Yii\db\Query())
                    ->select('s.*')
                    ->from(['s' => $payment])
                    ->where(['recovery_id' => null])
                    ->groupBy(['pBranch'])
                    ->all();

        return $this->render('todayDetail', [
                    'querySalesPayment' => $querySalesPayment,
                    'payment' => $payment,
                    'sales' => $sales,
                    'expenditure' => $expenditure,
                    'recovery' => $recovery,
                    ]);
                
    }

    public function actionCancel($id)
    {
        $salesorder = $this->findModel($id);
        $salesorder->sales_order_status = 'CAN';
		$salesorder->sales_order_updated_by = Yii::$app->user->identity->username;
        $salesorder->sales_order_updated_on = date('Y-m-d H:i:s');
        
        $salesorder->sales_order_updated_by = Yii::$app->user->identity->username;
        $model_entries = Entries::find()->where(['reference' => $salesorder->sales_order_no])->orderBy('id')->all();

        //$temp = $model_entries->count();
        //echo $temp;
        //echo '<br>';
        
        $transaction = Yii::$app->db->beginTransaction();
        try
        {
            if($flag = $salesorder->save(false))
            {  
                foreach($model_entries as $entries)
                {
                    $new_entries = new Entries();
                    $old_entry_id = $entries->id;
                    //$entries->id = NULL;
                    $new_entries->entrytype_id = $entries->entrytype_id;
                    $new_entries->dr_total = $entries->dr_total;
                    $new_entries->cr_total = $entries->cr_total;
                    $max = Entries::find()
                                ->where(['number' => Entries::find()->where(['entrytype_id'=>$entries->entrytype_id])->max('number')])
                               ->one();
                    if($max == null)
                    {
                        $new_entries->number = 1;
                    }else{
                          $new_entries->number = $max->number + 1;
                    }
                    $new_entries->date = date('Y-m-d');
                    $new_entries->narration = "Cancelation of Sales";
                    $new_entries->reference = $entries->reference."_C";
                    
                    if($flag = $new_entries->save(false))
                    {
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
                            
                            if(!($flag = $new_entryitems->save(false))){
                                $transaction->rollBack();
                                Yii::$app->getSession()->setFlash('error','Unable to cancel,(###)');
                                return $this->redirect(['index']);
                            }
                        }
                    } else {
                        $transaction->rollBack();
                        Yii::$app->getSession()->setFlash('error','Unable to cancel,(###)');
                        return $this->redirect(['index']);
                    }

                }
            } else {
                $transaction->rollBack();
                Yii::$app->getSession()->setFlash('error','Unable to cancel,(***)');
                return $this->redirect(['index']);
            }
//JMS
            if($flag){
                $deliveryCancel = $this->deliveryCancel($salesorder->id);
                Yii::$app->getSession()->setFlash('success','Also Canceled the Delivey on Date: '.$deliveryCancel);

                // reward point restore for online sales
                if($salesorder->online == 'Y')
                    $this->reward_point_restore($salesorder->sales_order_no);

                $transaction->commit();
                return $this->redirect(['index']);
               // return $this->render('view',['id'=>$id, 'model'=>$salesorder]);
               //////////// 09march2017
            }
        } catch(Exception $e){
                $transaction->rollBack();
                Yii::$app->getSession()->setFlash('error','Unable to cancel,(***)');
                return $this->redirect(['index']);
        }
        //makes changes to the Acounting also
        //delete or update status of respective sales_order_invoice, sales payment, sales items, sales_item_tax, sales_return, sales return item, etc
       
    }

    
    public function deliveryCancel($id)
    {
        $DeliveryCount = StockDelivery::find()->where(['sales_order_id' => $id])->count();
        $modelsDelivery = StockDelivery::find()->where(['sales_order_id' => $id])->all();//collect all the 
        $stockdeliverytNumber = "\" ";

        //echo 'DeliveryCount ';
        //print_r($DeliveryCount);
        //echo '<br>';
        
        if($DeliveryCount > 0)
        {
            
            $transaction = \Yii::$app->db->beginTransaction();
            foreach ($modelsDelivery as $modelsStockDelivery)
            {
                if($modelsStockDelivery->stock_delivery_status != "CAN")
                {
                    $modelsStockDelivery->stock_delivery_updated_on = date('Y-m-d H:m:s');
                    $modelsStockDelivery->stock_delivery_update_ops = "CAN";
                    $modelsStockDelivery->stock_delivery_updated_by = Yii::$app->user->identity->username;
                    $modelsStockDelivery->stock_delivery_status = "CAN";
                    $modelsDeliveredItem  = $modelsStockDelivery->deliveredItems;
                    $modelsStock = new Stock();

                    try
                    {
                        if($modelsStockDelivery->save(false))
                        {
                            $amount = 0.0;
                            $modelsEntries = new Entries();

                            $modelSalesOrder = $this->findModel($modelsStockDelivery->sales_order_id);
                            $modelsSalesItem = $modelSalesOrder->salesItems;
                            
                            //echo 'modelsSalesItem';
                            //print_r($modelsSalesItem);
                            //echo '<br>';
                            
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
//JMS
                            foreach ($modelsDeliveredItem as $modelDeliveredItem)
                            {
                                // varaible used during the accounting
                                $amount = $amount + ($costOfEachItem[$i] * $modelDeliveredItem->item_qty);
                                //$amount = 12345;
                                //
                                //-------------------Redo the def Stock item as it get cancel-------------------------
                                $stockwarehouse = new Stock();//creating new instance of stock
                                $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->count();
                                $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelDeliveredItem->warehouse_id])->all();
                                if($stockWarehouseCount > 0)
                                {
                                    foreach($stockWarehouse as $stockwarehouse)
                                    {
                                        if($stockwarehouse->item_id == $modelDeliveredItem->item_id && $stockwarehouse->uom_id == $modelDeliveredItem->item_uom)
                                        {
                                            $stockwarehouse->quantity = $stockwarehouse->quantity + $modelDeliveredItem->item_qty;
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
                                if($modelDeliveredItem->alt_item_uom != NULL && $modelDeliveredItem->alt_item_qty != NULL)
                                {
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
//JMS
                            /*
                            //*************--------accounting start-------------------------------------------
                            $remark = "Cancelation of order";
                                   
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
                                        return $this->redirect(['index']);
                                    }
                                    
                                    
                                } else
                                {
                                    Yii::$app->getSession()->setFlash('error', 'Sorry, faild in cancelling account entry item in Credit .');
                                    $transaction->rollBack();
                                    return $this->redirect(['index']);
                                }
                            }else
                            {
                                Yii::$app->getSession()->setFlash('error', 'Sorry, faild in cancelling account entry .');
                                $transaction->rollBack();
                                return $this->redirect(['index']);
                            }
//JMS
                            */      
                            //-----------------------end of entries item----------------------------------------------
                            //*****************************cancellation done------------------------------------------

                            if($flag)
                            {
                                $stockdeliverytNumber = $stockdeliverytNumber.$modelsStockDelivery->stock_delivery_updated_on."\" ";
                            }else{
                                Yii::$app->getSession()->setFlash('error', 'error in changing the status.');
                                $transaction->rollBack();
                                return $this->redirect(['index']);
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
            }

            if($flag)
                {
                    $transaction->commit();
                    return $stockdeliverytNumber;
                }
        } else {
            return "There is no Delivery";
        }
    }

    public function actionOnlineConn() {
        //$sql = '';
        
        $db2Rows = Yii::$app->db2->createCommand('SELECT * FROM sales_order');
        $test = $db2Rows->queryAll();
        //$db2Rows = Yii::$app->db2->createCommand()->select('*')->from('sales_order')->query;
        //$db2Rows = Yii::$app->db2->select('*')->from('sales_order')->query;
        print_r($test);
        /* $searchModel = new SalesOrSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]); */
        //$online = SalesorderOnline::find()->select('')->all();
        
    }
    
    public function actionOnline() {
        $con = mysqli_connect("globizsdemo.com","gdemo_marappuser","Marketing@54321","gdemo_marketing_app");
        // Check connection
        if (mysqli_connect_errno())
        {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
        }

        $counter_order = Counter::findOne("sales_order_online");
        //$sql="SELECT Lastname,Age FROM Persons ORDER BY Lastname";
        
        if ( $counter_order ) {
            $sql = "SELECT * FROM sales_order WHERE id > '".$counter_order->value."'";
        } else {
            $sql = "SELECT * FROM sales_order";
        }
        
        $counter_item = Counter::findOne("sales_item_online");
        //$count = "SELECT COUNT(id) AS new_order FROM sales_order";
        if ( $counter_item ) {
            $sqlSI = "SELECT * FROM sales_item WHERE id > '".$counter_item->value."'";
        } else {
            $sqlSI = "SELECT * FROM sales_item";
        }
        
        $result = $con->query($sql);
        $new_order = $result->num_rows;
        $resultSI = $con->query($sqlSI);

        $foo = false;
        if ($result->num_rows > 0) {
            
            // output data of each row
            while($row = $result->fetch_assoc()) {
                $salesorder = new SalesOrderOnline();
                //$counter_order = Counter::findOne("sales_order");
                //$counter_order->value = $counter_order->value+1;
                $salesorder->id = $row["id"]; 
                
                $salesorder->client_id = $row["client_id"];
                $salesorder->description = $row["description"];
                $salesorder->date = $row["date"];
                $salesorder->created_by = $row["created_by"];
                $salesorder->updated_by = $row["updated_by"];
                $salesorder->status = 'New Order';//$row["status"];
                $salesorder->new_order = 'Y';
                $flag = $salesorder->save(false);
                if ( $flag ) {
                    //$counter_order->save(false);
                    echo 'ola<br>';
                    $foo = true;
                }
            } 
            $id = SalesOrderOnline::find()->select('id')->limit(1)->orderBy('id desc')->one();
            $counter_order->value = $id->id;
            $counter_order->save(false);
        } /* else {
            echo "0 results";
        } */
        
        if ($resultSI->num_rows > 0) {
            while($row = $resultSI->fetch_assoc()) {
                $saleitems = new SalesItemOnline();
                $saleitems->id = $row["id"];
                $saleitems->sales_order_id = $row["sales_order_id"];
                $saleitems->product_id = $row["product_id"];
                $saleitems->price = $row["price"];
                $saleitems->amount = $row["amount"];
                $saleitems->quantity = $row["quatity"];
                $saleitems->remark = $row["remark"];
                $saleitems->status = $row["status"];
                $flag = $saleitems->save(false);
                if ( $flag ) {
                    echo 'dum <br>';
                } 
            }
            $id = SalesItemOnline::find()->select('id')->limit(1)->orderBy('id desc')->one();
            $counter_item->value = $id->id;
            $counter_item->save(false);
        }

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
    
    public function actionOnlineUpdate() {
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
                $salesorder->updated_by = $row["updated_by"];
                $salesorder->status = $row["status"];
                //$salesorder->new_order = 'Y';
                $flag = $salesorder->save(false);
                $items = SalesItemOnline::find()->where(['sales_order_id' => $id])->all();
                foreach ( $items as $item ) {
                    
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
    
    public function actionOnline2() {
        $con = mysqli_connect("globizsdemo.com","gdemo_marappuser","Marketing@54321","gdemo_marketing_app");
        // Check connection
        if (mysqli_connect_errno())
        {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
        }

        $counter_order = Counter::findOne("sales_order_online");
        //$sql="SELECT Lastname,Age FROM Persons ORDER BY Lastname";
        //$sql = "SELECT * FROM sales_order";
        $sql = "SELECT * FROM sales_order WHERE date > '".$counter_order->value."'";
        
        $id = SalesItemOnline::find()->max(id);
        //$sqlSI = "SELECT * FROM sales_item WHERE id > '".$id."'";
        
        //$count = "SELECT COUNT(id) AS new_order FROM sales_order";
        
        $result = $con->query($sql);
        $new_order = $result->num_rows;

        $foo = false;
        if ($result->num_rows > 0) {
            
            // output data of each row
            while($row = $result->fetch_assoc()) {
                $salesorder = new SalesOrderOnline();
                //$counter_order = Counter::findOne("sales_order");
                //$counter_order->value = $counter_order->value+1;
                $salesorder->id = $row["id"]; 
                
                $salesorder->client_id = $row["client_id"];
                $salesorder->description = $row["description"];
                $salesorder->date = $row["date"];
                $salesorder->created_by = $row["created_by"];
                $salesorder->updated_by = $row["updated_by"];
                $salesorder->status = $row["status"];
                $salesorder->new_order = 'Y';
                $flag = $salesorder->save(false);
                if ( $flag ) {
                    //$counter_order->save(false);
                    //echo 'ola<br>';
                    $foo = true;
                }
            } 
            $id = SalesOrderOnline::find()->select('date')->limit(1)->orderBy('id desc')->one();;
            $counter_order->value = $id->date;
            $counter_order->save(false);
        } /* else {
            echo "0 results";
        } */
        
        /* if ($resultSI->num_rows > 0) {
            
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
        if ( $foo ) {
            return $result->num_rows . ' New Orders';
        } else {
            //return false;
            return '0 New Orders';
        }
        
    }
    
    public function actionCustomerDetail($id) {
        //$sales = SalesOrderOnline::findOne($id);

        $client = Yii::$app->db2->createCommand('SELECT * FROM client_details WHERE id = "'.$id.'"');
        $test = $client->queryAll();
        
        foreach ( $test as $data ) {
            $detail[] = $data['name'];
            $detail[] = $data['leikai'] . ', Landmark: ' . $data['leikai'] . ', Area ' . $data['area'];
            $detail[] = $data['phone'];
            $detail[] = $data['email'];
            //$detail[] = $data['geo_location'];
        }
        
        if ( $test ) {
            return Json::encode($detail);
        } else {
            return false;
        }
    }
    
    public function actionInvoiceBill($id) {
        $model = Salesorder::findOne(['id' => $id]);
        $customer = Customer::findOne(['id' => $model->customer_id ]);
        if ( $customer->customer_email ) {
            Yii::$app->mailer->compose(['html' => 'mailBill'],['model' => $model])
            ->setFrom('liandsons.com@gmail.com')
            ->setTo('disismynuid@gmail.com')
            ->setSubject('Invoice')
            ->send();
        } 
        return true;
    }
    
    public function PDF($content, $orientation, $filename) {
        // setup kartik\mpdf\Pdf component
        $pdf = new Pdf([
                // set to use core fonts only
                'mode' => Pdf::MODE_CORE, 
                // A4 paper format
                'format' => Pdf::FORMAT_A4, 
                // portrait orientation
                'orientation' => $orientation, 
                // stream to browser inline
                //'destination' => Pdf::DEST_DOWNLOAD,
                'content' => $content,  
                // format content from your own css file if needed or use the
                // enhanced bootstrap css built by Krajee for mPDF formatting 
                'cssFile' => '@vendor/kartik-v/yii2-mpdf/assets/kv-mpdf-bootstrap.min.css',
                // any css to be embedded if required
                'cssInline' => '.kv-heading-1{font-size:18px}', 
                // set file name
                'filename' => $filename.'.pdf',
                'options' => ['title' => 'L.I. & SONS ENTERPRISES'],
                'methods' => [ 
                        'SetHeader'=>['L.I. & SONS ENTERPRISES'], 
                        'SetFooter'=>['{PAGENO}'],
                ]
        ]);
 
        // return the pdf output as per the destination setting
        return $pdf->render(); 
    }
    
    public function encrypt_decrypt($action, $string) {
        $output = false;
        $encrypt_method = "AES-256-CBC";
        $secret_key = '000102030405060708090a0b0c0d0e0f';
        $secret_iv = 'This is my secret iv';
        // hash
        $key = hash('sha256', $secret_key);

        // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
        $iv = substr(hash('sha256', $secret_iv), 0, 16);
        if ( $action == 'encrypt' ) {
            $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
            $output = base64_encode($output);
        } else if( $action == 'decrypt' ) {
            $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
        }
        return $output;
    }
    
    public function actionUpload($id) {
        $stock = StockDelivery::findOne(['sales_order_id' => $id]);
        $modelSalesOrder = Salesorder::findOne(['id' => $id]);
        
        if ( $modelSalesOrder->online != 'Y' ) {
            $transaction = Yii::$app->db2->beginTransaction();
            try {
                $con = mysqli_connect("liandsons.com","root","listeel","marketing_app");
                //$flag = false;
                if ( !($con) ) {
                    $transaction->rollBack();
                    Yii::$app->getSession()->setFlash('error',"Connection Failed. Please Check Your Internet Connection");
                    return $this->redirect(['view', 'id' => $id]);
                
                }
                // Check connection
                if (mysqli_connect_errno())
                {
                    $transaction->rollBack();
                    Yii::$app->getSession()->setFlash('error', "Failed to connect to server. Please try again." . mysqli_connect_error());
                    /* return $this->render('view', [
                        'model' => $this->findModel($id),
                    ]); */
                    return $this->redirect(['view', 'id' => $id]);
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
                        $client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, phone, email, leikai, active_status, created_date) VALUES( "'.$client_id.'", "'.$customer->customer_name.'", "'.$customer->customer_phone.'", "'.$customer->customer_email.'", "'.$customer->customer_address.'", "A", "'.date("Y-m-d H:i:s").'" )');
                    } else if ( ($customer->customer_phone) && empty($customer->customer_email) ) {
                        $client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, phone, leikai, active_status, created_date) VALUES( "'.$client_id.'", "'.$customer->customer_name.'", "'.$customer->customer_phone.'", "'.$customer->customer_address.'", "A", "'.date("Y-m-d H:i:s").'" )');
                    } else if ( ($customer->customer_email) && empty($customer->customer_phone) ) {
                        $client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, email, leikai, active_status, created_date) VALUES( "'.$client_id.'", "'.$customer->customer_name.'", "'.$customer->customer_email.'", "'.$customer->customer_address.'", "A", "'.date("Y-m-d H:i:s").'" )');
                    } else {
                        $client = Yii::$app->db2->createCommand('INSERT INTO client_details(id, name, leikai, active_status, created_date) VALUES( "'.$client_id.'", "'.$customer->customer_name.'",  "'.$customer->customer_address.'", "A", "'.date("Y-m-d H:i:s").'" )');
                    }
                    
                    if( $client->execute() ) {
                        $customer->online_id = $client_id;
                        $customer->save();
                        $modelSalesOrder->online_client_id = $client_id;
                        $modelSalesOrder->save(); ////
                    } else {
                        $transaction->rollBack();
                        Yii::$app->getSession()->setFlash('error',"sorry!failed to save data on online database. Please try again.");
                        return $this->render('view', [
                            'model' => $this->findModel($id),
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
                
                $salesOrder = Yii::$app->db2->createCommand('INSERT INTO sales_order(id, client_id, date, status, payment_mode,reffer_by,total_amount,offline_sales_order_id,offline_sales_order_no) VALUES("'.$so_id.'",  "'.$client_id.'", "'.date('Y-m-d H:i:s').'", "Loading", "'.$salesPayment->sales_payment_mode.'","'.$modelSalesOrder->refer_by.'","'.$salesOrderInvoice->sales_order_invoice_amount.'","'.$modelSalesOrder->id.'","'.$modelSalesOrder->sales_order_no.'")');
                //$so_id
                if ( $salesOrder->execute() ) {
                    $items = SalesItem::findAll(['sales_order_id' => $modelSalesOrder->id]);
                    foreach ( $items as $item ) {
                        // Insert into sales order item
                        
                        $amount= $item->sales_item_discount_price_with_tax*$item->sales_item_qty;
                                            
                        $salesItems = Yii::$app->db2->createCommand('INSERT INTO sales_item( sales_order_id, product_id, price,dis_price, quatity,amount, remark, status) VALUES("'.$so_id.'", "'.$item->item_id.'", "'.$item->sales_item_price_with_tax.'", "'.$item->sales_item_discount_price_with_tax.'", "'.$item->sales_item_qty.'", "'.$amount.'", "Sales Order From Offline", "A" )');
                        //$salesItems->execute();
                        if(!($salesItems->execute())) {
                            $transaction->rollBack();
                            Yii::$app->getSession()->setFlash('error',"sorry! failed to save data on online database. Please try again.");
                            return $this->render('view', [
                                'model' => $this->findModel($id),
                            ]);
                        } else {
                            $transaction->commit();
                            $stock = StockDelivery::findOne(['sales_order_id' => $id]);
                            $stock->delivery_truck_no = 'Y';
                            $stock->save();
                            Yii::$app->getSession()->setFlash('success',"Succesfully assigned to Truck App.");
                            return $this->render('view', [
                                'model' => $this->findModel($id),
                            ]);
                        }
                    }
                    //$modelSalesOrder->
                } else {
                    $transaction->rollBack();
                    Yii::$app->getSession()->setFlash('error',"sorry! failed to save data on online database. Please try again.");
                    /* return $this->render('view', [
                        'model' => $this->findModel($id),
                    ]); */
                    return $this->redirect(['view', 'id' => $id]);
                }   
                mysqli_close($con);
            } catch (Exception $e) {
                $transaction->rollBack();
                Yii::$app->getSession()->setFlash('error',"sorry! failed to save data on online database. Please try again.");
                /* return $this->render('view', [
                    'model' => $this->findModel($id),
                ]); */
                return $this->redirect(['view', 'id' => $id]);
            }
        } else {
            $salesOnline = SalesOrderOnline::find()->where(['sales_order_no' => $modelSalesOrder->sales_order_no])->one();
            if ( $salesOnline ) {
                $sales = Yii::$app->db2->createCommand('UPDATE sales_order SET status = "Loading" WHERE id = "'.$salesOnline->id.'"');
                $test = $sales->execute();
            }
        }
        
        return $this->redirect(['view', 'id' => $id]);
    }
	
	// Updated Sushil start
    public function taskAssign($orderno, $tasktype, $branch_id='') {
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
        curl_setopt($ch, CURLOPT_URL,"http://liandsons.com/marketing_app/api/web/v1/taskmanagers/autotaskcreate");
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
	
	public function updateTaskOrderDetails($order) {
        $orderdetails = array();
        $orderitems = Salesitem::find()->asArray()->select('item_id, sales_item_qty, sales_item_uom')->where(['sales_order_id'=>$order->id])->all();
        foreach($orderitems as $item) {
            $orderdetails[$item['item_id']]['qty'] = $item['sales_item_qty'];
            $orderdetails[$item['item_id']]['uom'] = $item['sales_item_uom'];
        }
        $orderdetails = json_encode($orderdetails);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,"http://liandsons.com/marketing_app/api/web/v1/taskmanagers/updateorderdetails");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "id=".$order->sales_order_no."&od=".$orderdetails);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $server_output = curl_exec($ch);
        curl_close ($ch);

        $msg = json_decode($server_output);

        if(!$msg || !isset($msg->status) || !$msg->status)
            Yii::$app->session->setflash('warning', 'Unable to update Order Items. Please update again!');
        else if($msg->status==1) {
            Yii::$app->session->setflash('success', 'Successfully synced!');
        }
    }
    // Updated Sushil stop

    // restore reward point for online order upon order cancellation
    public function reward_point_restore($sales_order_no) {
        $online_sales_id = SalesOrderOnline::find()->asArray()->select('id')->where(['sales_order_no'=>$sales_order_no])->one();
        if($online_sales_id)
            Yii::$app->db2->createCommand("UPDATE reward_point SET status='0' WHERE redeemed_sales_order_id=".$online_sales_id['id'])->execute();
    }
}
