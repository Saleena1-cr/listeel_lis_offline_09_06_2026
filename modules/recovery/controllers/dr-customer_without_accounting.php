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

        $model->dr_id = $id;
        $modelSales = (new \Yii\db\Query())
                    ->select('s.id,s.sales_order_no,s.customer_id as customer,s.sales_order_status, i.id AS invoice_id, SUM(p.sales_payment_amt) AS Total_payment, s.sales_order_net_total AS Total_amount, (s.sales_order_net_total - SUM(p.sales_payment_amt)) AS Total_due')
                    ->from(['s' => 'sales_order'])
                    ->join('join','sales_order_invoice i','s.id = i.sales_order_id')
                    ->join('join','sales_payment p','i.id = p.sales_order_invoice_id')
                    ->filterWhere(['customer_id' => 1])
                    ->andFilterWhere(['not like','sales_order_status',['or',"CAN","NEW"]])
                    ->groupBy(['i.id']);

        $query = (new \Yii\db\Query())
                    ->select('u.*')
                    ->from(['u' => $modelSales])
                    ->filterWhere(['>','Total_due',0])
                    ->orderBy('u.id')
                    ->all();
        $transaction = Yii::$app->db->beginTransaction();
        if ($model->load(Yii::$app->request->post()) )
        {
            try
            {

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

                //--------------------------submit------------------   
                    if(isset($_POST['submit']))
                    {//to run PHP script on submit
                    
                        if(!empty($_POST['check_list']))
                        {
                            $given_amt = $model->amount; //amount to be share by different sales_order
                            // Loop to store and display values of individual checked checkbox.
                            foreach($_POST['check_list'] as $selected)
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
                                        $salesPayment->sales_payment_mode = "CASH";//$model->payment_mode;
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
                                        $model->selected_sales_order ="sale_order_no:= ".$sale['sales_order_no']."    DUE:=".$sale['Total_due']." Paid_Amount:=".$salesPayment->sales_payment_amt."\n";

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
                                if($model->save(false)){
                                         $transaction->commit();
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
}
