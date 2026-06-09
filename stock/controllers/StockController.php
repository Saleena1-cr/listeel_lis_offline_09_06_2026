<?php

namespace app\modules\stock\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;

use app\modules\stock\models\Stock;
use app\modules\stock\models\StockSearch;
use app\modules\stock\models\Salesorder;
use app\modules\stock\models\Salesorderinvoice;
use app\modules\sales\models\Salespayment;
use app\modules\stock\models\UserBranch;

use app\modules\stock\models\StockReceipt;
use app\modules\stock\models\StockReceiptSearch;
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
use app\modules\setup\models\Customer;
use app\modules\setup\models\Ledgers;
use app\modules\sales\models\Counter;
use app\modules\sales\models\Counterdailly;

/**
 * StockController implements the CRUD actions for Stock model.
 */
class StockController extends Controller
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
     * Lists all Stock models.
     * @return mixed
     */
    public function actionIndex()
    {
        if(!Yii::$app->user->can('admin')){
            $searchModel = new StockSearch(['branch_id' => Yii::$app->user->identity->branchs]);
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

            return $this->render('index', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);

        }else{
        $searchModel = new StockSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    }

    /**
     * Displays a single Stock model.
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
     * Creates a new Stock model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Stock();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Stock model.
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
     * Deletes an existing Stock model.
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
     * Finds the Stock model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Stock the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Stock::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }


    //-------------------------------------------------------------------------

    public function actionChangedb(){
        //$modelFin = FinancialYear::find()->max('id');
        $model = FinancialYear::find()->where(['id' => FinancialYear::find()->max('id')])->one();
        $count = 0;
        $message = ' ';
        $database = ' ';

        Yii::$app->cache->flush();

        if(isset($_POST['submit']))
        {
            if(!empty($_POST['dbname']))
            {

                $dbname = $_POST['dbname'];
                $BACKUP_PATH = "/xampp/htdocs/listeel/_backup/";
                

                    $server_name   = "localhost";
                    $username      = "root";
                    $password      = "";
                    $database_name = "lis2025";
                    $database_name2 = $dbname;
                    $date_string   = date("Ymd");


                    // Create connection
                $conn = mysqli_connect($server_name, $username, $password);
                // Check connection
                if (!$conn) 
                {
                    $count = -1;
                    $message = "unable to connect to phpMyAdmin";
                    return $this->render('changeDb', [
                                    'model' => $model,
                                    'count' => $count,
                                    'message' => $message,
                                    'database' => $database,
                                ]);
                }

                // Create database
                $sql = "CREATE DATABASE ".$database_name2;
                if (mysqli_query($conn, $sql)) 
                {
                    $cmd = "/xampp/mysql/bin/mysqldump --log-error=mysqldump_error.log -h {$server_name} -u {$username} --no-data {$database_name} purchase_order_item  purchase_payment account purchase_order_invoice received_item stock_receipt purchase_order sales_item sales_payment sales_order_invoice sales_item_tax sales_return_item sales_return reserved_item reserve delivered_item stock_delivery sales_order recovery distributed_item stock_distribution expenditure online_sales_complete sales_item_online sales_order_online stock_audit deposit branch_cash_transfer sales_order_stats  sales_closing sales_closing_items sales_closing_type > " . $BACKUP_PATH . "{$date_string}_{$database_name}.sql && /xampp/mysql/bin/mysqldump  -h {$server_name} -u {$username} {$database_name} auth_assignment auth_item auth_item_child auth_rule branch counter counter_dailly counter_update customer customer_type financial_year item item_tax item_type item_uom payment_option status stock supplier supplier_item supplier_type tax uom  user token user_branch warehouse driver online_status truck truck_assign truck_type user2 reward_point_settings >> " . $BACKUP_PATH . "{$date_string}_{$database_name}.sql
                        ";

                    $arr_out = array();
                    unset($return);

                    exec($cmd, $arr_out, $return);

                    if($return !== 0) 
                    {
                        $count = -1;
                        $sql = "DROP DATABASE ".$database_name2;
                        mysqli_query($conn, $sql);
                        $m1 = "download mysqldump for {$server_name} : {$database_name} failed with a return code of {$return}\n\n";
                        $m2 = "Error message was:\n";
                        //$m3 = `tail -n 1 $file`;
                        $file = escapeshellarg("mysqldump_error.log");
                        $message = $m1." ".$m2;
                        return $this->render('changeDb', [
                            'model' => $model,
                            'count' => $count,
                            'message' => $message,
                            'database' => $database,
                        ]);
                    }else
                    {
                        echo "successful";
                        $cmd = "/xampp/mysql/bin/mysql -h {$server_name} -u {$username} {$database_name2} < " . $BACKUP_PATH . "{$date_string}_{$database_name}.sql";
                        $arr_out = array();
                        unset($return);

                        exec($cmd, $arr_out, $return);
                            if($return !== 0) 
                            {
                                $count = -1;
                                $sql = "DROP DATABASE ".$database_name2;
                                mysqli_query($conn, $sql);
                                $m1 = "upload mysql for {$server_name} : {$database_name} failed with a return code of {$return}\n\n";
                                $m2 = "Error message was:\n";
                                $file = escapeshellarg("mysqldump_error.log");
                                $m3 = `tail -n 1 $file`;
                                $message = $m1." ".$m2." ".$m3;
                                echo "- $message\n\n";
                                return $this->render('changeDb', [
                                    'model' => $model,
                                    'count' => $count,
                                    'message' => $message,
                                    'database' => $database,
                                ]);
                            }else
                            {
                                 $count = 1;
                                 $message = "success my";
                                 $database = $dbname;
                                 return $this->render('changeDb', [
                                    'model' => $model,
                                    'count' => $count,
                                    'message' => $message,
                                    'database' => $database,
                                ]);
                            }
                    }        
                }else
                {
                        $count = -1;
                        $message = "unable to crate the databse";
                                 return $this->render('changeDb', [
                                    'model' => $model,
                                    'count' => $count,
                                    'message' => $message,
                                    'database' => $database,
                                ]);
                }
            }else{
                $message = "Please give the database name";
                    return $this->render('changeDb', [
                                    'model' => $model,
                                    'count' => $count,
                                    'message' => $message,
                                    'database' => $database,
                                ]);
            }

        }


            if(isset($_GET['flush']))
            {
                $yr = $_GET['dbname'];
                $server_name   = "localhost";
                    $username      = "root";
                    $password      = "";
                    $database_name = $yr;



                    // Create connection
                $conn = mysqli_connect($server_name, $username, $password, $database_name);

                if (!$conn) 
                {
                    $message = "unable to connect to phpMyAdmin";
                    $database = $yr;
                    return $this->render('changeDb', [
                                    'model' => $model,
                                    'count' => $count,
                                    'message' => $message,
                                    'database' => $database,
                                ]);
                }

                /*$tableToBeflush = array(  "delivered_item",  "distributed_item",  "entries",  "entryitems",  "expenditure",  "purchase_order",  "purchase_order_invoice",  "purchase_order_item",  "purchase_payment",  "received_item",  "recovery",  "reserve",  "reserved_item",  "sales_item",  "sales_item_tax",  "sales_order",  "sales_order_invoice",  "sales_payment",  "sales_return",  "sales_return_item",  "stock_delivery",  "stock_distribution",  "stock_receipt");*/
                $tableToBeflush = array(  'purchase_order_item',  'purchase_payment',  'account',  'purchase_order_invoice', "received_item", "stock_receipt",'purchase_order',"sales_item","sales_payment","sales_order_invoice","sales_item_tax","sales_return_item",  "sales_return","reserved_item","reserve","delivered_item","stock_delivery","sales_order","recovery","distributed_item","stock_distribution","expenditure","online_sales_complete","sales_item_online", "sales_order_online","stock_audit", "deposit");
                foreach ($tableToBeflush as  $tableName) 
                {
                    $sql = "delete from ".$tableName;
                    if (!mysqli_query($conn, $sql))
                    {
                        $count = 1;
                        $database = $yr;
                        $message = "unable to truncate ".$tableName;
                        return $this->render('changeDb', [
                                    'model' => $model,
                                    'count' => $count,
                                    'message' => $message,
                                    'database' => $database,
                                ]);
                    }
                }
                // $count = 1;
                //         $database = $yr;
                //         $message = "unable to truncate ".$tableName;
                //         return $this->render('changeDb', [
                //                     'model' => $model,
                //                     'count' => $count,
                //                     'message' => $message,
                //                     'database' => $database,
                //                 ]);
                /*$tableToBeDrop = array('entryitems','entries','ledgers','groups','logs','tags','entrytypes','settings');//droping table that will be crated from the database
				
                foreach ($tableToBeDrop as  $tableName) 
                {
                    $sql = "DROP TABLE ".$tableName;
                    $count = 3;
                    if (!mysqli_query($conn, $sql))
                    {
                        $count = 2;
                        $database = $yr;
                        $message = "unable to DROP ".$tableName;
                        return $this->render('changeDb', [
                                    'model' => $model,
                                    'count' => $count,
                                    'message' => $message,
                                    'database' => $database,
                                ]);
                    }
                }*/
				$count = 3;

                if($count == 3){
                    $database = $yr;
                    return $this->render('changeDb', [
                                    'model' => $model,
                                    'count' => $count,
                                    'message' => $message,
                                    'database' => $database,
                                ]);
                }
            }
        

        return $this->render('changeDb', [
                'model' => $model,
                'count' => $count,
                'message' => $message,
                'database' => $database,
            ]);
    }



    public function actionChecktable()
    {
        $tableSchema = Yii::$app->db->schema->getTableSchema('ledgers','settings');
        if ($tableSchema === null)
            {
               
            }
    }

    public function actionCustomersales()
    {
        $modelcus = Customer::find()->all(); //select all customer
        $customer = ArrayHelper::getColumn($modelcus,'customer_no'); //select customer_no row only

        $ledger = Ledgers::find()->where(['code' => $customer])->all();
        $ledger1 = Ledgers::find()->where(['code' => $customer, 'op_balance_dc' => "D"])->andWhere(['!=', "op_balance", 0])->all();

        //taking financial year
        $max = FinancialYear::find()
                ->where(['id' => FinancialYear::find()->max('id')])
                ->one(); 
        $date = date('Y-m-d');

         echo "<br />";
        $userbranch = UserBranch::findOne(['branch_id' => Yii::$app->user->identity->id]);//taking the user branch in order to assign to the sales branch
        $transaction = \Yii::$app->db->beginTransaction();

        $alreadyExist = Salesorder::find()->count();
        if($alreadyExist == 0)
        {
            try
                {

                    foreach ($ledger1 as $i => $cus) 
                    {
                        $thiscus = Customer::findOne(['customer_no' => $cus->code]);
                        $sales = new Salesorder();
                        //assingning salesorder id
                        $counter_order=Counter::findOne("sales_order");
                                    $counter_order->value = $counter_order->value+1;
                                    $sales->id = $counter_order->value;
        
                        $sales->branch_id = $userbranch->branch_id;
                        $sales->sales_order_updated_by = Yii::$app->user->identity->username;
                        $sales->sales_order_updated_on = date('Y-m-d H:i:s');
                        $sales->created_date = date('Y-m-d');
                        $sales->sales_order_update_ops = "CRT";
                        $sales->financial_year_id = $max->id;
                        $sales->sales_order_no = "OPEN".$date."_".$i;
                        $sales->sales_order_status = "FDL";
                        $sales->customer_id = $thiscus->id;
                        $sales->sales_order_net_total = $cus->op_balance;
                        $sales->sales_order_remarks = "opening balance";
                        if(($flag = ($sales->save(false) && $counter_order->save(false))))
                        {
                           $salesInvoice = new  Salesorderinvoice();
                           //assingning sales order invoice 
                           $counter_invoice=Counter::findOne("sales_invoice");
                                    $counter_invoice->value = $counter_invoice->value+1;
                                    $salesInvoice->id = $counter_invoice->value;
        
                           $salesInvoice->sales_order_id = $sales->id;
                           $salesInvoice->sales_order_invoice_amount = $sales->sales_order_net_total;
                           if(($flag = ($salesInvoice->save(false) && $counter_invoice->save(false)) )){
                                $salesPayment = new Salespayment();
                                $counter_pay=Counter::findOne("sales_payment");
                                    $counter_pay->value = $counter_pay->value+1;
                                    $salesPayment->id = $counter_pay->value;
                                    $salesPayment->sales_order_invoice_id = $salesInvoice->id;
                                    $salesPayment->sales_payment_mode = "CASH";
                                    $salesPayment->sales_payment_date = date('Y-m-d');
                                    $salesPayment->sales_payment_amt  = 0;
                                    $salesPayment->sales_payment_remarks = "Create the time of opening";
                                    if(!($flag = ($salesPayment->save(false) && $counter_pay->save(false)) )){
                                                        $transaction->rollBack();
                                                        echo "fail";
                                                        break;
                                                   }
                           }else{
                                $transaction->rollBack();
                                echo "fail";
                                break;
                           }
                        }else{
                                $transaction->rollBack();
                                echo "fail";
                                break;
                        }
                    }
        
                    if($flag){
                        $transaction->commit();
                        Yii::$app->getSession()->setFlash("success","Successfull saved!");
                         return $this->redirect('index.php?');
                    }
            }catch (Exception $e){
                    $transaction->rollBack();
                    echo "fail";
            }
        }else{
            Yii::$app->getSession()->setFlash("danger","Item already exist in the table so you can not run this function");
            return $this->redirect('index.php');
        }
    }

    public function actionStockToOpen()
    {
        $modelJoin = (new \Yii\db\Query())
                        ->select('s.*, w.branch_id')
                        ->from(['s'=> 'stock'])
                        ->join('join','warehouse w','w.id = s.warehouse_id');

        $branch = Branch::find()->all();
        $transaction = \Yii::$app->db->beginTransaction();

         $alreadyExist = StockReceipt::find()->count();
		 
        if($alreadyExist == 0)
        {
            try
            {
                    foreach ($branch as $key => $br) 
                    {
                        $querys = (new \Yii\db\Query())
                                ->select('u.*')
                                ->from(['u' => $modelJoin])
                                ->Where(['branch_id' => $br->id])
                                ->all();


                        $modelsStockReceipt = new StockReceipt();

                        $max = FinancialYear::find()
                                ->where(['id' => FinancialYear::find()->max('id')])
                                ->one();

                        $modelsStockReceipt->financial_year = $max->id;
                        $modelsStockReceipt->stock_receipt_updated_on = date('Y-m-d H:m:s');
                        $modelsStockReceipt->stock_receipt_update_ops = "ADD";
                        $modelsStockReceipt->stock_receipt_updated_by =Yii::$app->user->identity->username;
                        $modelsStockReceipt->stock_receipt_status = "FOP";
                        $modelsStockReceipt->branch_id = $br->id;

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
                        
                        if($flag = $modelsStockReceipt->save(false))
                         {
                           foreach ($querys as $stock) 
                            {
                                //echo $stock['id']." ";
                                
                                if($itemuom = Itemuom::findOne(['item_id'=>$stock['item_id'],'uom_id'=>$stock['uom_id']]))
                                    {
                                    $cost_price=$itemuom->item_cost_price;
                                    }
                                else
                                    {
                                    $cost_price=0;
                                    }//to store the cost price
                                $modelsReceivedItem = new ReceivedItem();
                                $modelsReceivedItem->stock_receipt_id = $modelsStockReceipt->id;
                                $modelsReceivedItem->item_id = $stock['item_id'];
                                $modelsReceivedItem->warehouse_id = $stock['warehouse_id'];
                                $modelsReceivedItem->def_item_uom = $stock['uom_id'];
                                $modelsReceivedItem->def_item_qty = $stock['quantity'];
                                $modelsReceivedItem->def_item_price = $cost_price;
                                if(!($flag = $modelsReceivedItem->save(false)))
                                {
                                    $transaction->rollBack();
									Yii::$app->getSession()->setFlash("error","error");
                                    return $this->redirect('index.php');
                                }
                            }
                         }   
                    }


                    if($flag){
                        $transaction->commit();
						Yii::$app->getSession()->setFlash("error","Successfull");
                        return $this->redirect('index.php');
                    }
            }catch (Exception $e){
                    $transaction->rollBack();
                    echo "fail";
            }
        }else{
            Yii::$app->getSession()->setFlash("error","Item already exist in the table so you can not run this function");
            return $this->redirect('index.php');
        }

    }


    /*public function actionStockToReceive()
    {

        $connection = new \yii\db\Connection([
            'dsn' => 'mysql:host=localhost;dbname=listest',
            'username' => 'root',
            'password' => '',
        ]);
        $connection->open();

        $command = $connection->createCommand('select st.*,w.branch_id FROM stock as st JOIN warehouse as w ON st.warehouse_id=w.id');
        $stock = $command->queryAll();

        $branch = Branch::find()->all();
        $transaction = \Yii::$app->db->beginTransaction();
        try
        {
            foreach ($branch as $b) {
            $modelsStockReceipt = new StockReceipt();
            $modelsStockReceipt->branch_id = $b->id;
            //$modelsStockReceipt->status = 'FOP';
            $modelsStockReceipt->stock_receipt_no = $b->branch_code.'OPENING';
            if(!($flag = $modelsStockReceipt->save(false))){
                $transaction->rollBack();
                        $stock = "Error";
                        return $this->render('check', [
                                'model' => $stock,
                            ]);

            }
                                    
            foreach ($stock as $s) {
                if($b->id == $s['branch_id']){
                    $modelsReceivedItem = new ReceivedItem();
                    $modelsReceivedItem->stock_receipt_id = $modelsStockReceipt->id;
                    $modelsReceivedItem->warehouse_id = $s['warehouse_id'];
                    $modelsReceivedItem->item_id = $s['item_id'];
                    $modelsReceivedItem->def_item_uom = $s['uom_id'];
                    $modelsReceivedItem->def_item_qty = $s['quantity'];
                    if(!($flag = $modelsReceivedItem->save(false))){
                        $transaction->rollBack();
                        $stock = "Error";
                        return $this->render('check', [
                                'model' => $stock,
                            ]);
                    }
                }
            }
            }
            if($flag){
                $transaction->commit();
            }
        }catch(Exception $e){
            Yii::$app->getSession()->setFlash('error', "Sorry! failed ");
            $transaction->roolback();
        }
        
        return $this->render('check', [
                'model' => $stock,
            ]);
    }
	*/
    public function actionCheck($id)
    {
        return $this->render('view', [
            'model' => $id,
        ]);
    }
}
