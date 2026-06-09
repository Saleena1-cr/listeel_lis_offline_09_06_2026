<?php

namespace app\modules\recovery\controllers;

use Yii;
use app\modules\recovery\models\Recovery;
use app\modules\recovery\models\RecoverySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;



use app\modules\setup\models\Customer;
use app\modules\sales\models\SalesOrder;
use app\modules\sales\models\SalesOrderInvoice;
use app\modules\sales\models\Salespayment;
use app\modules\sales\models\Counter;
use app\modules\sales\models\Counterupdate;
use app\modules\sales\models\Counterdailly;
use app\modules\purchase\models\Entries;
use app\modules\purchase\models\Entryitems;
use app\modules\purchase\models\Entrytypes;
use app\modules\setup\models\Ledgers;

/**
 * RecoveryController implements the CRUD actions for Recovery model.
 */
class RecoveryController extends Controller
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
     * Lists all Recovery models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new RecoverySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Recovery model.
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
     * Creates a new Recovery model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($id)
    {
        $model = new Recovery();

        $model->cr_id = $id;
        $model->selected_sales_order = " ";
        $model->status = "NEW";
        $model->updated_on = date('Y-m-d H:m:s');
        $model->updated_by = Yii::$app->user->identity->username;
        $modelSales = (new \Yii\db\Query())
                    ->select('s.id,s.sales_order_no,s.customer_id as customer,s.sales_order_status, i.id AS invoice_id, SUM(p.sales_payment_amt) AS Total_payment, s.sales_order_net_total AS Total_amount, (s.sales_order_net_total - SUM(p.sales_payment_amt)) AS Total_due')
                    ->from(['s' => 'sales_order'])
                    ->join('join','sales_order_invoice i','s.id = i.sales_order_id')
                    ->join('join','sales_payment p','i.id = p.sales_order_invoice_id')
                    ->filterWhere(['customer_id' => $model->cr_id])
                    ->andFilterWhere(['not like','sales_order_status',['or',"CAN","NEW"]])
                    ->groupBy(['i.id']);

        $query = (new \Yii\db\Query())
                    ->select('u.*')
                    ->from(['u' => $modelSales])
                    ->filterWhere(['>','Total_due',0])
                    ->orderBy('u.id')
                    ->all();
        $transaction = Yii::$app->db->beginTransaction();
        if ($model->load(Yii::$app->request->post())  )
        {
            try
            {
                $model->save(false);//to get id of this row
                //assingning varible of the recovery model;
                    if($model->receipt_no == null)
                            {
                                $today=date('Y-m-d');
                                $counter_order_no=Counterdailly::findOne("recovery_no");
                                if($counter_order_no->day==$today)
                                    {
                                    $counter_order_no->value = $counter_order_no->value+1;
                                    }
                                else
                                    {
                                    $counter_order_no->value = 1;
                                    $counter_order_no->day = $today;
                                    }
                                $model->receipt_no="RCN".date('dmy').$counter_order_no->value;
                                $counter_order_no->save(false);
                            }
                    
                //------------------------end of assingnig variable-----------------
                
                //-----------------accounting part--------------------------------------
                    $modelsEntries = new Entries();
                    $modelsEntryitemsCredit = new Entryitems();
                    $modelsEntryitemsDebit = new Entryitems();
                    if($model->payment_mode == "CASH")
                    {
                        $yo = "Cash";
                    }else
                    {
                        $yo = "Bank";
                    }
                    $customer = Customer::findOne(['id' => $model->cr_id]);
                    $name =  "Receipt";
                    $entryType = Entrytypes::findOne(['label' => $name]);
                    $creditLedger = Ledgers::FindOne(['code' => $customer->customer_no]);
                    $debitLedger = Ledgers::FindOne(['code' => $yo]);
                     //assinging model item dr
                    $model->dr_id = $debitLedger->id;
                    //----------entries creation---------------------------------------------------------------

                        $modelsEntries->entrytype_id     = $entryType->id;
                        $modelsEntries->date             = date('Y-m-d');
                        $modelsEntries->dr_total         = $modelsEntries->cr_total = $model->amount;
                        $modelsEntries->narration        = $model->remark;
                        $modelsEntries->reference        = $model->receipt_no;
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
                            $modelsEntryitemsCredit->entry_id     = $modelsEntries->id;
                            $modelsEntryitemsCredit->ledger_id    = $creditLedger->id;
                            $modelsEntryitemsCredit->amount       = $model->amount;
                            $modelsEntryitemsCredit->dc           = "C";
                            $modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');


                                $modelsEntryitemsDebit->entry_id     = $modelsEntries->id;
                                $modelsEntryitemsDebit->ledger_id    = $debitLedger->id;
                                $modelsEntryitemsDebit->amount       = $model->amount;
                                $modelsEntryitemsDebit->dc           = "D";
                                $modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
                            

                            if(!($flag = ($modelsEntryitemsDebit->save(false) && $modelsEntryitemsCredit->save(false))))
                            {
                                    Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit/Debit .');
                                    $transaction->rollBack();
                                    return $this->redirect(['view1', 'id' => $model->id]);
                            }
                        }else
                        {
                            Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
                                                 $transaction->rollBack();
                                                return $this->redirect(['view1', 'id' => $model->id]);
                        }
                    //-----------------------end of entries item----------------------------------------------
                //-----------------end of accounting------------------------------------

                //--------------------------submit------------------   
                    if(isset($_POST['submit']))
                    {//to run PHP script on submit
                            
                        if(!empty($_POST['check_list']))//check wheter the item the check box is selected
                        {
                            $given_amt = $model->amount; //amount to be share by different sales_order
                            // Loop to store and display values of individual checked checkbox.
                            $test = explode(',', $model->salected_id);// converting user selected order of sales_id into array
                            foreach($test as $selected)
                            {
                              
                              $sales = SalesOrder::findOne(['id' => $selected]);
                              $invoice = SalesOrderInvoice::findOne(['sales_order_id' => $sales->id]);
                              //creating the table for fro record
                            
                                foreach ($query as $i => $sale)
                                {
                                    if($sale['id'] == $sales->id && $sale['invoice_id'] == $invoice->id)
                                    {
                                        $salesPayment = new Salespayment();
                                        $counter_payment=Counter::findOne("sales_payment");
                                        $counter_payment->value = $counter_payment->value+1;
                                        $salesPayment->id = $counter_payment->value;
                                        $salesPayment->sales_order_invoice_id = $invoice->id;
                                        $salesPayment->sales_payment_mode = $model->payment_mode;
                                        $salesPayment->recovery_id = $model->id;
                                        $salesPayment->sales_payment_date = date('Y-m-d');
                                        $paid = $given_amt;
                                        if($paid <= 0){
                                            break;
                                        }
                                        $given_amt = $given_amt - $sale['Total_due'];
                                        if($given_amt > 0)
                                        {
                                            $salesPayment->sales_payment_amt = $sale['Total_due'];
                                            //$sales->sales_order_status = "FPD";
                                        }else
                                        {
                                            $salesPayment->sales_payment_amt = $paid;
                                        }
                                        $salesPayment->sales_payment_updated_by = Yii::$app->user->identity->username;
                                        $salesPayment->sales_payment_updated_on = date('Y-m-d H:m:s');
                                        $salesPayment->sales_payment_update_ops = "NEW";
                                        $salesPayment->sales_payment_remarks = "Enter through recovery ".$model->receipt_no;

                                        //storing the data in the model for future use
                                        $model->selected_sales_order =$model->selected_sales_order."\n"."sale_order_no:= ".$sale['sales_order_no']."    DUE:=".$sale['Total_due']." Paid_Amount:=".$salesPayment->sales_payment_amt;

                                        if(!($model->validate())){
                                             Yii::$app->getSession()->setFlash("error","Validation Error");
                                                $transaction->rollBack();
                                                return $this->render('create', [
                                                        'model' => $model,
                                                        'query' => $query,
                                                    ]);
                                        }
                                        
                                        
                                            if(!($flag = ($sales->save(false) && $salesPayment->save(false) && $counter_payment->save(false)) )){
                                                Yii::$app->getSession()->setFlash("error","Unable to save in Payment(#003)");
                                                $transaction->rollBack();
                                                return $this->render('create', [
                                                        'model' => $model,
                                                        'query' => $query,
                                                    ]);
                                            }else
                                            {
                                                break;
                                            }
                                        

                                    }
                                } 
                                    
                            }

                            if($flag){
                                //saving the sales order no which are selected
                                $modelsEntries->narration        = $modelsEntries->narration."\n".$model->selected_sales_order;
                                //$model->save(false) again to update the selected_sales_order
                                if($modelsEntries->save(false) && $model->save(false)){
                                        $transaction->commit();
                                        $customer = Customer::findOne(['id' => $model->cr_id]); 
    
                                        //$text="Reciept No. : ".$model->receipt_no."\nReceive with thanks from ".$customer->customer_name." a sum of Rs ".$model->amount." through ".$model->payment_mode." payment on account of due clearance.\nTeam\n LI AND SONS\nENTEPRISES";
                                        $text = "Receipt No. ".$model->receipt_no." Receive with thanks from ".$customer->customer_name." a sum of Rs. ".$model->amount." through ".$model->payment_mode." payment on account of due clearance. Thank You. - M/S L.I. & SONS ENTERPRISES";
                                        $template_id = '1507166807308569374';
                                        $model->sendSms($customer->customer_phone,urlencode($text), $template_id);
                                        return $this->redirect(['view', 'id' => $model->id]);
                                }else{
                                        Yii::$app->getSession()->setFlash('error','unable to save model.(#44444)');
                                        $transaction->rollBack();
                                        return $this->render('create', [
                                                 'model' => $model,
                                                'query' => $query,
                                            ]);
                                }
                            }else{
                                Yii::$app->getSession()->setFlash('error','flag error.(#55555)');
                                $transaction->rollBack();
                                return $this->render('create', [
                                                 'model' => $model,
                                                'query' => $query,
                                            ]);
                            }
                        }
                    }else
                    {
                        Yii::$app->getSession()->setFlash('error','error error.(#55555)');
                        $transaction->rollBack();
                             return $this->render('create', [
                                                 'model' => $model,
                                                'query' => $query,
                                            ]);
                    }
                //-------------end of submit----------------------------------------------
            }catch(Exception $e)
            {
                Yii::$app->getSession()->setFlash('error','unable to save.(#01)');
                $transaction->rollBack();
                return $this->render('create', [
                'model' => $model,
                'query' => $query,
                 ]);
            }
        } else {
            return $this->render('create', [
                'model' => $model,
                'query' => $query,
            ]);
        }
    }

    /**
     * Updates an existing Recovery model.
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
     * Deletes an existing Recovery model.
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
     * Finds the Recovery model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Recovery the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Recovery::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

//----------------------------------------------------------------------------------------------
    public function actionCustomer()
    {
        $model = new Customer();

        if ($model->load(Yii::$app->request->post())) {
            $cus = Customer::findOne(['id' => $model->customer_name]);
            return $this->redirect(['create', 'id' => $cus->id]);
        } else {
            return $this->renderAjax('customer', [
                'model' => $model,
            ]);
        }
    }

    public function actionCustomerdetail($id)
    {
        $itemuom = Customer::findOne(['id'=>$id]);
        echo Json::encode($itemuom);
    }

    public function actionCancel($id){
        $modelRecovery = $this->findModel($id);
        $modelRecovery->status = 'CAN';
        $modelRecovery->updated_by = Yii::$app->user->identity->username;
        $entries = Entries::find()->where(['reference' => $modelRecovery->receipt_no])->one();
        $payments = Salespayment::find()->where(['recovery_id' => $modelRecovery->id])->orderBy('id')->all();

        $transaction = Yii::$app->db->beginTransaction();
        try
        {
            if($flag =$modelRecovery->save(false))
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
                        $new_entries->number           =  1;
                    }else{
                          $new_entries->number           = $max->number + 1;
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
                    }else
                    {
                        $transaction->rollBack();
                        Yii::$app->getSession()->setFlash('error','Unable to cancel,(###)');
                        return $this->redirect(['index']);
                    } 

                    foreach($payments as $payment)
                    {
                        $payment->sales_payment_amt = 0;
                        $payment->sales_payment_update_ops = "CAN";
                        $payment->sales_payment_updated_on = date('Y-m-d');
                        $payment->sales_payment_updated_by = Yii::$app->user->identity->username;
                        $payment->sales_payment_remarks = "Cancelation of recovery no ".$modelRecovery->receipt_no;
                        if(!($flag= $payment->save(false)))
                        {
                            $transaction->rollBack();
                            Yii::$app->getSession()->setFlash('error','Unable to cancel,(***&&)');
                            return $this->redirect(['index']);
                        }
                    }  
            }else{
                $transaction->rollBack();
                Yii::$app->getSession()->setFlash('error','Unable to cancel,(***)');
                return $this->redirect(['index']);
            }
            if($flag){
                $transaction->commit();
                return $this->render('view',['id'=>$id, 'model'=>$modelRecovery]);
            }
        } catch(Exception $e){
                $transaction->rollBack();
                Yii::$app->getSession()->setFlash('error','Unable to cancel,(***)');
                return $this->redirect(['index']);
        }
    }


    //printing the memo----------------------------------------------
    public function actionPrint($id)
    {
        return $this->render('print', [
            'model' => $this->findModel($id),
        ]);
    }
}
