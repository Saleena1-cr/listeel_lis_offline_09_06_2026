<?php

namespace app\modules\sales\controllers;

use Yii;
use app\modules\sales\models\Salesreturn;
use app\modules\sales\models\SalesreturnSearch;
use app\modules\sales\models\Salesreturnitem;
use app\modules\sales\models\Salesorder;
use app\modules\sales\models\Salesitem;
use app\modules\sales\models\Uom;
use app\modules\sales\models\Counter;
use app\modules\sales\models\Model;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;

/**
 * SalesreturnController implements the CRUD actions for Salesreturn model.
 */
class SalesreturnController extends Controller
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
     * Lists all Salesreturn models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SalesreturnSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Salesreturn model.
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
     * Creates a new Salesreturn model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
    	$salesorder=new Salesorder;
    	if(!isset($_GET['id']))
			{
			//return $this->redirect(['salesreturn/returnid']);
			return $this->redirect('index.php?r=sales/salesreturn/returnid');
			}
		else {
			$id=$_GET['id'];
		}
        $salesorder = Salesorder::findOne($id);
        $salesitem = $salesorder->salesItems;
		
		$salesreturn=new Salesreturn;
        $salesreturnitem = [new Salesreturnitem];
        $counter_return = new Counter;
		$counter_item = new Counter;
		$salesreturn->sales_order_id = $salesorder->id;
        if ($salesreturn->load(Yii::$app->request->post()))
        	{
			$salesreturnitem = Model::createMultiple(Salesreturnitem::classname());
            Model::loadMultiple($salesreturnitem, Yii::$app->request->post());
            $valid = $salesreturn->validate();
            $valid = Model::validateMultiple($salesreturnitem) && $valid;
            if ($valid)
            	{            	
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                	//start for salesorder....
                	$counter_return=Counter::findOne("sales_return");
                	$counter_return->value = $counter_return->value+1;
                	$salesreturn->id = $counter_return->value;
                    if($salesreturn->sales_return_amount=="")
	            		{
	            		$salesreturn->sales_return_amount = 0;
	            		}
					
                    $salesreturn->save(false);
                    $counter_return->save(false);
                	//End for salesorder....
                	
                    foreach ($salesreturnitem as $item)
                    	{
                		//start for salesitem....
		                $counter_item=Counter::findOne("sales_return_item");
		                $counter_item->value = $counter_item->value+1;
		                $item->id = $counter_item->value;
						$item->sales_return_id = $salesreturn->id;
                    	//$default=Itemuom::findOne(['item_id'=>$item->item_id,'uom_id'=>$item->uom_id]);
                    	//$item->sales_item_price = $default->item_cost_price + $default->item_mark_up;
                        $item->save(false);
                        $counter_item->save(false);
                		//start for salesitem....
                    	}

           	      	$transaction->commit();
                  	return $this->redirect(['view', 'id' =>$salesreturn->id]);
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
            	    'salesreturn' => $salesreturn,
            	    'salesreturnitem' => $salesreturnitem,
            	    //'salesorderinvoice' => $salesorderinvoice,
            	    //'salespayment' => $salespayment,
            		]);
				}
            }
        else {
        	//render to default page when data is not set...............
            return $this->render('create', [
                'salesorder' => $salesorder,
                'salesitem' => $salesitem,
                'salesreturn' => $salesreturn,
                'salesreturnitem' => (empty($salesreturnitem)) ? [new Salesreturnitem] : $salesreturnitem,
            	//'salesorderinvoice' => $salesorderinvoice,
            	//'salespayment' => $salespayment,                
            ]);
        }
    }

    /**
     * Updates an existing Salesreturn model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
     
     
    public function actionReturnid()
    {
    	$salesorder=new Salesorder;

        if ($salesorder->load(Yii::$app->request->post())) {
        	if(Salesorder::findOne(['sales_order_no'=>$salesorder->sales_order_no]))
				{
				$salesorder = Salesorder::findOne(['sales_order_no'=>$salesorder->sales_order_no]);
        		return $this->redirect('index.php?r=sales/salesreturn/create&id='.$salesorder->id);
				}
		}
        return $this->render('returnid',['salesorder'=>$salesorder]);
    }
	
 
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




    public function actionGetitemdetail($sales_item_id,$uom_id,$order_id)
    {
	    $item = Salesitem::findOne(['item_id'=>$sales_item_id,'sales_order_id'=>$order_id]);
    	echo Json::encode($item);
    }
    public function actionChangeuom($item_id,$uom_id)
    {
    // function to find the Item details on select an item in sales order
    	$item = Item::findOne($item_id);
    	echo Json::encode($item);
    }

    public function actionUomlist($sales_item_id,$order_id)
    {
	    $item = Salesitem::findOne(['item_id'=>$sales_item_id,'sales_order_id'=>$order_id]);
		$uom = Uom::findOne($item->sales_item_uom);

    	echo '<option value="'.$uom->id.'">'.$uom->uom_code.'</option>';
    }
	

    /**
     * Deletes an existing Salesreturn model.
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
     * Finds the Salesreturn model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Salesreturn the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Salesreturn::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
