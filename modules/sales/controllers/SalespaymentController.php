<?php

namespace app\modules\sales\controllers;

use Yii;
use app\modules\sales\models\Salespayment;
use app\modules\sales\models\Counter;
use app\modules\sales\models\Customer;
use app\modules\sales\models\Salesorderinvoice;
use app\modules\sales\models\Salesorder;
use app\modules\sales\models\SalespaymentSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

use app\modules\sales\models\Entries;
use app\modules\sales\models\Entryitems;
use app\modules\sales\models\Entrytypes;
use app\modules\setup\models\Ledgers;


/**
 * SalespaymentController implements the CRUD actions for Salespayment model.
 */
class SalespaymentController extends Controller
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
     * Lists all Salespayment models.
     * @return mixed
     */
//view for a single sales order
    public function actionIndex($id)
    {
        $searchModel = new SalespaymentSearch(['sales_order_invoice_id'=>$id]);
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


    /**
     * Displays a single Salespayment model.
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
     * Creates a new Salespayment model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($id)
    {
    	$counter_payment = new Counter();
        $model = new Salespayment();
        $model->sales_order_invoice_id=$id;
		$salesorderinvoice = Salesorderinvoice::findOne($id);
		$salesorder = Salesorder::findOne($salesorderinvoice->sales_order_id);

        if ($model->load(Yii::$app->request->post())) {
        	//need to add transaction and counter update............
			//echo "<pre>";print_r($model);die();
    	    $counter_payment = Counter::findOne("sales_payment");
			$counter_payment->value = $counter_payment->value + 1;
            
			$model->id = $counter_payment->value;
			$model->sales_payment_date = date('Y-m-d');
			$model->sales_payment_updated_by = Yii::$app->user->identity->username;
			$model->sales_payment_updated_on = date("Y-m-d H:i:s");
			$model->sales_payment_update_ops = "INS";
			
        	$valid = $model->validate();

            if ($valid) {
            	$transaction = \Yii::$app->db->beginTransaction();
				$model->id = $counter_payment->value;
                try {
                	$model->save(false);
					$counter_payment->save(false);
					$transaction->commit();
		                //for accouting...
		                if($model->sales_payment_mode == "CASH")
		                	{
		                	$cash_ledger = Ledgers::FindOne(['code' => 'Cash']);
		                	}
		                else
		                	{
		                	$cash_ledger = Ledgers::FindOne(['code' => 'Bank']);
		                	}
		                $entry_type = Entrytypes::FindOne(['label' => 'receipt']);
                        $remark = $model->sales_payment_remarks;
                        $customer = Customer::findOne($salesorder->customer_id);
                        $customer_ledger = Ledgers::findOne(['name'=>$customer->customer_name]);
                        $payment_entries = new Entries();
                        $payment_entries->getCreateEntries($entry_type->id,$model->sales_payment_amt,$remark,$salesorder->sales_order_no,$customer_ledger->id,$cash_ledger->id);
                        
    
                        //$text="Salesorder No.: ".$salesorder->sales_order_no."\nReceive with thanks from ".$customer->customer_name." a sum of Rs ".$model->sales_payment_amt." through ".$model->sales_payment_mode." payment.\nTeam\n LI AND SONS\nENTEPRISES";

                        $text = "Dear ".$customer->customer_name.", we have received a sum of Rs. ".$model->sales_payment_amt." via ".$model->sales_payment_mode." payment for sales order no. ".$salesorder->sales_order_no.". Thank You. - L. I. AND SONS ENTERPRISES";
                        $template_id = '1507165995538472533';
                        $model->sendSms($customer->customer_phone,urlencode($text),$template_id);
					
					return $this->redirect(['salesorder/view', 'id' => $salesorderinvoice->sales_order_id]);
				}
				catch (Exception $e) {
                    $transaction->rollBack();
					return $this->redirect(['salespayment/create', 'model' => $model]);
                }
			}
            
        }
        else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Salespayment model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['salesorder/view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Salespayment model.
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
     * Finds the Salespayment model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Salespayment the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Salespayment::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
