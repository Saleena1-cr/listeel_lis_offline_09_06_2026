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
        if ($salesorder->load(Yii::$app->request->post()))
    	{
			    $salesitem = Model::createMultiple(Salesitem::classname());
                Model::loadMultiple($salesitem, Yii::$app->request->post());
                $valid = $salesorder->validate();
                $valid = Model::validateMultiple($salesitem) && $valid;
                if ($valid)
            	{
                    $transaction = \Yii::$app->db->beginTransaction();
                    try
                    {
                        $i=20;
                        if($flag = $salesorder->save(false))
                        {
                        	if($salesorder->sales_order_discount_amt=="")
                        	{
                        		$salesorder->sales_order_discount_amt = 0;
                        	}

                            foreach ($salesitem as $item)
                            {
                        	   $i=$i+1;
                        	   $default=Itemuom::findOne(['item_id'=>$item->item_id,'uom_id'=>$item->sales_item_uom]);
                               $item->sales_item_price = $default->item_cost_price + $default->item_mark_up;
                        	   $item->sales_item_updated_on = date('Y-m-d H:i:s');
                        	   $item->sales_item_updated_by = "Guest";
                        	   $item->sales_item_update_ops = "CRE";
                        	   if($item->sales_item_discount_price=="")
                        		{
                            		$item->sales_item_discount_price = $item->sales_item_price;
                        		}

                            	$item->id=$i;
                                $item->sales_order_id = $salesorder->id;
                                if (! ($flag = $item->save(false)))
                                {
                                    $transaction->rollBack();
                                    break;
                                }
                            }
                        }
                        if ($flag)
                        {
                            $transaction->commit();
                            return $this->redirect(['view', 'id' =>$salesorder->id]);
                    	}
                	}
                    catch (Exception $e)
                    {
                        $transaction->rollBack();
                	}
            	}
			     else
				{
            	return $this->render('create', [
            	    'salesorder' => $salesorder,
            	    'salesitem' => $salesitem
            		]);
				}
        }
        else
        {
                return $this->render('create', [
                'salesorder' => $salesorder,
                'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem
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

        if ($salesorder->load(Yii::$app->request->post()))
        {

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
                        foreach ($salesitem as $item) {
                        	if($item->id=="" || $item->id==NULL)
                        		$item->id=125;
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
            'salesitem' => (empty($salesitem)) ? [new Salesitem] : $salesitem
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
