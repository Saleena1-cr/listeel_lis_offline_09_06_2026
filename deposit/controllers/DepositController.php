<?php

namespace app\modules\deposit\controllers;

use Yii;
use app\modules\deposit\models\Deposit;
use app\modules\deposit\models\DepositSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\expenditure\models\Entries;
use app\modules\expenditure\models\Entryitems;
use app\modules\expenditure\models\Entrytypes;
use app\modules\sales\models\Counterdailly;
use app\modules\expenditure\models\Ledgers;
use yii\filters\AccessControl;
use app\modules\setup\models\Groups;
use yii\helpers\Json;

/**
 * DepositController implements the CRUD actions for Deposit model.
 */
class DepositController extends Controller
{
    public function behaviors()
    {
        return [
		
			/*'access' => [
                'class' => AccessControl::className(),
                'only' => ['index', 'view','create', 'approve','cancel'],
                'rules' => [
					[
                        'actions' => ['index', 'view', 'approve','cancel','create'],
                        'allow' => true,
                        'roles' => ['admin'],
                    ],
                   
					
					/* [
                        'actions' => ['index','view'],
                        'allow' => true,
                        'roles' => ['@'],
                    ], */
                    
                //],
            //],
		
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Deposit models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new DepositSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Deposit model.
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
     * Creates a new Deposit model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
		
        $model = new Deposit();
		
        if ($model->load(Yii::$app->request->post())){
			
			$model->created_by = Yii::$app->user->id;
			$model->created_date = date('Y-m-d H:i:s');
			$model->status = "req";
			//////////get c ledger Start//////////
				$ledgerC = Ledgers::find()->where(['name'=>'Cash at Hand'])->one();
				$model->c_ledger_id = $ledgerC->id;
			//////////get c ledger End//////////
			
			//////////get d ledger Start//////////
			$group = Groups::find()->where(['name'=>'Bank'])->one();
			$ledgerD = Ledgers::find()->where(['group_id'=>$group->id,'code'=>"Bank"])->one();
			$model->d_ledger_id = $ledgerD->id;
			//////////get d ledger End//////////
			
			
			$ledg = Ledgers::findOne($model->c_ledger_id);
			////////////Check cash at hand balance START//////////////
			$ledgCredit = Entryitems::find()->where(['ledger_id'=>$model->c_ledger_id,'dc'=>'C'])->sum('amount');
			$ledgDebit = Entryitems::find()->where(['ledger_id'=>$model->c_ledger_id,'dc'=>'D'])->sum('amount');
			
			$ledgBal =($ledg->op_balance + $ledgDebit) -$ledgCredit;
			////////////Check cash at hand balance END//////////////
			
			if($ledg->name == "Cash at Hand" && $ledgBal < $model->amount){
				Yii::$app->getSession()->setFlash("error","Amount cannot be greater than balance in ".$ledg->name . " which is ".$ledgBal);
				return $this->render('create', [
							'model' => $model,
							]);
			}
			else if($this->actionCashamount() < $model->amount)
			{
				Yii::$app->getSession()->setFlash("error","Amount cannot be greater than balance in Daily ".$ledg->name . " which is ".$this->actionCashamount());
				return $this->render('create', [
							'model' => $model,
							]);
			}
			else
			{
						
				//------assingning value to the expenditure number if blank-----
				if($model->deposit_no == null || $model->deposit_no == "")
					{
						echo "deposit_no = null success"; echo "<br/>";
						$today=date('Y-m-d');
						$counter_order_no=Counterdailly::findOne("deposit_no");
						if($counter_order_no == null){
							
							$counter_order_no = new Counterdailly();
							$counter_order_no->field_name = 'deposit_no';
							$counter_order_no->day = date('Y-m-d');
						}
						if($counter_order_no->day==$today)
							{
								
							$counter_order_no->value = $counter_order_no->value+1;
							}
						else
							{
							$counter_order_no->value = 1;
							$counter_order_no->day = $today;
							}
						$model->deposit_no="DEP".date('dmy').$counter_order_no->value;
						$counter_order_no->save(false);
						
					}
				//----------end of assigning the value--------------------------
				
			if($model->validate()){
				$model->save();
				Yii::$app->getSession()->setFlash("success","Deposit successfully requested");
				return $this->redirect(['view', 'id' => $model->id]);
			}
			else
			{
				Yii::$app->getSession()->setFlash("error","Failed in validation.");
				return $this->render('create', [
							'model' => $model,
							]);
			}
		 } //bal check
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }
	
	public function actionApprove($id)
    {
        $model = $this->findModel($id);
		if($model->status == "app"){
			Yii::$app->getSession()->setFlash("error","Already approved");
			return $this->redirect(['index']);
		}
		else
		{
		$modelEntries = new Entries();
        $modelsEntryitemsDebit = new Entryitems();
        $modelsEntryitemsCredit = new Entryitems();
      
			
			$model->approved_by = Yii::$app->user->id;
			$model->approved_date = date('Y-m-d H:i:s');
			$model->status = "app";
			//////////get c ledger Start//////////
				$ledgerC = Ledgers::find()->where(['name'=>'Cash at Hand'])->one();
				$model->c_ledger_id = $ledgerC->id;
			//////////get c ledger End//////////
			
			//////////get d ledger Start//////////
			$group = Groups::find()->where(['name'=>'Bank'])->one();
			$ledgerD = Ledgers::find()->where(['group_id'=>$group->id,'code'=>"Bank"])->one();
			$model->d_ledger_id = $ledgerD->id;
			//////////get d ledger End//////////
				
			
			//-------acounting start here-------------------------
            $transaction = Yii::$app->db->beginTransaction();
			
            try
               {
                    if($model->validate())
                    {
					
                        if($flag = $model->save(false))
                        {
							
                            $name =  "Contra";
                            $entryType = Entrytypes::findOne(['label' => $name]);
                            $modelEntries->entrytype_id     = $entryType->id;
                            $modelEntries->date             = date('Y-m-d');
                            $modelEntries->dr_total         = $modelEntries->cr_total = $model->amount;
                            $modelEntries->narration        = $model->remark;
                            $modelEntries->reference        = $model->deposit_no;
                            $max = Entries::find()
                                    ->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
                                    ->one();
                            if($max != null) {
								
                                $modelEntries->number = $max->number + 1;
                            }else{
								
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
							
                            $transaction->commit();
							Yii::$app->getSession()->setFlash("success","Deposit successfully approved");
                            return $this->redirect(['view', 'id' => $model->id]);
                        }
                    }
					else{
					
                        $transaction->rollBack();
						 Yii::$app->getSession()->setFlash("error","Failed in validation.");
						return $this->render('create', [
							'model' => $model,
							]);
                       
                    }
                }
				catch(Exception $e){
					echo "catch "; echo "<br/>";
                    $transaction->rollBack();
                }
		 //-------acounting END here-------------------------
			
			
			
		}	
			
			
			/* $model->save();
            return $this->redirect(['view', 'id' => $model->id]); */
       
    }

    /**
     * Updates an existing Deposit model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
	 
	public function actionCancel($id)
    {
		
        $model = $this->findModel($id);
		$oldstatus = $model->status;
		
        $modelEntries = new Entries();
        $modelsEntryitemsDebit = new Entryitems();
        $modelsEntryitemsCredit = new Entryitems();

        $model->status = "can";
        $model->updated_by = Yii::$app->user->identity->username;
        $model->updated_date = date('Y-m-d H:m:s');
		if($oldstatus == "req"){
			
			$model->save(false);
		} else if($oldstatus == "app")
		{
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
                            $modelEntries->reference        = $model->deposit_no."_C";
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
							Yii::$app->getSession()->setFlash("success","Deposit successfully canceled");
                            $transaction->commit();
                            return $this->redirect(['index']);
                        }

                }catch(Exception $e){
                    $transaction->rollBack();
                }
            //-------acounting ends here-------------------------
		} //else if status == app	
        return $this->redirect(['index']);
   }
	 
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
		if($model->source_ledger_id !=NULL || $model->source_ledger_id !="")
				
				$model->choosepaymenttype = 0;
			else
				$model->choosepaymenttype = 1;
        if ($model->load(Yii::$app->request->post())){
			$model->updated_by = Yii::$app->user->id;
			$model->updated_date = date('Y-m-d H:i:s');
			$model->save();
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Deposit model.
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
     * Finds the Deposit model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Deposit the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Deposit::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
	
	public function actionCashamount() {
        $ledger=Ledgers:: find()->where(['name' => 'Cash at Hand'])->one();
		$date =date('Y-m-d');
		
		$debit=Entryitems::find()->where('ledger_id='.$ledger->id.' and dc="D" and reconciliation_date="'.$date.'"')->sum('amount');
		
		$credit=Entryitems::find()->where('ledger_id='.$ledger->id.' and dc="C" and reconciliation_date="'.$date.'"')->sum('amount');
		
		$bal = $debit - $credit;
        //echo Json::encode($bal);
		return $bal;
    }
}
