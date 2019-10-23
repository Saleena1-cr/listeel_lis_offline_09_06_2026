<?php

namespace app\modules\purchase\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use yii\helpers\ArrayHelper;
use yii\filters\AccessControl;

use yii\web\Response;
use yii\widgets\ActiveForm;

use app\modules\purchase\models\PurchaseOrder;
use app\modules\purchase\models\PurchaseOrderSearch;
use app\modules\purchase\models\PurchaseOrderItem;
use app\modules\purchase\models\Model;
use app\modules\setup\models\Supplier;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;
use app\modules\setup\models\Itemuom;
use app\modules\purchase\models\PurchasePayment;
use app\modules\purchase\models\PurchaseOrderInvoice;
use app\modules\purchase\models\Status;
use app\modules\purchase\models\FinancialYear;
use app\modules\sales\models\Counterdailly;
use app\modules\purchase\models\Entries;
use app\modules\purchase\models\Entryitems;
use app\modules\purchase\models\Entrytypes;

use app\modules\setup\models\Ledgers;


/**
 * PurchaseOrderController implements the CRUD actions for PurchaseOrder model.
 */
class PurchaseOrderController extends Controller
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

    /*public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }*/



    //---__________________________________________________________________________________________________-----
    /**
     * Creates a new PurchasePayment model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */

    public function actionSubmit($id)
    {
        $model = $this->findModel($id);
        $modelsPurchaseOrderInvoice = new PurchaseOrderInvoice();
        $modelsEntries = new Entries();
        $modelsEntryitemsCredit     = new Entryitems();
        $modelsEntryitemsDebit      = new Entryitems();

        if($model->purchase_order_status != "SUB"){

                        $model->purchase_order_status = "SUB";
                        $modelsPurchaseOrderInvoice->purchase_order_id = $model->id;
                        $modelsPurchaseOrderInvoice->purchase_order_invoice_amount = $model->purchase_order_amount;

//-----------------------transaction----------------------------------------------------
                        $transaction = \Yii::$app->db->beginTransaction();
                    try {
                        if($flag = ($modelsPurchaseOrderInvoice->save(false) && $model->save(false))){
                                        $name =  "Journal";
                                        $entryType = Entrytypes::findOne(['label' => $name]);
                                        $modelsSupplier = Supplier::FindOne(['id' => $model->supplier_id]);
                                        $creditLedger = Ledgers::FindOne(['name' => $modelsSupplier->supplier_name]);
                                        $yo = "STCKRCV";
                                         $debitLedger = Ledgers::FindOne(['code' => $yo]);
//----------entries creation---------------------------------------------------------------

        $modelsEntries->entrytype_id     = $entryType->id;
        $modelsEntries->date             = date('Y-m-d');
        $modelsEntries->dr_total         = $modelsEntries->cr_total = $model->purchase_order_amount;
        $modelsEntries->narration        = $model->purchase_order_remarks;
        $modelsEntries->reference        = $model->purchase_order_no;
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
   if($flag = $modelsEntries->save(false)){
         $modelsEntryitemsCredit->entry_id     = $modelsEntries->id;
                                    $modelsEntryitemsCredit->ledger_id    = $creditLedger->id;
                                    $modelsEntryitemsCredit->amount       = $model->purchase_order_amount;
                                    $modelsEntryitemsCredit->dc           = "C";
                                    $modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
                            if($flag = $modelsEntryitemsCredit->save(false)){
                                    $modelsEntryitemsDebit->entry_id     = $modelsEntries->id;
                                    $modelsEntryitemsDebit->ledger_id    = $debitLedger->id;
                                    $modelsEntryitemsDebit->amount       = $model->purchase_order_amount;
                                    $modelsEntryitemsDebit->dc           = "D";
                                    $modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
                                        if(!($flag = $modelsEntryitemsDebit->save(false))){
                                             Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
                                                 $transaction->rollBack();
                                                return $this->redirect(['view1', 'id' => $model->id]);
                                        }
                                    }else{
                                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
                                                 $transaction->rollBack();
                                                return $this->redirect(['view1', 'id' => $model->id]);
                                    }
            }else{
                Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
                                                 $transaction->rollBack();
                                                return $this->redirect(['view1', 'id' => $model->id]);
            }
//-----------------------end of entries item----------------------------------------------
                                   //     $accflag = $modelsEntries->getCreateEntries($entryType->id,$model->purchase_order_amount,$model->purchase_order_remarks,$model->purchase_order_no,$creditLedger->id,$debitLedger->id);
            if($flag){
                    $transaction->commit();
                    return $this->redirect(['payment', 'id' => $model->id]);
                    }
    }else{
             Yii::$app->getSession()->setFlash('error', 'Sorry, faild in Submition.');
             $transaction->rollBack();
             return $this->redirect(['view1', 'id' => $model->id]);
         }

                }catch (Exception $e) {
                                         $transaction->rollBack();
                                        return $this->redirect(['view', 'id' => $model->id]);
                }
//----------------------end of transaction-------------------------------------
    }
}

