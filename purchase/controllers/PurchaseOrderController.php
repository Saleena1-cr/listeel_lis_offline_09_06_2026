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
use app\modules\sales\models\Itemtax;
use app\modules\sales\models\Itemtype;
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
use app\modules\stock\models\StockReceipt;
use app\modules\stock\models\Stock;

use app\modules\setup\models\Ledgers;
use kartik\mpdf\Pdf;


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
		$modelsEntriesTax = new Entries();
        $modelsEntryitemsCredit_1     = new Entryitems();
        $modelsEntryitemsCredit_2     = new Entryitems();
		$modelsEntryitemsCredit_3     = new Entryitems();
		$modelsEntryitemsCredit_4     = new Entryitems();
		$modelsEntryitemsCredit_5     = new Entryitems();
		$modelsEntryitemsCredit_6     = new Entryitems();
		$modelsEntryitemsCredit_7     = new Entryitems();
        $modelsEntryitemsDebit      = new Entryitems();

        if($model->purchase_order_status != "SUB")
		{

			$model->purchase_order_status = "SUB";
			$modelsPurchaseOrderInvoice->purchase_order_id = $model->id;
			$modelsPurchaseOrderInvoice->purchase_order_invoice_amount = $model->purchase_order_amount;
			$taxType = $model->tax_type;
			$taxAmounts = PurchaseOrderItem::find()->where([ 'purchase_order_id' => $model->id ])->all();
			

			//-----------------------transaction----------------------------------------------------
            $transaction = \Yii::$app->db->beginTransaction();
			try 
			{
				if($flag = ($modelsPurchaseOrderInvoice->save(false) && $model->save(false)))
				{
					//$taxAmounts = PurchaseOrderItem::find()->where([ 'purchase_order_id' => $model->id ])->all();
					$totalTax = 0;
					$amount = 0;
					foreach ( $taxAmounts as $taxAmount ) 
					{	
						$amount = $taxAmount->tax_rate * $taxAmount->purchase_order_item_qty;
						$totalTax = $totalTax + $amount;
					}
					$name = "Journal";
					$entryType = Entrytypes::findOne(['label' => $name]);
					$modelsSupplier = Supplier::FindOne(['id' => $model->supplier_id]);
					$creditLedger_1 = Ledgers::FindOne(['code' => $modelsSupplier->supplier_code]);
					
					//echo $modelsSupplier->supplier_code; die();
					
					$trasnsport = "TRANS";                                        
					$creditLedger_2 = Ledgers::FindOne(['code' => $trasnsport]);
					$yo = "STCKRCV";
					$debitLedger = Ledgers::FindOne(['code' => $yo]);
					//----------entries creation---------------------------------------------------------------

					$modelsEntries->entrytype_id     = $entryType->id;
					$modelsEntries->date             = date('Y-m-d');
					$modelsEntries->dr_total     = $model->getCostamount();
					$modelsEntries->cr_total 	= $model->getCostamount();
					$modelsEntries->narration        = $model->purchase_order_remarks;
					$modelsEntries->reference        = $model->purchase_order_no;
					
					//------------------------
					$max = Entries::find()
						->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
						->one();
					if($max == null)
					{
						 $modelsEntries->number = 1;
					} else {
						$modelsEntries->number = $max->number + 1;
					}

				//---------------------------------end of entries--------------
				//-------------------------------entries item----------------
					if($flag = $modelsEntries->save(false))
					{
						
						//----------Tax entries creation---------------------------------------------------------------

						$modelsEntriesTax->entrytype_id     = $entryType->id;
						$modelsEntriesTax->date             = date('Y-m-d');
						$modelsEntriesTax->dr_total     = $totalTax;
						$modelsEntriesTax->cr_total 	= $totalTax;
						$modelsEntriesTax->narration        = $model->purchase_order_remarks;
						$modelsEntriesTax->reference        = $model->purchase_order_no;
						
						//------------------------
						$max = Entries::find()
							->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
							->one();
						if($max == null)
						{
							 $modelsEntriesTax->number = 1;
						} else {
							$modelsEntriesTax->number = $max->number + 1;
						}
						//echo "<pre>"; print_r($creditLedger_1); die();
						$CostPrice = $model->getCostamount();
						$modelsEntryitemsCredit_1->entry_id     = $modelsEntries->id;
						$modelsEntryitemsCredit_1->ledger_id    = $creditLedger_1->id;
						$modelsEntryitemsCredit_1->amount       = $model->purchase_order_amount;
						$modelsEntryitemsCredit_1->dc           = "C";
						$modelsEntryitemsCredit_1->reconciliation_date = date('Y-m-d');
						
						$modelsEntryitemsCredit_2->entry_id     = $modelsEntries->id;
						$modelsEntryitemsCredit_2->ledger_id    = $creditLedger_2->id;
						$modelsEntryitemsCredit_2->amount       = ( $CostPrice - $model->purchase_order_amount );
						$modelsEntryitemsCredit_2->dc           = "C";
						$modelsEntryitemsCredit_2->reconciliation_date = date('Y-m-d');
						
						if($flag = ($modelsEntriesTax->save(false) && $modelsEntryitemsCredit_1->save(false) && $modelsEntryitemsCredit_2->save(false) ))
						{
								
							$modelsEntryitemsDebit->entry_id   = $modelsEntries->id;
							$modelsEntryitemsDebit->ledger_id  = $debitLedger->id;
							$modelsEntryitemsDebit->amount     = $CostPrice;
//							$modelsEntryitemsDebit->amount     = $CostPrice - $totalTax;
							$modelsEntryitemsDebit->dc         = "D";
							$modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
//JMS
							// tax part
							if ( $taxType == 1 ) 
							{
								// tax type == IIGST
								$creditLedger_3 = Ledgers::FindOne(['code' => 'IIGST']);
								$modelsEntryitemsCredit_3->entry_id     = $modelsEntriesTax->id;
								$modelsEntryitemsCredit_3->ledger_id    = $creditLedger_3->id;
								$modelsEntryitemsCredit_3->amount       = $totalTax;
								$modelsEntryitemsCredit_3->dc           = "C";
								$modelsEntryitemsCredit_3->reconciliation_date = date('Y-m-d');

								$flag2 = true;
								
								// tax type == OCGST or OSGST
								$creditLedger_5 = Ledgers::FindOne(['code' => 'OCGST']);
								$creditLedger_6 = Ledgers::FindOne(['code' => 'OSGST']);
								
								$modelsEntryitemsCredit_5->entry_id     = $modelsEntriesTax->id;
								$modelsEntryitemsCredit_5->ledger_id    = $creditLedger_5->id;
								$modelsEntryitemsCredit_5->amount       = $totalTax / 2;
								$modelsEntryitemsCredit_5->dc           = "D";
								$modelsEntryitemsCredit_5->reconciliation_date = date('Y-m-d');
								
								$modelsEntryitemsCredit_6->entry_id     = $modelsEntriesTax->id;
								$modelsEntryitemsCredit_6->ledger_id    = $creditLedger_6->id;
								$modelsEntryitemsCredit_6->amount       = $totalTax / 2;
								$modelsEntryitemsCredit_6->dc           = "D";
								$modelsEntryitemsCredit_6->reconciliation_date = date('Y-m-d');
								
								
							} else 
							{
								// tax type == ICGST or ISGST
								$creditLedger_3 = Ledgers::FindOne(['code' => 'ICGST']);
								$creditLedger_4 = Ledgers::FindOne(['code' => 'ISGST']);
								
								$modelsEntryitemsCredit_3->entry_id     = $modelsEntriesTax->id;
								$modelsEntryitemsCredit_3->ledger_id    = $creditLedger_3->id;
								$modelsEntryitemsCredit_3->amount       = $totalTax / 2;
								$modelsEntryitemsCredit_3->dc           = "C";
								$modelsEntryitemsCredit_3->reconciliation_date = date('Y-m-d');
								
								$modelsEntryitemsCredit_4->entry_id     = $modelsEntriesTax->id;
								$modelsEntryitemsCredit_4->ledger_id    = $creditLedger_4->id;
								$modelsEntryitemsCredit_4->amount       = $totalTax / 2;
								$modelsEntryitemsCredit_4->dc           = "C";
								$modelsEntryitemsCredit_4->reconciliation_date = date('Y-m-d');
								
								$flag2 = $modelsEntryitemsCredit_4->save(false);

								// tax type == OCGST or OSGST
								$creditLedger_5 = Ledgers::FindOne(['code' => 'OCGST']);
								$creditLedger_6 = Ledgers::FindOne(['code' => 'OSGST']);
								
								$modelsEntryitemsCredit_5->entry_id     = $modelsEntriesTax->id;
								$modelsEntryitemsCredit_5->ledger_id    = $creditLedger_5->id;
								$modelsEntryitemsCredit_5->amount       = $totalTax / 2;
								$modelsEntryitemsCredit_5->dc           = "D";
								$modelsEntryitemsCredit_5->reconciliation_date = date('Y-m-d');
								
								$modelsEntryitemsCredit_6->entry_id     = $modelsEntriesTax->id;
								$modelsEntryitemsCredit_6->ledger_id    = $creditLedger_6->id;
								$modelsEntryitemsCredit_6->amount       = $totalTax / 2;
								$modelsEntryitemsCredit_6->dc           = "D";
								$modelsEntryitemsCredit_6->reconciliation_date = date('Y-m-d');
								
							}
							
//JMS
							if ($flag = ($modelsEntryitemsDebit->save(false) &&($modelsEntryitemsCredit_3->save(false) && $flag2)))
							{
								echo "fine";	
							}
							else
							{
							
								Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
								$transaction->rollBack();
								return $this->redirect(['view1', 'id' => $model->id]);
							}
							if ($flag = ($modelsEntryitemsCredit_5->save(false) && $modelsEntryitemsCredit_6->save(false) ))
							{
								echo "fine";	
							}
							else
							{
							
								Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
								$transaction->rollBack();
								return $this->redirect(['view1', 'id' => $model->id]);
							}
						} else 
						{
							Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
							$transaction->rollBack();
							return $this->redirect(['view1', 'id' => $model->id]);
						}

					} else 
					{
						Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
						$transaction->rollBack();
						return $this->redirect(['view1', 'id' => $model->id]);
					}
					if ( $flag ) 
					{
							$transaction->commit();
							return $this->redirect(['payment', 'id' => $model->id]);
					}
				} else 
				{
					Yii::$app->getSession()->setFlash('error', 'Sorry, faild in Submition.');
					$transaction->rollBack();
					return $this->redirect(['view1', 'id' => $model->id]);
				}

				
			} catch (Exception $e) 
			{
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
		$modelsEntriesTax = new Entries();
		
        $modelsEntryitemsCredit = new Entryitems();
        $modelsEntryitemsDebit  = new Entryitems();
		
		$modelsEntryitemsCreditPurchase = new Entryitems();
        $modelsEntryitemsDebitPurchase  = new Entryitems();

        $modelsPurchasePayment->financial_year_id = $model->financial_year_id;
        $modelsPurchasePayment->purchase_payment_updated_by = Yii::$app->user->identity->username;
        $modelsPurchasePayment->purchase_payment_date = date('Y-m-d H:m:s');
        $modelsPurchasePayment->purchase_payment_updated_on = date('Y-m-d H:m:s');
        $modelsPurchasePayment->purchase_payment_update_ops = "PAY";

        $modelsPurchaseOrderInvoice = PurchaseOrderInvoice::findOne(['purchase_order_id' => $model->id]);
        $modelsPurchasePayment->purchase_invoice_id = $modelsPurchaseOrderInvoice->id;
		
		$payment = PurchasePayment::findOne(['purchase_invoice_id'=>$modelsPurchaseOrderInvoice->id]);
		$balance = $model->purchase_order_amount;
		if ( $payment ) {
			$balance = $payment->purchase_payment_balance;
		}
	
        if ($modelsPurchasePayment->load(Yii::$app->request->post())) {
            $model->purchase_order_balance_amt = $modelsPurchasePayment->purchase_payment_balance;
			$flag = false;
			
			$taxAmounts = PurchaseOrderItem::find()->where([ 'purchase_order_id' => $model->id ])->all();
			$totalTax = 0;
			$amount = 0;
			foreach ( $taxAmounts as $taxAmount ) {	
				$amount = $taxAmount->tax_rate * $taxAmount->purchase_order_item_qty;
				$totalTax = $totalTax + $amount;
			}
			
			//transaction----------------------------------------------------------------
			$transaction = \Yii::$app->db->beginTransaction();
			try {
				if($flag = ($modelsPurchasePayment->save(false) && $model->save(false))){
					$name =  "Payment";
					$entryType = Entrytypes::findOne(['label' => $name]);
					$modelsSupplier = Supplier::FindOne(['id' => $model->supplier_id]);
					$debitLedger = Ledgers::FindOne(['code' => $modelsSupplier->supplier_code]);
					if($modelsPurchasePayment->purchase_payment_mode == "CASH"){
						$yo = "Cash";
					} else {
						$yo = "Bank";
					}
					$creditLedger = Ledgers::FindOne(['code' => $yo]);

					//$accflag = $modelsEntries->getCreateEntries($entryType->id,$modelsPurchasePayment->purchase_payment_amt,$modelsPurchasePayment->purchase_payment_remarks,$model->purchase_order_no,$creditLedger->id,$debitLedger->id);
					//----------entries creation---------------------------------------------------------------

					$modelsEntries->entrytype_id     = $entryType->id;
					$modelsEntries->date             = date('Y-m-d');
					$modelsEntries->dr_total         = $modelsEntries->cr_total = $modelsPurchasePayment->purchase_payment_amt;
					/* $modelsEntries->dr_total = 1;
					$modelsEntries->cr_total = 2; */
					$modelsEntries->narration        = $modelsPurchasePayment->purchase_payment_remarks;
					$modelsEntries->reference        = $model->purchase_order_no;
					//------------------------
					$max = Entries::find()
						->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
						->one();
					if($max == null) {
						$modelsEntries->number = 1;
					} else {
						$modelsEntries->number = $max->number + 1;
					}

					//---------------------------------end of entries--------------
					//-------------------------------entries item----------------
					if($flag = $modelsEntries->save(false)){
						$modelsEntryitemsCredit->entry_id = $modelsEntries->id;
						$modelsEntryitemsCredit->ledger_id    = $creditLedger->id;
						$modelsEntryitemsCredit->amount       = $modelsPurchasePayment->purchase_payment_amt /* - $totalTax */;
						//$modelsEntryitemsCredit->amount = 3;
						$modelsEntryitemsCredit->dc           = "C";
						$modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
                        if( $flag = $modelsEntryitemsCredit->save(false) ){
							$modelsEntryitemsDebit->entry_id     = $modelsEntries->id;
							$modelsEntryitemsDebit->ledger_id    = $debitLedger->id;
							$modelsEntryitemsDebit->amount       = $modelsPurchasePayment->purchase_payment_amt;
							//$modelsEntryitemsDebit->amount = 4;
							$modelsEntryitemsDebit->dc           = "D";
							$modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
							if(!($flag = $modelsEntryitemsDebit->save(false))){
								 Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
									 $transaction->rollBack();
									return $this->redirect(['index']);
							}
                        } else {
							Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
								$transaction->rollBack();
								return $this->redirect(['index']);
						}
									
					} else {
						Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
                        $transaction->rollBack();
                        return $this->redirect(['index']);
					}
					//----------------end of entries item------------------------
					if($flag){
						$transaction->commit();
						return $this->redirect(['view2', 'id' => $model->id]);
					} 
				}
			} catch(Exception $e) {
				$transaction->rollBack();
			}
		
			// ----- entries for tax --------------------------
			/* $transaction = \Yii::$app->db->beginTransaction();
			try {*/
				if(0){
					
					$taxType = $model->tax_type;
					
					$name =  "Journal";
					$entryType = Entrytypes::findOne(['label' => $name]);
					
					if ( $taxType == 1 ) {
						
						$creditLedger = Ledgers::FindOne(['code' => 'IIGST' ]);
					} else if ( $taxType == 2 ) {
						$creditLedger = Ledgers::FindOne(['code' => 'ICGST' ]);
					}
					
					$debitLedger = Ledgers::FindOne(['code' => $modelsSupplier->supplier_code]);

					//$accflag = $modelsEntries->getCreateEntries($entryType->id,$modelsPurchasePayment->purchase_payment_amt,$modelsPurchasePayment->purchase_payment_remarks,$model->purchase_order_no,$creditLedger->id,$debitLedger->id);
					//----------entries creation---------------------------------------------------------------

					$modelsEntriesTax->entrytype_id = $entryType->id;
					$modelsEntriesTax->date = date('Y-m-d');
					$modelsEntriesTax->dr_total = $modelsEntriesTax->cr_total = $totalTax;
					$modelsEntriesTax->narration        = $modelsPurchasePayment->purchase_payment_remarks;
					$modelsEntriesTax->reference        = $model->purchase_order_no;
					//------------------------
					$max = Entries::find()
						->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
						->one();
					if( $max == null ) {
						$modelsEntriesTax->number = 1;
					} else {
						$modelsEntriesTax->number = $max->number + 1;
					}

				//---------------------------------end of entries--------------
				//-------------------------------entries item----------------
				if($flag = $modelsEntriesTax->save(false)){
					$modelsEntryitemsCreditPurchase->entry_id   = $modelsEntriesTax->id;
					$modelsEntryitemsCreditPurchase->ledger_id  = $creditLedger->id;
					$modelsEntryitemsCreditPurchase->amount     = $totalTax;
					$modelsEntryitemsCreditPurchase->dc         = "C";
					$modelsEntryitemsCreditPurchase->reconciliation_date = date('Y-m-d');
                    if($flag = $modelsEntryitemsCreditPurchase->save(false)){
						$modelsEntryitemsDebitPurchase->entry_id   = $modelsEntriesTax->id;
						$modelsEntryitemsDebitPurchase->ledger_id  = $debitLedger->id;
						$modelsEntryitemsDebitPurchase->amount     = $totalTax;
						$modelsEntryitemsDebitPurchase->dc         = "D";
						$modelsEntryitemsDebitPurchase->reconciliation_date = date('Y-m-d');
						if(!($flag = $modelsEntryitemsDebitPurchase->save(false))){
							 Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
								 $transaction->rollBack();
								return $this->redirect(['index']);
						}
                    } else {
						Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
							$transaction->rollBack();
							return $this->redirect(['index']);
					}
				} else {
					Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
						$transaction->rollBack();
						return $this->redirect(['index']);
				}
				//-----------------------end of entries item----------------------------------------------
					if($flag){
					//$transaction->commit();
					return $this->redirect(['view2', 'id' => $model->id]);
					}
				}
			/*} catch(Exception $e) {
				$transaction->rollBack();
			} */
		}
		//---------end of transaction--------------------------------------------------------
        else {
            return $this->render('payment', [
                'model' => $model,
                'modelsPurchasePayment' => $modelsPurchasePayment,
				'balance' => $balance,
            ]);
        }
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
	
	public function actionPdf($id)
    {
        $model = $this->findModel($id);
       if($model->purchase_order_status == "NEW"){
            $content= $this->renderPartial('viewNoInvoicepdf', [
            'model' => $this->findModel($id),
            ]);
        }
        else{
			$content= $this->renderPartial('viewpdf', [
				'model' => $this->findModel($id),
			]);
		}
		
		$pdf = new Pdf([
			// set to use core fonts only
			'mode' => Pdf::MODE_CORE, 
			// A4 paper format
			'format' => Pdf::FORMAT_A4, 
			// portrait orientation
			'orientation' => Pdf::ORIENT_PORTRAIT, 
			// stream to browser inline
			'destination' => Pdf::DEST_DOWNLOAD, 
			// your html content input
			'content' => $content,  
			// format content from your own css file if needed or use the
			// enhanced bootstrap css built by Krajee for mPDF formatting 
			'cssFile' => '@vendor/kartik-v/yii2-mpdf/assets/kv-mpdf-bootstrap.min.css',
			// any css to be embedded if required
			'cssInline' => '.kv-heading-1{font-size:18px}', 
			 // set mPDF properties on the fly
			'options' => ['title' => 'Purchase order'],
			 // call mPDF methods on the fly
			'methods' => [ 
				//'SetHeader'=>['Krajee Report Header'], 
				//'SetFooter'=>['{PAGENO}'],
			]
		]);
		
		// return the pdf output as per the destination setting
		return $pdf->render(); 
			
    }

//--------view to call after create/update
     public function actionView1($id)
    {
		//$item = PurchaseOrderItem::findAll();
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
								$taxType = $model->tax_type;
                                $modelPurchaseOrderItem->purchase_order_id = $model->id;
                                if($modelPurchaseOrderItem->purchase_order_item_rate == NULL || $modelPurchaseOrderItem->purchase_order_item_rate == "")
								{
									$default=Itemuom::findOne(['item_id'=>$modelPurchaseOrderItem->item_id,'uom_id'=>$modelPurchaseOrderItem->purchase_order_item_uom]);
									$modelPurchaseOrderItem->purchase_order_item_rate = $default->item_cost_price;
								}

                                if($modelPurchaseOrderItem->purchase_order_item_factory_rate == NULL || $modelPurchaseOrderItem->purchase_order_item_factory_rate == "")
                                    {
                                        $default=Itemuom::findOne(['item_id'=>$modelPurchaseOrderItem->item_id,'uom_id'=>$modelPurchaseOrderItem->purchase_order_item_uom]);
                                        $modelPurchaseOrderItem->purchase_order_item_factory_rate = $default->item_factory_price;
                                    }else{
                                        $default=Itemuom::findOne(['item_id'=>$modelPurchaseOrderItem->item_id,'uom_id'=>$modelPurchaseOrderItem->purchase_order_item_uom]);
                                        $default->item_factory_price = $modelPurchaseOrderItem->purchase_order_item_factory_rate;
                                        $default->save(false);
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
						'modelsPurchaseOrderItem' =>  $modelsPurchaseOrderItem
					]);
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

                            $default=Itemuom::findOne(['item_id'=>$modelPurchaseOrderItem->item_id,'uom_id'=>$modelPurchaseOrderItem->purchase_order_item_uom]);
                                        $default->item_factory_price = $modelPurchaseOrderItem->purchase_order_item_factory_rate;
                                        $default->save(false);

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


    //-----------starting of cancelation
        public function stockReceiptCancel($id)
        {   
            $modelReciptCount = StockReceipt::find()->where(['purchase_order_id' => $id])->count();
            $modelsRecipt = StockReceipt::find()->where(['purchase_order_id' => $id])->all();
           
            $stockReceiptNumber = " ";
            if($modelReciptCount > 0)
            {
                
                $transaction = \Yii::$app->db->beginTransaction();
                foreach($modelsRecipt as $receipt)
                {
                    if($receipt->stock_receipt_status != "CAN")
                    {
                        //---copy from the stock receipt cancel-----------------------------------
                    
                        //$receipt = $this->findModel($receipt->id);
                        $modelsReceivedItem  = $receipt->receivedItems;
                        $modelsStock = new Stock();

                        $receipt->stock_receipt_updated_on = date('Y-m-d H:m:s');
                        $receipt->stock_receipt_update_ops = "CAN";
                        $receipt->stock_receipt_updated_by = Yii::$app->user->identity->username;

                        $receipt->stock_receipt_status = "CAN";
                        try
                        {
                            if($flag = $receipt->save(false))
                            {//accounting part assingnig all variable
                                $amount = 0.0;


                                $modelPurchaseOrder = $this->findModel($receipt->purchase_order_id);
                                $modelsPurchaseOrderItem  = $modelPurchaseOrder->purchaseOrderItems;
                                foreach ($modelsPurchaseOrderItem as $i => $modelPurchaseOrderItem)
                                {
                                     $costOfEachItem[$i] = $modelPurchaseOrderItem->purchase_order_item_rate;
                                }
                                $name =  "Journal";
                                $entryType = Entrytypes::findOne(['label' => $name]);
                                $credit = "STORE";
                                $creditLedger = Ledgers::FindOne(['code' => $credit]);
                                $yo = "STCKRCV";
                                $debitLedger = Ledgers::FindOne(['code' => $yo]);
                                //end of accounting variable

                                foreach ($modelsReceivedItem as $i => $modelReceivedItem)
                                {
                                    // varaible used during the accounting
                                    $amount = $amount + ($costOfEachItem[$i] * $modelReceivedItem->def_item_qty);
                                    //

                                    //----------------------------to change the cost price of item---------------------------
                                
                                        $numberOfIteminStock = 0;
                                        $totalItems = 0;
                                        $itemPrice = 0;
                                        $average = 0;
                                        $items = ItemUom::findAll(['item_id' => $modelReceivedItem->item_id]);

                                        foreach($items as $item)
                                        {
                                            if($item->uom_id == $modelReceivedItem->def_item_uom)
                                            {
                                                $itemPrice = $item->item_cost_price;
                                                break;
                                            }
                                        }

                                        $purchaseItems = PurchaseOrderItem::findAll(['purchase_order_id' => $receipt->purchase_order_id]);

                                        foreach($purchaseItems as $purchaseitem)
                                        {
                                            if($purchaseitem->item_id == $modelReceivedItem->item_id)
                                            {
                                            $purchasePrice = $purchaseitem->purchase_order_item_rate;
                                            break;
                                            }
                                        }

                                        if($itemPrice>0)
                                        {
                                            if( $itemPrice != $purchasePrice)
                                            {
                                                $itemsInStock = Stock::findAll(['item_id' => $modelReceivedItem->item_id, 'uom_id'=>$modelReceivedItem->def_item_uom]);//get stock of the item

                                                foreach($itemsInStock as $stockItem)
                                                {
                                                    $numberOfIteminStock = $numberOfIteminStock + $stockItem->quantity;
                                                }

                                                $receiveItem = 0 - + $modelReceivedItem->def_item_qty;//receive item should be -ve as it is cancel
                                                $totalItems = $numberOfIteminStock + $receiveItem;
                                                $totalPrice = (($numberOfIteminStock * $itemPrice) + ($receiveItem * $purchasePrice));

                                                $average = $totalItems > 0 ?$totalPrice / $totalItems:0;

                                                $item->item_cost_price = $average;

                                                if(!($flag = $item->save(false)))
                                                {
                                                    $transaction->rollBack();
                                                    Yii::$app->getSession()->setFlash('error',"sorry!failed to change the cost price");
                                                    return $this->redirect('index.php?r=stock%2Fstock-receipt');
                                                }
                                            }
                                        }
                                    //------------------end of changing the cost price----------------------------------------

                                    //-------------------Redo the def Stock item as it get cancel-------------------------
                                    $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->count();
                                    $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->all();

                                    if($stockWarehouseCount > 0)
                                    {
                                        foreach($stockWarehouse as $stockwarehouse)
                                        {
                                            if($stockwarehouse->item_id == $modelReceivedItem->item_id && $stockwarehouse->uom_id == $modelReceivedItem->def_item_uom)
                                            {
                                                $stockwarehouse->quantity = $stockwarehouse->quantity - $modelReceivedItem->def_item_qty;
                                                $stockwarehouse->last_transaction_type = 'REC';
			                                    $stockwarehouse->last_transaction_id = $receipt->id;
			                                    $stockwarehouse->last_transaction_item_id = $modelReceivedItem->id;
			                                    $stockwarehouse->last_transaction_status = 'CAN';
                                                if(!($flag = $stockwarehouse->save(false)))
                                                {
                                                    Yii::$app->getSession()->setFlash('error', 'Sorry, faild in updating the def stock .');
                                                    $transaction->rollBack();
                                                    return "$this->redirect('index.php?r=purchase%2Fpurchase-order')";
                                                }else{
                                                    break;
                                                }
                                            }
                                        }
                                    }
                                    //-----------------------end of redoing-----------------------
                                    //----------------------updating stock item(alt)-------------
                                    if($modelReceivedItem->alt_item_uom != NULL && $modelReceivedItem->alt_item_qty != NULL)
                                    {
                                        $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->count();
                                        $stockWarehouse = Stock::find()->where(['warehouse_id' => $modelReceivedItem->warehouse_id])->all();

                                        if($stockWarehouseCount > 0)
                                        {
                                            foreach($stockWarehouse as $stockwarehouse)
                                            {
                                                if($stockwarehouse->item_id == $modelReceivedItem->item_id && $stockwarehouse->uom_id == $modelReceivedItem->alt_item_uom)
                                                {
                                                    $stockwarehouse->quantity = $stockwarehouse->quantity - $modelReceivedItem->alt_item_qty;
                                                    $stockwarehouse->last_transaction_type = 'REC';
				                                    $stockwarehouse->last_transaction_id = $receipt->id;
				                                    $stockwarehouse->last_transaction_item_id = $modelReceivedItem->id;
				                                    $stockwarehouse->last_transaction_status = 'CAN';
                                                    if(!($flag = $stockwarehouse->save(false)))
                                                    {
                                                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in updating the alt stock .');
                                                        $transaction->rollBack();
                                                        return $this->redirect('index.php?r=purchase%2Fpurchase-order');
                                                    }
                                                    else
                                                    {
                                                        break;
                                                    }
                                                }
                                            }
                                        }

                                    }
                                }
                                    //--------------------------------end-----------------------------------------------
                                    //**************************canceling acounting part-------------------------------------

                                    $remark = "Cancelation of order";
                                    //----------entries creation---------------------------------------------------------------
                                    $modelsEntries = new Entries();
                                    $modelsEntries->entrytype_id     = $entryType->id;
                                    $modelsEntries->date             = date('Y-m-d');
                                    $modelsEntries->dr_total         = $modelsEntries->cr_total = $amount;
                                    $modelsEntries->narration        = $remark;
                                    $modelsEntries->reference        = $modelPurchaseOrder->purchase_order_no."_C";
                                    //------------------------
                                    $max = Entries::find()
                                            ->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
                                            ->one();
                                    if($max == null)
                                    {
                                        $modelsEntries->number = 1;
                                    }
                                    else
                                    {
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
                                                return $this->redirect('index.php?r=purchase%2Fpurchase-order');
                                            }
                                        }
                                        else
                                        {
                                            Yii::$app->getSession()->setFlash('error', 'Sorry, faild in cancelling account entry item in Credit .');
                                            $transaction->rollBack();
                                            return $this->redirect('index.php?r=purchase%2Fpurchase-order');
                                        }
                                    }
                                    else
                                    {
                                        Yii::$app->getSession()->setFlash('error', 'Sorry, faild in cancelling account entry .');
                                        $transaction->rollBack();
                                        return $this->redirect('index.php?r=purchase%2Fpurchase-order');
                                    }

                                    //-----------------------end of entries item----------------------------------------------
                                    //*****************************cancellation done------------------------------------------
                                
                            }
                            else
                            {
                                Yii::$app->getSession()->setFlash('error', 'error in changing the status.');
                                           $transaction->rollBack();
                                           return $this->redirect('index.php?r=purchase%2Fpurchase-order');
                            }

                            if($flag)
                            {
                                $stockReceiptNumber = $stockReceiptNumber.$receipt->stock_receipt_no." ";
                            }
                        }
                        catch (Exception $e)
                        {
                            Yii::$app->getSession()->setFlash('error', 'error error error.');
                            $transaction->rollBack();
                            return $this->redirect('index.php?r=purchase%2Fpurchase-order');
                        }

                        //---------------------------------------------------------------
                    }
                }

                if($flag)
                {
                    $transaction->commit();
                    return $stockReceiptNumber;
                }
            }else
            {
                return "no receipt till now";
            }


        }




	public function actionCancel($id)
	{
		$model = $this->findModel($id);

		$model->purchase_order_updated_by = Yii::$app->user->identity->username;
		$model->purchase_order_status = "CAN";
		$model->purchase_order_updated_on = date('Y-m-d H:m:s');
		$model->purchase_order_balance_amt = $model->purchase_order_amount;
		$transaction = \Yii::$app->db->beginTransaction();
		try {

			if($flag = $model->save(false))
			{
				$modelsInvoice = PurchaseOrderInvoice::findOne(['purchase_order_id' =>$model->id ]);
				$Count = PurchasePayment::find()->where(['purchase_invoice_id' => $modelsInvoice->id])->count();
				$modelsPayment = PurchasePayment::findAll(['purchase_invoice_id' => $modelsInvoice->id]);
				
				$sum = 0.0;

				if($Count > 0)
				{
					foreach ($modelsPayment as $modelspayment) 
					{
						//calculating the total sum
						$sum = $sum + $modelspayment->purchase_payment_amt;

						//Redo the payments
						$modelsEntries = new Entries();
						$modelsEntryitemsCredit     = new Entryitems();
						$modelsEntryitemsDebit      = new Entryitems();//because for each item we need a new one
						$name =  "Payment";
						$entryType = Entrytypes::findOne(['label' => $name]);
						$modelsSupplier = Supplier::FindOne(['id' => $model->supplier_id]);
						$creditLedger = Ledgers::FindOne(['code' => $modelsSupplier->supplier_code]);
						if($modelspayment->purchase_payment_mode == "CASH")
						{
							$yo = "Cash";
						}else
						{
							$yo = "Bank";
						}
						
						$debitLedger = Ledgers::FindOne(['code' => $yo]);
						$remark = "Cancellation of Purchase Order";

					  //----------entries creation---------------------------------------

						$modelsEntries->entrytype_id     = $entryType->id;
						$modelsEntries->date             = date('Y-m-d');
						$modelsEntries->dr_total         = $modelsEntries->cr_total = $modelspayment->purchase_payment_amt;
						$modelsEntries->narration        = $remark;
						$modelsEntries->reference        = $model->purchase_order_no."_C";
						//------------------------
						$max = Entries::find()
								->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
								->one();
						if($max == null)
						{
							$modelsEntries->number = 1;
						}else
						{
							$modelsEntries->number = $max->number + 1;
						}

						//---------------------------------end of entries--------------
						//-------------------------------entries item----------------
						if($flag = $modelsEntries->save(false))
						{
							$modelsEntryitemsCredit->entry_id     = $modelsEntries->id;
							$modelsEntryitemsCredit->ledger_id    = $creditLedger->id;
							$modelsEntryitemsCredit->amount       = $modelspayment->purchase_payment_amt;
							$modelsEntryitemsCredit->dc           = "C";
							$modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
							if($flag = $modelsEntryitemsCredit->save(false))
							{
								$modelsEntryitemsDebit->entry_id     = $modelsEntries->id;
								$modelsEntryitemsDebit->ledger_id    = $debitLedger->id;
								$modelsEntryitemsDebit->amount       = $modelspayment->purchase_payment_amt;
								$modelsEntryitemsDebit->dc           = "D";
								$modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
								if(!($flag = $modelsEntryitemsDebit->save(false)))
								{
									Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
									$transaction->rollBack();
									return $this->redirect(['index']);
								}
							}else
							{
								Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
								$transaction->rollBack();
								return $this->redirect(['index']);
							}
						}else
						{
							Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry .');
							$transaction->rollBack();
							return $this->redirect(['index']);
						}
						//-----------------------end of entries item----------------------------------------------

					}//end of for loop
				} else {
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
				$modelsEntryitemsDebit_1      = new Entryitems();
				$modelsEntryitemsDebit_2      = new Entryitems();//because it is needed because new one is needed for save false
				$modelsEntryitemsDebit_3     = new Entryitems();
				$modelsEntryitemsDebit_4     = new Entryitems();
				$modelsEntryitemsDebit_5     = new Entryitems();
				$modelsEntryitemsDebit_6     = new Entryitems();
				$modelsEntryitemsDebit_7     = new Entryitems();
				$modelsEntriesTax = new Entries();


				$name =  "Journal";
				$entryType = Entrytypes::findOne(['label' => $name]);
				$modelsSupplier = Supplier::FindOne(['id' => $model->supplier_id]);
				$debitLedger_1 = Ledgers::FindOne(['code' => $modelsSupplier->supplier_code]);
				$trasnsport = "TRANS";                                        
				$debitLedger_2 = Ledgers::FindOne(['code' => $trasnsport]);
				$yo = "STCKRCV";
				$creditLedger = Ledgers::FindOne(['code' => $yo]);

				//$accflag = $modelsEntries->getCreateEntries($entryType->id,$model->purchase_order_amount,$model->purchase_order_remarks,$model->purchase_order_no,$creditLedger->id,$debitLedger->id);
					
				//----------entries creation------------------------------------------

				$modelsEntries->entrytype_id     = $entryType->id;
				$modelsEntries->date             = date('Y-m-d');
				$modelsEntries->dr_total         = $modelsEntries->cr_total = $model->getCostamount();
				$modelsEntries->narration        = "cancellation of purchase order";
				$modelsEntries->reference        = $model->purchase_order_no."_C";
				//------------------------
				$max = Entries::find()
						->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
						->one();
				if($max == null)
				{
					 $modelsEntries->number = 1;
				}else
				{
					$modelsEntries->number = $max->number + 1;
				}

				//---------------------------------end of entries--------------
				//-------------------------------entries item----------------
				if($flag = $modelsEntries->save(false))
				{

					$taxAmounts = PurchaseOrderItem::find()->where([ 'purchase_order_id' => $model->id ])->all();
					$totalTax = 0;
					foreach ( $taxAmounts as $taxAmount ) {	
						$amount = $taxAmount->tax_rate * $taxAmount->purchase_order_item_qty;
						$totalTax = $totalTax + $amount;
					}

					$modelsEntriesTax->entrytype_id     = $entryType->id;
					$modelsEntriesTax->date             = date('Y-m-d');
					$modelsEntriesTax->dr_total     = $totalTax;
					$modelsEntriesTax->cr_total 	= $totalTax;
					$modelsEntriesTax->narration        = "cancellation of purchase order";
					$modelsEntriesTax->reference        = $model->purchase_order_no."_C";
					
					//------------------------
					$max = Entries::find()
						->where(['number' => Entries::find()->where(['entrytype_id'=>$entryType->id])->max('number')])
						->one();
					if($max == null)
					{
						 $modelsEntriesTax->number = 1;
					} else {
						$modelsEntriesTax->number = $max->number + 1;
					}

					if($flag = $modelsEntriesTax->save(false) )
					{
						$modelsEntryitemsCredit->entry_id     = $modelsEntries->id;
						$modelsEntryitemsCredit->ledger_id    = $creditLedger->id;
						$modelsEntryitemsCredit->amount       = $model->getCostamount();
						$modelsEntryitemsCredit->dc           = "C";
						$modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');
						if($flag = $modelsEntryitemsCredit->save(false))
						{
							$modelsEntryitemsDebit_1->entry_id     = $modelsEntries->id;
							$modelsEntryitemsDebit_1->ledger_id    = $debitLedger_1->id;
							$modelsEntryitemsDebit_1->amount       = $model->purchase_order_amount;
							$modelsEntryitemsDebit_1->dc           = "D";
							$modelsEntryitemsDebit_1->reconciliation_date = date('Y-m-d');

							$modelsEntryitemsDebit_2->entry_id     = $modelsEntries->id;
							$modelsEntryitemsDebit_2->ledger_id    = $debitLedger_2->id;
							$modelsEntryitemsDebit_2->amount       = ($model->getCostamount() - $model->purchase_order_amount);
							$modelsEntryitemsDebit_2->dc           = "D";
							$modelsEntryitemsDebit_2->reconciliation_date = date('Y-m-d');
							
							
							// tax part
							$taxType = $model->tax_type;
							if ( $taxType == 1 ) {
								// tax type == IIGST
								$debitLedger_3 = Ledgers::FindOne(['code' => 'IIGST']);
								$modelsEntryitemsDebit_3->entry_id     = $modelsEntries->id;
								$modelsEntryitemsDebit_3->ledger_id    = $debitLedger_3->id;
								$modelsEntryitemsDebit_3->amount       = $totalTax;
								$modelsEntryitemsDebit_3->dc           = "D";
								$modelsEntryitemsDebit_3->reconciliation_date = date('Y-m-d');
								$modelsEntryitemsDebit_3->save(false);
							} else {
								// tax type == OCGST or OSGST
								$debitLedger_3 = Ledgers::FindOne(['code' => 'ICGST']);
								$debitLedger_4 = Ledgers::FindOne(['code' => 'ISGST']);
								
								$modelsEntryitemsDebit_3->entry_id     = $modelsEntriesTax->id;
								$modelsEntryitemsDebit_3->ledger_id    = $debitLedger_3->id;
								$modelsEntryitemsDebit_3->amount       = $totalTax / 2;
								$modelsEntryitemsDebit_3->dc           = "D";
								$modelsEntryitemsDebit_3->reconciliation_date = date('Y-m-d');
								$modelsEntryitemsDebit_3->save(false);
								
								$modelsEntryitemsDebit_4->entry_id     = $modelsEntriesTax->id;
								$modelsEntryitemsDebit_4->ledger_id    = $debitLedger_4->id;
								$modelsEntryitemsDebit_4->amount       = $totalTax / 2;
								$modelsEntryitemsDebit_4->dc           = "D";
								$modelsEntryitemsDebit_4->reconciliation_date = date('Y-m-d');
								$modelsEntryitemsDebit_4->save(false);

								$debitLedger_5 = Ledgers::FindOne(['code' => 'OCGST']);
								$debitLedger_6 = Ledgers::FindOne(['code' => 'OSGST']);
									
								$modelsEntryitemsDebit_5->entry_id     = $modelsEntriesTax->id;
								$modelsEntryitemsDebit_5->ledger_id    = $debitLedger_5->id;
								$modelsEntryitemsDebit_5->amount       = $totalTax / 2;
								$modelsEntryitemsDebit_5->dc           = "C";
								$modelsEntryitemsDebit_5->reconciliation_date = date('Y-m-d');
								$modelsEntryitemsDebit_5->save(false);

								$modelsEntryitemsDebit_6->entry_id     = $modelsEntriesTax->id;
								$modelsEntryitemsDebit_6->ledger_id    = $debitLedger_6->id;
								$modelsEntryitemsDebit_6->amount       = $totalTax / 2;
								$modelsEntryitemsDebit_6->dc           = "C";
								$modelsEntryitemsDebit_6->reconciliation_date = date('Y-m-d');
								$modelsEntryitemsDebit_6->save(false);
							}
							// -------
							
							if(!($flag = ($modelsEntryitemsDebit_1->save(false) && $modelsEntryitemsDebit_2->save(false))))
							{
								Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Debit .');
								$transaction->rollBack();
								return $this->redirect(['index']);
							}

						}
						else
						{
							Yii::$app->getSession()->setFlash('error', 'Sorry, faild in account entry item in Credit .');
							$transaction->rollBack();
							return $this->redirect(['index']);
						}
					}
				} else {
					Yii::$app->getSession()->setFlash('error', 'Sorry, faild in redo th purchae order account entry  .');
					$transaction->rollBack();
					return $this->redirect(['index']);
				}
				//-----------------------end of entries item----------------------

				//***********************end ******************************
			}

			if ($flag && $flagPay) 
			{
			   $cancelationOfStockRecipt = $this->stockReceiptCancel($model->id);
				Yii::$app->getSession()->setFlash('success', ' Cancellation was successful! also cancel stock recipt no :- '.$cancelationOfStockRecipt);
				$transaction->commit();
			}
		} catch (Exception $e) {
				Yii::$app->getSession()->setFlash('error', 'Sorry, Cancellation can\'t be done .');
				$transaction->rollBack();
		}
		return $this->redirect('index.php?r=purchase%2Fpurchase-order');
	}
    //-------------end of cancelation
	
	/*public function actionTaxRates($id, $type) {
		$item = Item::findOne(['id'=>$id]);
		$itemTypeID = $item->item_type_id;
		$itemUom = ItemUom::findOne(['item_id' => $id]);
		$factoryPrice = $itemUom->item_factory_price;
		if ( $type == '1' ) {
			$itemType = Itemtype::findOne(['id' => $itemTypeID]);
			$tax = $itemType->item_igst_value;
			$taxAmount = $this->getTaxRate($factoryPrice, $tax);
			return $taxAmount;
		} else {
			$total_tax = Itemtax::find()->where('item_type_id = '.$itemTypeID)->sum('item_tax_value');
			$taxAmount = $this->getTaxRate($factoryPrice, $total_tax);
			return $taxAmount;
		}
	}*/
	
	public function actionTaxRates($id, $type,$fprice) {
		$item = Item::findOne(['id'=>$id]);
		$itemTypeID = $item->item_type_id;
		$itemUom = ItemUom::findOne(['item_id' => $id]);
		$factoryPrice = $itemUom->item_factory_price;
		if ( $type == '1' ) {
			$itemType = Itemtype::findOne(['id' => $itemTypeID]);
			$tax = $itemType->item_igst_value;
			if($fprice!=0)
			{
				$taxAmount = $this->getTaxRate($fprice, $tax);
			}
			else
			{
				$taxAmount = $this->getTaxRate($factoryPrice, $tax);
			}
			return $taxAmount;
		} else {
			$total_tax = Itemtax::find()->where('item_type_id = '.$itemTypeID)->sum('item_tax_value');
			
			if($fprice!=0)
			{
				$taxAmount = $this->getTaxRate($fprice, $total_tax);
			}
			else
			{
				$taxAmount = $this->getTaxRate($factoryPrice, $total_tax);
			}
			return $taxAmount;
		}
	}

		
	/*public function getTaxRate($factoryPrice,$tax)
    {
        //$tax_pc = $this->getTax($item_type_id);
        $tax_price = $factoryPrice * ( $tax / 100 );
		return round($tax_price, 2);
   
    }*/
	
	public function getTaxRate($factoryPrice,$tax)
    {
        //$tax_pc = $this->getTax($item_type_id);
        //$tax_price = $factoryPrice * ( $tax / 100 );
        $without_tax = ($factoryPrice *100)/(100+$tax);
        $tax_price = $without_tax *($tax/100);

		return round($tax_price, 2);
   
    }

}
