<?php

namespace app\modules\sales\controllers;

use Yii;
use app\modules\sales\models\Salesorder;
use app\modules\sales\models\SalesorderSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

use app\modules\sales\models\Item;
use app\modules\sales\models\Uom;
use app\modules\sales\models\Itemuom;
use app\modules\sales\models\Salesitem;
use app\modules\sales\models\Salesorderinvoice;
use app\modules\sales\models\Salespayment;
use app\modules\sales\models\Counter;

use app\modules\sales\models\Model;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;


/**
 * SalesorderController implements the CRUD actions for Salesorder model.
 */
class SalesorderController extends Controller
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

    /**
     * Displays a single Salesorder model.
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
     * Creates a new Salesorder model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $salesorder = new Salesorder();
        $salesitem = [new Salesitem];
        $salesorderinvoice = new Salesorderinvoice();
        $salespayment = new Salespayment();
        $counter_order= new Counter;
		$counter_item= new Counter;
		$counter_payment= new Counter;
		$counter_invoice= new Counter;

        if ($salesorder->load(Yii::$app->request->post()))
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
                try {
                	//start for salesorder....
                	$counter_order=Counter::findOne("sales_order");
                	$counter_order->value = $counter_order->value+1;
                	$salesorder->id = $counter_order->value;
                    if($salesorder->sales_order_discount_amt=="")
	            		{
	            		$salesorder->sales_order_discount_amt = 0;
	            		}
                    $salesorder->save(false);
                    $counter_order->save(false);
                	//End for salesorder....
                	
                    foreach ($salesitem as $item)
                    	{
                		//start for salesitem....
		                $counter_item=Counter::findOne("sales_item");
		                $counter_item->value = $counter_item->value+1;
		                $item->id = $counter_item->value;
						$item->sales_order_id = $salesorder->id;
                    	$default=Itemuom::findOne(['item_id'=>$item->item_id,'uom_id'=>$item->sales_item_uom]);
                    	$item->sales_item_price = $default->item_cost_price + $default->item_mark_up;
                    	$item->sales_item_updated_on = date('Y-m-d H:i:s');
                    	$item->sales_item_updated_by = "Guest";
                    	$item->sales_item_update_ops = "CRE";
                    	if($item->sales_item_discount_price=="")
                    		{
                    		$item->sales_item_discount_price = $item->sales_item_price;
                    		}
                        $item->save(false);
                        $counter_item->save(false);
                		//start for salesitem....
                    	}
                	//start for invoice....
                    $counter_invoice=Counter::findOne("sales_invoice");
                	$counter_invoice->value = $counter_invoice->value+1;
                	$salesorderinvoice->id = $counter_invoice->value;
                    $salesorderinvoice->id = $counter_invoice->value;
                    $salesorderinvoice->sales_order_id = $salesorder->id;
                    $salesorderinvoice->save(false);
                    $counter_invoice->save(false);
                	//end for invoice....

                	//start for payment....
	                $counter_payment=Counter::findOne("sales_payment");
	                $counter_payment->value = $counter_payment->value+1;
	                $salespayment->id = $counter_payment->value;
                    $salespayment->id = $counter_payment->value;
                    $salespayment->sales_order_invoice_id = $salesorderinvoice->id;
                    $salespayment->save(false);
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
     * Updates an existing Salesorder model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $salesorder = $this->findModel($id);
        $salesitem = $salesorder->salesItems;
        $salesorderinvoice = new Salesorderinvoice();
        $salespayment = new Salespayment();
        $counter_item = new Counter();

        if ($salesorder->load(Yii::$app->request->post())) {

            $oldIDs = ArrayHelper::map($salesitem, 'id', 'id');
            $salesitem = Model::createMultiple(Salesitem::classname(), $salesitem);
            Model::loadMultiple($salesitem, Yii::$app->request->post());
            $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($salesitem, 'id', 'id')));

            // validate all models
            $valid = $salesorder->validate();
            $valid = Model::validateMultiple($salesitem) && $valid;

            if ($valid) {
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                    if ($flag = $salesorder->save(false)) {
                        if (! empty($deletedIDs)) {
                            Salesitem::deleteAll(['id' => $deletedIDs]);
                        }
                        //$salespayment->save(false);
                        foreach ($salesitem as $item) {
                       		if($item->id=="" || $item->id==NULL)
                       			{
				                $counter_item=Counter::findOne("sales_item");
				                $counter_item->value = $counter_item->value+1;
				                $item->id = $counter_item->value;
				                $counter_item->save(false);
                       			}
                        	$default=Itemuom::findOne(['item_id'=>$item->item_id,'uom_id'=>$item->sales_item_uom]);
                        	if($item->sales_item_price=="")
                        		$item->sales_item_price = $default->item_cost_price + $default->item_mark_up;
                        	$item->sales_item_updated_on = date('Y-m-d H:i:s');
                        	$item->sales_item_updated_by = "Guest";
                        	$item->sales_item_update_ops = "UPD";
                        	if($item->sales_item_discount_price=="")
                        		$item->sales_item_discount_price = $item->sales_item_price;

                            $item->sales_order_id = $salesorder->id;
                            if (! ($flag = $item->save(false))) {
                                $transaction->rollBack();
                                break;
                            }
                        }
                    }
                    if ($flag) {
                        $transaction->commit();
                        return $this->redirect(['view', 'id' => $salesorder->id]);
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                }
            }
        }
        return $this->render('update', [
            'salesorder' => $salesorder,
            'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem,
            'salesorderinvoice' => $salesorderinvoice,
           	'salespayment' => $salespayment,
        ]);

    }

    /**
     * Deletes an existing Salesorder model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }



    public function actionGetitemdetail($item_id,$uom_id)
    {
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
    // function to find the Item details on select an item in sales order
    	$item = Item::findOne($item_id);
    	echo Json::encode($item);
    }

    public function actionUomlist($id)
    {
    	$item = new Itemuom;
    	$item = Itemuom::findAll(['item_id'=>$id]);
    	foreach($item as $i)
    		{
    		$d_uom = Uom::findOne($i->uom_id);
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
}
