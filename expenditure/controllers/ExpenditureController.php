<?php

namespace app\modules\expenditure\controllers;

use Yii;
use app\modules\expenditure\models\Expenditure;
use app\modules\expenditure\models\ExpenditureSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

use app\modules\expenditure\models\Entries;
use app\modules\expenditure\models\Entryitems;
use app\modules\expenditure\models\Entrytypes;
use app\modules\expenditure\models\Groups;
use app\modules\expenditure\models\Ledgers;
use app\modules\sales\models\Counterdailly;
use app\modules\setup\models\Branch;

/**
 * ExpenditureController implements the CRUD actions for Expenditure model.
 */
class ExpenditureController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                    'reject' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Expenditure models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ExpenditureSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


    /**
     * Displays a single Expenditure model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    // $id is the id of expense_request from labour_charge database. When called from labour charge pending expenditures page, $id will be sent
    public function actionCreate($id=0,$type=null)
    {   
        if(!Yii::$app->user->can('Expenditure')) {
            Yii::$app->session->setFlash('danger', 'Expenditure Role not assigned to your account');
            return $this->redirect(['index']);
        }
        $model = new Expenditure();
        $modelEntries = new Entries();
        $modelsEntryitemsDebit = new Entryitems();
        $modelsEntryitemsCredit = new Entryitems();

        $model->status = "NEW";
        $model->updated_by = Yii::$app->user->identity->username;
        $model->updated_on = date('Y-m-d H:m:s');

        // if request if Fuel charge expenditure request
        if($id != 0 && $type == 'fuel') {
            if(Expenditure::find()->where(['fuel_charge_expense_request_id'=>$id])->exists()) {
                Yii::$app->session->setFlash('danger', 'Fuel Charge Expense already created!');
                return $this->redirect(['index']);
            }
            $fc_expense_request = Yii::$app->db2->createCommand("SELECT * FROM fuel_request WHERE id=".$id)->queryOne();
            $model->branch_id = 1; // assign to default brach khurai
            $model->d_ledger_id = '4275';
            $model->amount = $fc_expense_request['cash_grant'];
            $model->fuel_charge_expense_request_id = $id;
            $model->remark = "Vehicle fuel charge request";
        }

        // if request if labour charge expenditure request
        if($id != 0 && $type == 'labour') {
            if(Expenditure::find()->where(['labour_charge_expense_request_id'=>$id])->exists()) {
                Yii::$app->session->setFlash('danger', 'Labour Charge Expense already created!');
                return $this->redirect(['index']);
            }
            $lc_expense_request = Yii::$app->db3->createCommand("SELECT * FROM expense_request WHERE expense_request_id=".$id)->queryOne();
            if(!$lc_expense_request) {
                Yii::$app->session->setFlash('danger', 'Labour Charge Expense Request not found!');
                return $this->redirect(['index']);
            }
            $model->branch_id = $lc_expense_request['branch_id'];
            $model->d_ledger_id = '113';
            $model->amount = $lc_expense_request['total_amount'];
            $model->labour_charge_expense_request_id = $id;
        }
        if ($model->load(Yii::$app->request->post()))
        {
            //-------acounting start here-------------------------
            $transaction = Yii::$app->db->beginTransaction();
            echo "model load success"; echo "<br/>";
            try
               {
                   //echo "try success"; echo "<br/>";
                   //echo "expenditure_no=".$model->expenditure_no; echo "<br/>";
                   //echo "branch_id=".$model->branch_id; echo "<br/>";
                    if($model->validate())
                    {
                        echo "validate success"; echo "<br/>";
                        
                        //------assingning value to the expenditure number if blank-----
                        if($model->expenditure_no == null || $model->expenditure_no == "")
                            {
                                echo "expenditure_no = null success"; echo "<br/>";
                                $today=date('Y-m-d');
                                $counter_order_no=Counterdailly::findOne("expenditure_no");
                                if($counter_order_no == null){
                                    //echo "counter number =null success"; echo "<br/>";
                                    $counter_order_no = new Counterdailly();
                                    $counter_order_no->field_name = 'expenditure_no';
                                    $counter_order_no->day = date('Y-m-d');
                                }
                                if($counter_order_no->day==$today)
                                    {
                                        //echo "counter_order_no= today success"; echo "<br/>";
                                    $counter_order_no->value = $counter_order_no->value+1;
                                    }
                                else
                                    {
                                        //echo "else counter_order_no == today"; echo "<br/>";
                                    $counter_order_no->value = 1;
                                    $counter_order_no->day = $today;
                                    }
                                $model->expenditure_no="EXP".date('dmy').$counter_order_no->value;
                                $counter_order_no->save(false);
                                //echo "model save success"; echo "<br/>";
                            }
                        //----------end of assigning the value--------------------------
                        if($flag = $model->save(false))
                        {
                            //echo "model save success"; echo "<br/>";
                            $name =  "Payment";
                            $entryType = Entrytypes::findOne(['label' => $name]);
                            $modelEntries->entrytype_id     = $entryType->id;
                            $modelEntries->date             = date('Y-m-d');
                            $modelEntries->dr_total         = $modelEntries->cr_total = $model->amount;
                            $modelEntries->narration        = $model->remark;
                            $modelEntries->reference        = $model->expenditure_no;
                            $max = Entries::find()
                                    ->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
                                    ->one();
                            if($max != null) {
                                //echo "if max !=null success"; echo "<br/>";
                                $modelEntries->number = $max->number + 1;
                            }else{
                                //echo "else max == null"; echo "<br/>";
                                $modelEntries->number = 1;
                            }

                            if($flag = $modelEntries->save(false))
                            {
                                    $modelsEntryitemsCredit->entry_id     = $modelEntries->id;
                                    $modelsEntryitemsCredit->ledger_id    = $model->c_ledger_id;
                                    $modelsEntryitemsCredit->amount       = $model->amount;
                                    $modelsEntryitemsCredit->dc           = "C";
                                    $modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
                                    if($flag = $modelsEntryitemsCredit->save(false))
                                    {
                                        $modelsEntryitemsDebit->entry_id     = $modelEntries->id;
                                        $modelsEntryitemsDebit->ledger_id    = $model->d_ledger_id;
                                        $modelsEntryitemsDebit->amount       = $model->amount;
                                        $modelsEntryitemsDebit->dc           = "D";
                                        $modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
                                        if(!($flag = $modelsEntryitemsDebit->save(false)))
                                        {
                                             $transaction->rollBack();
                                             Yii::$app->getSession()->setFlash("error","Failed in saving the modelsEntryitemsDebit.");

                                        }
                                    }else
                                    {
                                        $transaction->rollBack();
                                        Yii::$app->getSession()->setFlash("error","Failed in saving the modelsEntryitemsCredit.");
                                    }
                            }else
                            {
                                $transaction->rollBack();
                                Yii::$app->getSession()->setFlash("error","Failed in saving the modelEntries.");
                            }
                        }else
                        {
                            $transaction->rollBack();
                            Yii::$app->getSession()->setFlash("error","Failed in saving the model.");
                        }

                        if($flag){

                            // if request if Fuel charge expenditure request
                            if($id != 0 && $type == 'fuel') {

                                $truck_id = $fc_expense_request['truck_id'];
                                $fuel_grant = $fc_expense_request['fuel_grant'];

                                $result_status = Yii::$app->db2->createCommand("
                                UPDATE fuel_request SET status='Approve' WHERE id=".$id.";
                                UPDATE truck SET fuel_quota = fuel_quota - ".$fuel_grant." WHERE id=".$truck_id
                                )->execute();

                                if (!$result_status) {
                                    $transaction->rollBack();
                                    Yii::$app->session->setFlash('danger', 'Fail to create Fuel request Expenditure!');
                                    return $this->redirect(['index']);
                                }
                            }
                            // if create request is labour charge expenditure request
                            if($id != 0 && $type == 'labour') {
                                Yii::$app->db3->createCommand("
                                    UPDATE expense_request SET record_status='2' WHERE expense_request_id=".$id.";
                                    UPDATE expenses_paid SET record_status='2' WHERE expense_request_id=".$id
                                )->execute();
                            }
                            Yii::$app->session->setFlash('success', 'Expenditure successfully created!');
                            //echo "transaction commit success"; echo "<br/>";
                            $transaction->commit();
                            return $this->redirect(['view', 'id' => $model->id]);
                        }
                    }else{
                        /* code for testing
                        echo "validation fail "; echo "<br/>";
                        echo "expenditure_no=".$model->expenditure_no; echo "<br/>";
                        echo "status=".$model->status; echo "<br/>";
                        echo "branch_id=".$model->branch_id; echo "<br/>";
                        echo "c_ledger_id=".$model->c_ledger_id; echo "<br/>";
                        echo "d_ledger_id=".$model->d_ledger_id; echo "<br/>";
                        echo "amount=".$model->amount; echo "<br/>";
                        echo "updated_by=".$model->updated_by; echo "<br/>";
                        echo "status=".$model->status; echo "<br/>";
                        echo "updated_on=".$model->updated_on; echo "<br/>";
                        
                        */
                        
                        
                        
                        $transaction->rollBack();
                        return $this->render('create', [
                            'model' => $model,
                            ]);
                        Yii::$app->getSession()->setFlash("error","Failed in validation.");
                    }
                }catch(Exception $e){
                    echo "catch "; echo "<br/>";
                    $transaction->rollBack();
                }
        } 
        else 
        {
            echo "model load fail"; echo "<br/>";
            return $this->render('create', [
                'model' => $model,
                'id' => $id,
                'type' => $type,
            ]);
        }
    }

    /**
     * Updates an existing Expenditure model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        if(!Yii::$app->user->can('Expenditure')) {
            Yii::$app->session->setFlash('danger', 'Expenditure Role not assigned to your account');
            return $this->redirect(['index']);
        }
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
     * Deletes an existing Expenditure model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->re();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Expenditure model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Expenditure the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Expenditure::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

   public function actionCancel($id)
   {
        $model = $this->findModel($id);
        $modelEntries = new Entries();
        $modelsEntryitemsDebit = new Entryitems();
        $modelsEntryitemsCredit = new Entryitems();

        $model->status = "CAN";
        $model->updated_by = Yii::$app->user->identity->username;
        $model->updated_on = date('Y-m-d H:m:s');

            //-------acounting start here-------------------------
                $transaction = \Yii::$app->db->beginTransaction();
                try
                {

                       if($flag = $model->save(false))
                        {
                            $name =  "Receipt";
                            $entryType = Entrytypes::findOne(['label' => $name]);
                            $modelEntries->entrytype_id     = $entryType->id;
                            $modelEntries->date             = date('Y-m-d');
                            $modelEntries->dr_total         = $modelEntries->cr_total = $model->amount;
                            $modelEntries->narration        = $model->remark;
                            $modelEntries->reference        = $model->expenditure_no."_C";
                            $max = Entries::find()
                                    ->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
                                    ->one();
                            if($max != null) {
                                $modelEntries->number           = $max->number + 1;
                            }else{
                                $modelEntries->number = 1;
                            }

                            if($modelEntries->validate() && $flag = $modelEntries->save(false))
                            {
                                    $modelsEntryitemsCredit->entry_id     = $modelEntries->id;
                                    $modelsEntryitemsCredit->ledger_id    = $model->d_ledger_id;//it is reverse because it is cancel operation
                                    $modelsEntryitemsCredit->amount       = $model->amount;
                                    $modelsEntryitemsCredit->dc           = "C";
                                    $modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
                                    if($flag = $modelsEntryitemsCredit->save(false))
                                    {
                                        $modelsEntryitemsDebit->entry_id     = $modelEntries->id;
                                        $modelsEntryitemsDebit->ledger_id    = $model->c_ledger_id;
                                        $modelsEntryitemsDebit->amount       = $model->amount;
                                        $modelsEntryitemsDebit->dc           = "D";
                                        $modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
                                        if(!($flag = $modelsEntryitemsDebit->save(false)))
                                        {
                                             $transaction->rollBack();
                                             Yii::$app->getSession()->setFlash("error","Failed in saving the modelsEntryitemsDebit.");

                                        }
                                    }else
                                    {
                                        $transaction->rollBack();
                                        Yii::$app->getSession()->setFlash("error","Failed in saving the modelsEntryitemsCredit.");
                                    }
                            }else
                            {
                                $transaction->rollBack();
                                Yii::$app->getSession()->setFlash("error","Failed in saving the modelEntries.");
                            }
                        }else
                        {
                            $transaction->rollBack();
                            Yii::$app->getSession()->setFlash("error","Failed in saving the model.");
                        }

                        if($flag){
                            // if labour charge expenditure (from request)
                            if($model->labour_charge_expense_request_id && $model->labour_charge_expense_request_id!=0) {
                                Yii::$app->db3->createCommand("
                                    UPDATE expense_request SET record_status='0' WHERE expense_request_id=".$model->labour_charge_expense_request_id.";
                                    UPDATE expenses_paid SET record_status='0' WHERE expense_request_id=".$model->labour_charge_expense_request_id
                                )->execute();
                            }
                            $transaction->commit();
                            Yii::$app->session->setFlash('success', 'Successfully cancelled!');
                            return $this->redirect(['index']);
                        }

                }catch(Exception $e){
                    $transaction->rollBack();
                }
            //-------acounting ends here-------------------------
        return $this->redirect(['index']);
   }


   //---------------------------------------------------------------------------------------

    //printing the memo----------------------------------------------
    public function actionPrint($id)
    {
        return $this->render('print', [
            'model' => $this->findModel($id),
        ]);
    }

    // list of pending labour charge expenditure requests
    public function actionLabourChargeRequests() {
        $exp_requests = Yii::$app->db3->createCommand("SELECT * FROM expense_request WHERE record_status='1'")->queryAll();

        return $this->render('labour-charge-requests', [
            'exp_requests' => $exp_requests
        ]);
    }

    // list of pending labour charge expenditure requests
    public function actionFuelChargeRequests() {
        $fuel_exp_requests = Yii::$app->db2->createCommand(" SELECT fr.id as fuel_request_id,fr.cash_grant,fr.created_date, t.registration_no as truck_no FROM fuel_request fr LEFT JOIN truck t on t.id = fr.truck_id WHERE fr.grant_type = 'cash' AND fr.status = 'Pending (Cash Request)' ")->queryAll();
    
        return $this->render('fuel-charge-requests', [
            'exp_requests' => $fuel_exp_requests
        ]);
    }

    // where $id is the expense_request_id from labour_charge database
    public function actionReject($id) {

        Yii::$app->db3->createCommand("
            UPDATE expense_request SET record_status='0' WHERE expense_request_id=".$id.";
            UPDATE expenses_paid SET record_status='0' WHERE expense_request_id=".$id
        )->execute();

        Yii::$app->session->setFlash('success', 'Expenditure request rejected!');

        return $this->redirect(Yii::$app->request->referrer);
    }

    // where $id is the expense_request_id from labour_charge database
    public function actionRejectFuelRequest($id) { 

        $fc_expense_request = Yii::$app->db2->createCommand("SELECT * FROM fuel_request WHERE id=".$id)->queryOne();

        if($fc_expense_request){
            $truck_id = $fc_expense_request['truck_id'];
            $driver_id = $fc_expense_request['driver_id'];
            $fuel_grant = $fc_expense_request['fuel_grant'];

            $result = Yii::$app->db2->createCommand("
            UPDATE fuel_request SET status='Reject' WHERE id=".$id.";
            UPDATE truck SET fuel_quota = fuel_quota + ".$fuel_grant." WHERE id=".$truck_id
            )->execute();
            if($result){

                Yii::$app->db2->createCommand()->insert('fuel_request_log', [
                        'fuel_request_id' => $id,
                        'driver_id' => $driver_id,
                        'truck_id' => $truck_id,
                        'fuel_grant' => $fuel_grant,
                        'created_by' => '1',
                        'status' => 'Reject',
                    ])->execute();
                Yii::$app->session->setFlash('success', 'Expenditure request rejected!');

                return $this->redirect(Yii::$app->request->referrer);
            }else{
                Yii::$app->session->setFlash('danger', 'Fail to reject expenditure!');

                return $this->redirect(Yii::$app->request->referrer);
            }
        }else{
            Yii::$app->session->setFlash('success', 'Fail to reject, Please try again later !');

                return $this->redirect(Yii::$app->request->referrer);
        }

        
    }
}