//-------generate new payment_____________---------

 public function actionPayment($id)
    {
        $model = $this->findModel($id);
        $modelsPurchasePayment = new PurchasePayment();
        $modelsEntries = new Entries();
        $modelsEntryitemsCredit     = new Entryitems();
        $modelsEntryitemsDebit      = new Entryitems();

        $modelsPurchasePayment->financial_year_id = $model->financial_year_id;
        $modelsPurchasePayment->purchase_payment_updated_by=Yii::$app->user->identity->username;
        $modelsPurchasePayment->purchase_payment_date=date('Y-m-d H:m:s');
        $modelsPurchasePayment->purchase_payment_updated_on=date('Y-m-d H:m:s');
        $modelsPurchasePayment->purchase_payment_update_ops="PAY";

        $modelsPurchaseOrderInvoice = PurchaseOrderInvoice::findOne(['purchase_order_id' =>$model->id]);
        $modelsPurchasePayment->purchase_invoice_id = $modelsPurchaseOrderInvoice->id;

        if ($modelsPurchasePayment->load(Yii::$app->request->post())) {
            $model->purchase_order_balance_amt = $modelsPurchasePayment->purchase_payment_balance;

//transaction----------------------------------------------------------------
 $transaction = \Yii::$app->db->beginTransaction();
 try {
        if($flag = ($modelsPurchasePayment->save(false) && $model->save(false))){
                                        $name =  "Payment";
                                        $entryType = Entrytypes::findOne(['label' => $name]);
                                        $modelsSupplier = Supplier::FindOne(['id' => $model->supplier_id]);
                                        $debitLedger = Ledgers::FindOne(['name' => $modelsSupplier->supplier_name]);
                                        if($modelsPurchasePayment->purchase_payment_mode == "CASH"){
                                            $yo = "Cash";
                                        }else{
                                            $yo = "Bank";
                                        }
                                        $creditLedger = Ledgers::FindOne(['code' => $yo]);

                                        //$accflag = $modelsEntries->getCreateEntries($entryType->id,$modelsPurchasePayment->purchase_payment_amt,$modelsPurchasePayment->purchase_payment_remarks,$model->purchase_order_no,$creditLedger->id,$debitLedger->id);
//----------entries creation---------------------------------------------------------------

        $modelsEntries->entrytype_id     = $entryType->id;
        $modelsEntries->date             = date('Y-m-d');
        $modelsEntries->dr_total         = $modelsEntries->cr_total = $modelsPurchasePayment->purchase_payment_amt;
        $modelsEntries->narration        = $modelsPurchasePayment->purchase_payment_remarks;
        $modelsEntries->reference        = $model->purchase_order_no;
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
   if($flag = $modelsEntries->save(false)){
         $modelsEntryitemsCredit->entry_id     = $modelsEntries->id;
                                    $modelsEntryitemsCredit->ledger_id    = $creditLedger->id;
                                    $modelsEntryitemsCredit->amount       = $modelsPurchasePayment->purchase_payment_amt;
                                    $modelsEntryitemsCredit->dc           = "C";
                                    $modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
                            if($flag = $modelsEntryitemsCredit->save(false)){
                                    $modelsEntryitemsDebit->entry_id     = $modelsEntries->id;
                                    $modelsEntryitemsDebit->ledger_id    = $debitLedger->id;
                                    $modelsEntryitemsDebit->amount       = $modelsPurchasePayment->purchase_payment_amt;
                                    $modelsEntryitemsDebit->dc           = "D";
                                    $modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
                                        if(!($flag = $modelsEntryitemsDebit->save(false))){
                                             Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
                                                 $transaction->rollBack();
                                                return $this->redirect(['index']);
                                        }
                                    }else{
                                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
                                                 $transaction->rollBack();
                                                return $this->redirect(['index']);
                                    }
            }else{
                Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
                                                 $transaction->rollBack();
                                                return $this->redirect(['index']);
            }
//-----------------------end of entries item----------------------------------------------
            if($flag){
                     $transaction->commit();
                     return $this->redirect(['view2', 'id' => $model->id]);
                    }
    }
 }catch(Exception $e) {
        $transaction->rollBack();
        }
    }
//---------end of transaction--------------------------------------------------------
                else {
                return $this->render('payment', [
                'model' => $model,
                'modelsPurchasePayment' => $modelsPurchasePayment,
            ]);
        }
    }

  //------to cancel the transaction-------------------------
  public function actionCancel($id)
    {
         $model = $this->findModel($id);

         $model->purchase_order_updated_by = Yii::$app->user->identity->username;
         $model->purchase_order_status = "CAN";
         $model->purchase_order_updated_on = date('Y-m-d H:m:s');
         $model->purchase_order_balance_amt = $model->purchase_order_amount;
         $transaction = \Yii::$app->db->beginTransaction();
                    try {
                            if($flag = $model->save(false)){
                             $modelsInvoice = PurchaseOrderInvoice::findOne(['purchase_order_id' =>$model->id ]);
                             $Count = PurchasePayment::find()->where(['purchase_invoice_id' => $modelsInvoice->id])->count();
                             $modelsPayment = PurchasePayment::findAll(['purchase_invoice_id' => $modelsInvoice->id]);
                             $sum = 0.0;
                                if($Count > 0){
                                    foreach ($modelsPayment as $modelspayment) {
                                        //calculating the total sum
                                        $sum = $sum + $modelspayment->purchase_payment_amt;

                                        //Redo the payments
                                        $modelsEntries = new Entries();
                                        $modelsEntryitemsCredit     = new Entryitems();
                                        $modelsEntryitemsDebit      = new Entryitems();//because for each item we need a new one
                                        $name =  "Payment";
                                        $entryType = Entrytypes::findOne(['label' => $name]);
                                        $modelsSupplier = Supplier::FindOne(['id' => $model->supplier_id]);
                                        $creditLedger = Ledgers::FindOne(['name' => $modelsSupplier->supplier_name]);
                                        if($modelspayment->purchase_payment_mode == "CASH"){
                                            $yo = "Cash";
                                        }else{
                                            $yo = "Bank";
                                        }
                                        $debitLedger = Ledgers::FindOne(['code' => $yo]);

                                        $remark = "Cancellation of Purchase Order";

                                       // $accflag = $modelsEntries->getCreateEntries($entryType->id,$modelspayment->purchase_payment_amt,$remark,$model->purchase_order_no,$creditLedger->id,$debitLedger->id);
//----------entries creation---------------------------------------------------------------

        $modelsEntries->entrytype_id     = $entryType->id;
        $modelsEntries->date             = date('Y-m-d');
        $modelsEntries->dr_total         = $modelsEntries->cr_total = $modelspayment->purchase_payment_amt;
        $modelsEntries->narration        = $remark;
        $modelsEntries->reference        = $model->purchase_order_no;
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
   if($flag = $modelsEntries->save(false)){
         $modelsEntryitemsCredit->entry_id     = $modelsEntries->id;
                                    $modelsEntryitemsCredit->ledger_id    = $creditLedger->id;
                                    $modelsEntryitemsCredit->amount       = $modelspayment->purchase_payment_amt;
                                    $modelsEntryitemsCredit->dc           = "C";
                                    $modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
                            if($flag = $modelsEntryitemsCredit->save(false)){
                                    $modelsEntryitemsDebit->entry_id     = $modelsEntries->id;
                                    $modelsEntryitemsDebit->ledger_id    = $debitLedger->id;
                                    $modelsEntryitemsDebit->amount       = $modelspayment->purchase_payment_amt;
                                    $modelsEntryitemsDebit->dc           = "D";
                                    $modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
                                        if(!($flag = $modelsEntryitemsDebit->save(false))){
                                             Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
                                                 $transaction->rollBack();
                                                return $this->redirect(['index']);
                                        }
                                    }else{
                                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
                                                 $transaction->rollBack();
                                                return $this->redirect(['index']);
                                    }
            }else{
                Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
                                                 $transaction->rollBack();
                                                return $this->redirect(['index']);
            }
//-----------------------end of entries item----------------------------------------------

                                    }//end of for loop
                                }else{
                                    $sum = 0;
                                }


                                 $modelsPay = new PurchasePayment();
                                 $modelsPay->purchase_payment_mode = "RET";
                                 $modelsPay->financial_year_id = $model->financial_year_id;
                                 $modelsPay->purchase_payment_date = date('Y-m-d H:m:s');
                                 $modelsPay->purchase_payment_amt = 0 - $sum;
                                 $modelsPay ->purchase_invoice_id = $modelsInvoice->id;
                                 $modelsPay ->purchase_payment_balance = $model->purchase_order_amount;
                                $flagPay = $modelsPay->save(false);
//***********************Redo the purchase order
                                        $modelsEntries = new Entries();
                                        $modelsEntryitemsCredit     = new Entryitems();
                                        $modelsEntryitemsDebit      = new Entryitems();//because it is needed because new one is needed for save false
                                        $name =  "Journal";
                                        $entryType = Entrytypes::findOne(['label' => $name]);
                                        $modelsSupplier = Supplier::FindOne(['id' => $model->supplier_id]);
                                        $debitLedger = Ledgers::FindOne(['name' => $modelsSupplier->supplier_name]);
                                        $yo = "STCKRCV";
                                        $creditLedger = Ledgers::FindOne(['code' => $yo]);

                                        //$accflag = $modelsEntries->getCreateEntries($entryType->id,$model->purchase_order_amount,$model->purchase_order_remarks,$model->purchase_order_no,$creditLedger->id,$debitLedger->id);
 //----------entries creation---------------------------------------------------------------

        $modelsEntries->entrytype_id     = $entryType->id;
        $modelsEntries->date             = date('Y-m-d');
        $modelsEntries->dr_total         = $modelsEntries->cr_total = $model->purchase_order_amount;
        $modelsEntries->narration        = "cancellation of purchase order";
        $modelsEntries->reference        = $model->purchase_order_no;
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
   if($flag = $modelsEntries->save(false)){
         $modelsEntryitemsCredit->entry_id     = $modelsEntries->id;
                                    $modelsEntryitemsCredit->ledger_id    = $creditLedger->id;
                                    $modelsEntryitemsCredit->amount       = $model->purchase_order_amount;
                                    $modelsEntryitemsCredit->dc           = "C";
                                    $modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
                            if($flag = $modelsEntryitemsCredit->save(false)){
                                    $modelsEntryitemsDebit->entry_id     = $modelsEntries->id;
                                    $modelsEntryitemsDebit->ledger_id    = $debitLedger->id;
                                    $modelsEntryitemsDebit->amount       = $model->purchase_order_amount;
                                    $modelsEntryitemsDebit->dc           = "D";
                                    $modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
                                        if(!($flag = $modelsEntryitemsDebit->save(false))){
                                             Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
                                                 $transaction->rollBack();
                                                return $this->redirect(['index']);
                                        }
                                    }else{
                                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
                                                 $transaction->rollBack();
                                                return $this->redirect(['index']);
                                    }
            }else{
                Yii::$app->getSession()->setFlash('error', 'Sorry, faild in redo th purchae order account entry  .');
                                                 $transaction->rollBack();
                                                return $this->redirect(['index']);
            }
 //-----------------------end of entries item----------------------------------------------

//***********************end ******************************
                                        }if ($flag && $flagPay) {
                            $transaction->commit();
                        }
                           } catch (Exception $e) {
                           Yii::$app->getSession()->setFlash('error', 'Sorry, Cancellation can\'t be done .');
                           $transaction->rollBack();
                    }


         return $this->redirect('index.php?r=purchase%2Fpurchase-order');
    }

       /**
     * Save PurchaseOrder model and generate Invoice.
     * @param integer $id
     * @return mixed
     */
    public function actionBack($id)
    {

         return $this->redirect('index.php?r=purchase%2Fpurchase-order');
    }
    //-------------------------------------------------------------------------------------


    /**
     * Lists all PurchaseOrder models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new PurchaseOrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single PurchaseOrder model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
       if($model->purchase_order_status == "NEW"){
            return $this->render('viewNoInvoice', [
            'model' => $this->findModel($id),
            ]);
        }
        else{
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
      }
    }

//--------view to call after create/update
     public function actionView1($id)
    {
        return $this->render('view1', [
            'model' => $this->findModel($id),
        ]);
    }


//---------------view to call payment
     public function actionViewpayment($id)
    {
        return $this->render('viewpayment', [
            'modelsPurchasePayment' => $this->findModel($id),
        ]);
    }

//---------------view to call after submission is done
    public function actionView2($id)
    {
        return $this->render('view2', [
            'model' => $this->findModel($id),
        ]);
    }

//________-------------------view if no invoice is generated
public function actionViewNoInvoice($id)
    {
        return $this->render('viewNoInvoice', [
            'model' => $this->findModel($id),
        ]);
    }

//----------------------------------------------------------------------------
    /**
     * Creates a new PurchaseOrder model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
      public function actionCreate()
    {
        $model = new PurchaseOrder();
        $modelsPurchaseOrderItem = [new PurchaseOrderItem];

        //taking highest id value of finalcial year
        $max = FinancialYear::find()
                ->where(['id' => FinancialYear::find()->max('id')])
                ->one();
        // assingning value to the variable of purchase order
        $model->financial_year_id = $max->id;
        $model->purchase_order_status = "NEW";
        $model->purchase_order_date = date('Y-m-d H:m:s');
        $model->purchase_order_updated_on = date('Y-m-d H:m:s');
        $model->purchase_order_update_ops = "ADD";
        $model->purchase_order_updated_by = Yii::$app->user->identity->username;

        if ($model->load(Yii::$app->request->post())) {
                $modelsPurchaseOrderItem = Model::createMultiple(PurchaseOrderItem::classname());
                Model::loadMultiple($modelsPurchaseOrderItem, Yii::$app->request->post());

                 // validate all models
                $valid = $model->validate();
                $valid = Model::validateMultiple($modelsPurchaseOrderItem) && $valid;


                if ($valid) {
                    $transaction = \Yii::$app->db->beginTransaction();
                    try {
                        //assinging the purchase order number
                            if($model->purchase_order_no == null)
                            {
                                $today=date('Y-m-d');
                                $counter_order_no=Counterdailly::findOne("purchase_order_no");
                                if($counter_order_no->day==$today)
                                    {
                                    $counter_order_no->value = $counter_order_no->value+1;
                                    }
                                else
                                    {
                                    $counter_order_no->value = 1;
                                    $counter_order_no->day = $today;
                                    }
                                $model->purchase_order_no="POR".date('dmy').$counter_order_no->value;
                                $counter_order_no->save(false);
                            }

                        if ($flag = ($model->save(false))) {
                            foreach ($modelsPurchaseOrderItem as $modelPurchaseOrderItem) {
                                $modelPurchaseOrderItem->purchase_order_id = $model->id;
                                if($modelPurchaseOrderItem->purchase_order_item_rate == NULL || $modelPurchaseOrderItem->purchase_order_item_rate == "")
                                    {
                                        $default=Itemuom::findOne(['item_id'=>$modelPurchaseOrderItem->item_id,'uom_id'=>$modelPurchaseOrderItem->purchase_order_item_uom]);
                                        $modelPurchaseOrderItem->purchase_order_item_rate = $default->item_cost_price;
                                    }


                                if (! ($flag = $modelPurchaseOrderItem->save(false))) {

                                    $transaction->rollBack();
                                    break;
                                }
                            }
                          }
                        if ($flag) {
                            $transaction->commit();
                            return $this->redirect(['view1', 'id' => $model->id]);
                        }
                        } catch (Exception $e) {
                           $transaction->rollBack();
                    }
                }
                else {
                return $this->render('create', [
                    'model' => $model,
                    'modelsPurchaseOrderItem' =>  $modelsPurchaseOrderItem            ]);
            }

            }
             else {
                return $this->render('create', [
                    'model' => $model,
                    'modelsPurchaseOrderItem' => (empty($modelsPurchaseOrderItem)) ? [new PurchaseOrderItem] : $modelsPurchaseOrderItem            ]);
            }
    }


    /**
     * Updates an existing PurchaseOrder model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $modelsPurchaseOrderItem  = $model->purchaseOrderItems;


      // assingning value to the variable of purchase order
        $model->purchase_order_update_ops = "UPD";
        $model->purchase_order_updated_on = date('Y-m-d H:m:s');
        $model->purchase_order_updated_by = Yii::$app->user->identity->username;




        if ($model->load(Yii::$app->request->post())) {

            $oldIDs = ArrayHelper::map($modelsPurchaseOrderItem , 'id', 'id');
            $modelsPurchaseOrderItem  = Model::createMultiple(PurchaseOrderItem ::classname(), $modelsPurchaseOrderItem );
            Model::loadMultiple($modelsPurchaseOrderItem , Yii::$app->request->post());
            $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($modelsPurchaseOrderItem , 'id', 'id')));



            // validate all models
            $valid = $model->validate();
            $valid = Model::validateMultiple($modelsPurchaseOrderItem ) && $valid;

            if ($valid) {
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                    if ($flag = $model->save(false)) {
                        if (! empty($deletedIDs)) {
                            PurchaseOrderItem::deleteAll(['id' => $deletedIDs]);
                        }
                        foreach ($modelsPurchaseOrderItem  as $modelPurchaseOrderItem ) {
                        $modelPurchaseOrderItem ->purchase_order_id = $model->id;

                         if($modelPurchaseOrderItem->purchase_order_item_rate == NULL || $modelPurchaseOrderItem->purchase_order_item_rate == "")
                                {
                                   $count = PurchaseOrderItem::find()->where(['id' => $modelPurchaseOrderItem->id])->count();
                                   if($count>0){
                                                $value = PurchaseOrderItem::findOne(['id' => $modelPurchaseOrderItem->id]);
                                                if($value->id != NULL || $value->id != "")
                                                {
                                                     $modelPurchaseOrderItem->purchase_order_item_rate = $value->purchase_order_item_rate;
                                                }

                                   }else{
                                       $default=Itemuom::findOne(['item_id'=>$modelPurchaseOrderItem->item_id,'uom_id'=>$modelPurchaseOrderItem->purchase_order_item_uom]);
                                       $modelPurchaseOrderItem->purchase_order_item_rate = $default->item_cost_price;
                                   }

                                }

                          if (! ($flag = $modelPurchaseOrderItem ->save(false))) {
                                $transaction->rollBack();
                                break;
                            }
                        }
                    }
                    if ($flag) {

                        $transaction->commit();
                        return $this->redirect(['view1', 'id' => $model->id]);
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                }
            }else
                {
                     return $this->render('update', [
                                         'model' => $model,
                                        'modelsPurchaseOrderItem' =>  $modelsPurchaseOrderItem ]);
                }
        }
        else{
            return $this->render('update', [
            'model' => $model,
            'modelsPurchaseOrderItem' => (empty($modelsPurchaseOrderItem )) ? [new PurchaseOrderItem ] : $modelsPurchaseOrderItem
        ]);}

    }

    /**
     * Deletes an existing PurchaseOrder model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if($model->purchase_order_status == "NEW"){
            $this->findModel($id)->delete();
            return $this->redirect(['index']);
        }else{
            $message = "You can't delete this item.";
            echo "<script type='text/javascript'>alert('$message');</script>";
            return $this->redirect(['index']);
        }
    }

    /**
     * Finds the PurchaseOrder model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return PurchaseOrder the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = PurchaseOrder::findOne($id)) !== null) {
            return $model;
        } else if (($modelsPurchasePayment = PurchasePayment::findOne($id)) !== null) {
                  return $modelsPurchasePayment;
        } else{
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }


    //_________________________________________________________


    public function actionGetitemdetail($item_id,$uom_id)
    {
    // function to find the Item details on select an item in sales order
    if($uom_id==0 || $uom_id=="0")
        {
        $item = Item::findOne(['id'=>$item_id]);
        $uom_id=$item->item_def_uom;
        $itemuom = Itemuom::findOne(['item_id'=>$item_id,'uom_id'=>$uom_id]);
        echo Json::encode($itemuom);
        }
    else
        {
        $itemuom = Itemuom::findOne(['item_id'=>$item_id,'uom_id'=>$uom_id]);
        //$itemuom = Item::find(['id'=>$item_id,'uom_id'=>$item->item_def_uom])->joinWith('itemUoms');
        echo Json::encode($itemuom);
        }
    }

   public function actionChangeuom($item_id,$uom_id)
    {
    // function to find the Item details on select an item in purchase order
        $item = Item::findOne($item_id);
        echo Json::encode($item);
    }

     public function actionUomlist($id)
    {

        /*$items = new Itemuom;   // varaible of itemuom
        $countItem = new Itemuom;
        $countItem = Itemuom::find()->where(['item_id' => $id])->count();
        $items = Itemuom::find()->where(['item_id' => $id])->all();
        if($countItem > 0)
            {
                foreach($items as $item )
                        {
                            $d_uom = Uom::findOne($item->uom_id);
                            echo '<option value="'.$d_uom->id.'">'.$d_uom->uom_code.'</option>';
                        }
            }

        {*/
                             $ITEM = new Item; // varaible of item
                             $ITEM = Item::findOne($id);
                             $d_uom = Uom::findOne($ITEM->item_def_uom);
                              echo '<option value="'.$d_uom->id.'">'.$d_uom->uom_code.'</option>';

        //}
    }

    public function actionItemlist($id)
    {

          $_SESSION['k']= $id;
    }

     public function actionBackup()
    {
        $dumper = \Yii::$app->dumper;
        echo $dumper->getDump();
        return $this->redirect('index.php?r');
        /*$bk_file = "G:\backup\\".'lis-'.date('YmdHis').'.sql';
        // or die("can't open file");
       if($fh = fopen($bk_file, 'w+')){
        fwrite($fh, $dumper->getDump(FALSE));
        fclose($fh);
         Yii::$app->getSession()->setFlash("success","Back Up successfully");
        }else{
            Yii::$app->getSession()->setFlash("error","Un-successful");
        }
                   return $this->redirect(['index']);*/
    }


}
