<?php

namespace app\modules\distribution\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\filters\AccessControl;

use app\modules\distribution\models\StockDistribution;
use app\modules\distribution\models\Stock;
use app\modules\distribution\models\StockDistributionSearch;
use app\modules\distribution\models\DistributedItem;
use app\modules\distribution\models\Branch;
use app\modules\distribution\models\Model;
use app\modules\distribution\models\Warehouse;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;
use app\modules\setup\models\Itemuom;
use app\modules\distribution\models\FinancialYear;
use app\modules\sales\models\Counterdailly;




/**
 * StockDistributionController implements the CRUD actions for StockDistribution model.
 */
class StockDistributionController extends Controller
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
     * Lists all StockDistribution models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new StockDistributionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single StockDistribution model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'modelsStockDistribution' => $this->findModel($id),
        ]);
    }

     public function actionBack()
    {
        return $this->redirect('index.php?r=distribution%2Fstock-distribution');
    }

    /**function to cancel the distribution order*/
    public function actionCancel($id)
    {
        $modelsStockDistribution = $this->findModel($id);
		$modelsDistributedItem = $modelsStockDistribution->distributedItems;
        $modelsStock = new Stock();

    	$modelsStockDistribution->status ="CAN";
        $modelsStockDistribution->stock_distribution_updated_by = Yii::$app->user->identity->username;
        $transaction = \Yii::$app->db->beginTransaction();
        if($flag = $modelsStockDistribution->save(false))
        {
            foreach($modelsDistributedItem as $modelsDistributedItem)
            {
                 //----------------------------------------------------------//
                // --it is cancel so target warehouse should be the source--//
    		   //----------------------------------------------------------//

               //-----updating stock for def uom-------------------
                    //$report = $modelsStock->getStockoperation($modelsStockDistribution->target_warehouse_id,$modelsStockDistribution->source_warehouse_id,$modelsDistributedItem->item_id,$modelsDistributedItem->def_uom,$modelsDistributedItem->def_qty);//it is cancel so target warehouse should be source
                    $modelStockItem = new Stock();
                    $modelStockItemTarget = new Stock();

                    $stockSourceWarehouse = Stock::find()->where(['warehouse_id' => $modelsStockDistribution->target_warehouse_id,'item_id' => $modelsDistributedItem->item_id, 'uom_id' => $modelsDistributedItem->def_uom])->one();

                    $stockTargetWarehouse = Stock::find()->where(['warehouse_id' => $modelsStockDistribution->source_warehouse_id,'item_id' => $modelsDistributedItem->item_id, 'uom_id' => $modelsDistributedItem->def_uom])->one();

                    if( $stockSourceWarehouse != NULL )
                    {
                        $stockSourceWarehouse->quantity = $stockSourceWarehouse->quantity - $modelsDistributedItem->def_qty;

                        if($flag = $stockSourceWarehouse->save(false))
                         {
                            if($stockTargetWarehouse != NULL)
                            {
                                $stockTargetWarehouse->quantity = $stockTargetWarehouse->quantity + $modelsDistributedItem->def_qty;
                                if(!($flag = $stockTargetWarehouse->save(false)))
                                {
                                   Yii::$app->getSession()->setFlash('error',"canot save the stock target");
                                   $transaction->rollBack();
                                   return $this->redirect(['index']);
                                }
                            }else
                            {
                                $stockTargetWarehouse2 = Stock::find()->where(['warehouse_id' => $modelsStockDistribution->source_warehouse_id,'item_id' => $modelsDistributedItem->item_id])->one();
                                if($stockTargetWarehouse2 != NULL)
                                {
                                    $modelStockItemTarget->uom_id = $modelsDistributedItem->def_uom;
                                    $modelStockItemTarget->quantity = $modelsDistributedItem->def_qty;
                                    if(!($flag = $modelStockItemTarget->save(false)))
                                    {
                                        Yii::$app->getSession()->setFlash('error',"canot save the stock target");
                                        $transaction->rollBack();
                                        return $this->redirect(['index']);
                                    }
                                }else
                                {
                                    $modelStockItemTarget->warehouse_id = $modelsStockDistribution->source_warehouse_id;
                                    $modelStockItemTarget->item_id = $modelsDistributedItem->item_id;
                                    $modelStockItemTarget->uom_id = $modelsDistributedItem->def_uom;
                                    $modelStockItemTarget->quantity = $modelsDistributedItem->def_qty;
                                    if(!($falg = $modelStockItemTarget->save(false)))
                                    {
                                        Yii::$app->getSession()->setFlash('error',"canot save the stock target");
                                        $transaction->rollBack();
                                        return $this->redirect(['index']);
                                    }
                                }

                            }
                        }else
                        {
                            Yii::$app->getSession()->setFlash('error',"can't update the source ware house");
                            $transaction->rollBack();
                            return $this->redirect(['index']);
                        }
                    }else
                    {
                        Yii::$app->getSession()->setFlash('error',"item is not present in the source ware house");
                        $transaction->rollBack();
                        return $this->redirect(['index']);
                    }

               //-----end of updating stock of def uom------------------
               //------updating stock for alt uom-----------------------
                    if($modelsDistributedItem->alt_uom != NULL && $modelsDistributedItem->alt_qty != NULL)
                    {
                        //$reportAlt = $modelsStock->getStockoperation($modelsStockDistribution->target_warehouse_id,$modelsStockDistribution->source_warehouse_id,$modelsDistributedItem->item_id,$modelsDistributedItem->alt_uom,$modelsDistributedItem->alt_qty);

                        $modelStockItem = new Stock();
                        $modelStockItemTarget = new Stock();

                        $stockSourceWarehouse = Stock::find()->where(['warehouse_id' => $modelsStockDistribution->target_warehouse_id,'item_id' => $modelsDistributedItem->item_id, 'uom_id' => $modelsDistributedItem->alt_uom])->one();

                        $stockTargetWarehouse = Stock::find()->where(['warehouse_id' => $modelsStockDistribution->source_warehouse_id,'item_id' => $modelsDistributedItem->item_id, 'uom_id' => $modelsDistributedItem->alt_uom])->one();

                        if( $stockSourceWarehouse != NULL )
                        {
                            $stockSourceWarehouse->quantity = $stockSourceWarehouse->quantity - $modelsDistributedItem->alt_qty;

                            if($flag = $stockSourceWarehouse->save(false))
                             {
                                if($stockTargetWarehouse != NULL)
                                {
                                    $stockTargetWarehouse->quantity = $stockTargetWarehouse->quantity + $modelsDistributedItem->alt_qty;
                                    if(!($flag = $stockTargetWarehouse->save(false)))
                                    {
                                       Yii::$app->getSession()->setFlash('error',"canot save the stock target");
                                       $transaction->rollBack();
                                       return $this->redirect(['index']);
                                    }
                                }else
                                {
                                    $stockTargetWarehouse2 = Stock::find()->where(['warehouse_id' => $modelsStockDistribution->source_warehouse_id,'item_id' => $modelsDistributedItem->item_id])->one();
                                    if($stockTargetWarehouse2 != NULL)
                                    {
                                        $modelStockItemTarget->uom_id = $modelsDistributedItem->alt_uom;
                                        $modelStockItemTarget->quantity = $modelsDistributedItem->alt_qty;
                                        if(!($flag = $modelStockItemTarget->save(false)))
                                        {
                                            Yii::$app->getSession()->setFlash('error',"canot save the stock target");
                                            $transaction->rollBack();
                                            return $this->redirect(['index']);
                                        }
                                    }else
                                    {
                                        $modelStockItemTarget->warehouse_id = $modelsStockDistribution->source_warehouse_id;
                                        $modelStockItemTarget->item_id = $modelsDistributedItem->item_id;
                                        $modelStockItemTarget->uom_id = $modelsDistributedItem->alt_uom;
                                        $modelStockItemTarget->quantity = $modelsDistributedItem->alt_qty;
                                        if(!($falg = $modelStockItemTarget->save(false)))
                                        {
                                            Yii::$app->getSession()->setFlash('error',"canot save the stock target");
                                            $transaction->rollBack();
                                            return $this->redirect(['index']);
                                        }
                                    }

                                }
                            }else
                            {
                                Yii::$app->getSession()->setFlash('error',"can't update the source ware house");
                                $transaction->rollBack();
                                return $this->redirect(['index']);
                            }
                        }else
                        {
                            Yii::$app->getSession()->setFlash('error',"item is not present in the source ware house");
                            $transaction->rollBack();
                            return $this->redirect(['index']);
                        }
                    }
               //-----------------end of updating alt uom-------
    		}
        }
		if ($flag)
        {
          $transaction->commit();
		  return $this->redirect('index.php?r=distribution%2Fstock-distribution');
		}else
        {
          Yii::$app->getSession()->setFlash('error',"Error Error Error");
          $transaction->rollBack();
		  return $this->redirect('index.php?r=distribution%2Fstock-distribution');
		}
    }

  /*  public function actionSubmit($id)
    {
        $modelsStockDistribution = $this->findModel($id);
        $modelsStockDistribution->status ="SUB";

        $modelsStockDistribution->save();

        return $this->render('view', [
            'modelsStockDistribution' => $this->findModel($id),
        ]);
    } */

    /**
     * Creates a new StockDistribution model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $modelsStockDistribution = new StockDistribution();
        $modelsDistributedItem = [new DistributedItem];
        $modelsStock = new Stock();

        //taking highest id value of finalcial year
        $max = FinancialYear::find()
                ->where(['id' => FinancialYear::find()->max('id')])
                ->one();
        $modelsStockDistribution->financial_year_id = $max->id;
        $modelsStockDistribution->stock_distribution_updated_by = Yii::$app->user->identity->username;
        $modelsStockDistribution->stock_distribution_updated_on = date('Y-m-d H:m:s');
        $modelsStockDistribution->stock_distribution_update_ops = "ADD";
        $modelsStockDistribution->status ="NEW";

        if ($modelsStockDistribution->load(Yii::$app->request->post()))
        {
            $modelsDistributedItem = Model::createMultiple(DistributedItem::classname());
            Model::loadMultiple($modelsDistributedItem, Yii::$app->request->post());
            // validate all models
            $valid = $modelsStockDistribution->validate();
            $valid = Model::validateMultiple($modelsDistributedItem) && $valid;
            if ($valid)
            {
				if($modelsStockDistribution->distribution_no == NULL)
                {
			    	$today=date('Y-m-d');
                    $counter_order_no=Counterdailly::findOne("distribution_no");
                    if($counter_order_no->day==$today)
                    {
                        $counter_order_no->value = $counter_order_no->value+1;
                    }
                    else
                    {
                        $counter_order_no->value = 1;
                        $counter_order_no->day = $today;
                    }
                    $modelsStockDistribution->distribution_no="SDN".date('dmy').$counter_order_no->value;
                    $counter_order_no->save(false);
				}
                $transaction = \Yii::$app->db->beginTransaction();
                try
                {
                    if ($flag = $modelsStockDistribution->save(false))
                    {
                        foreach ($modelsDistributedItem as $modelsDistributedItem)
                        {
                            $modelsDistributedItem->stock_distribution_id = $modelsStockDistribution->id;

                        //-----updating stock for def uom-------------------
                            //$report = $modelsStock->getStockoperation($modelsStockDistribution->source_warehouse_id,$modelsStockDistribution->target_warehouse_id,$modelsDistributedItem->item_id,$modelsDistributedItem->def_uom,$modelsDistributedItem->def_qty);
                            $modelStockItem = new Stock();
                            $modelStockItemTarget = new Stock();

                            $stockSourceWarehouse = Stock::find()->where(['warehouse_id' => $modelsStockDistribution->source_warehouse_id,'item_id' => $modelsDistributedItem->item_id, 'uom_id' => $modelsDistributedItem->def_uom])->one();

                            $stockTargetWarehouse = Stock::find()->where(['warehouse_id' => $modelsStockDistribution->target_warehouse_id,'item_id' => $modelsDistributedItem->item_id, 'uom_id' => $modelsDistributedItem->def_uom])->one();

                            if( $stockSourceWarehouse != NULL )
                            {
                                $stockSourceWarehouse->quantity = $stockSourceWarehouse->quantity - $modelsDistributedItem->def_qty;

                                if($flag = $stockSourceWarehouse->save(false))
                                 {
                                    if($stockTargetWarehouse != NULL)
                                    {
                                        $stockTargetWarehouse->quantity = $stockTargetWarehouse->quantity + $modelsDistributedItem->def_qty;
                                        if(!($flag = $stockTargetWarehouse->save(false)))
                                        {
                                           Yii::$app->getSession()->setFlash('error',"canot save the stock target");
                                           $transaction->rollBack();
                                           return $this->redirect(['index']);
                                        }
                                    }else
                                    {
                                        $stockTargetWarehouse2 = Stock::find()->where(['warehouse_id' => $modelsStockDistribution->target_warehouse_id,'item_id' => $modelsDistributedItem->item_id])->one();
                                        if($stockTargetWarehouse2 != NULL)
                                        {
                                            $modelStockItemTarget->uom_id = $modelsDistributedItem->def_uom;
                                            $modelStockItemTarget->quantity = $modelsDistributedItem->def_qty;
                                            if(!($flag = $modelStockItemTarget->save(false)))
                                            {
                                                Yii::$app->getSession()->setFlash('error',"canot save the stock target");
                                                $transaction->rollBack();
                                                return $this->redirect(['index']);
                                            }
                                        }else
                                        {
                                            $modelStockItemTarget->warehouse_id = $modelsStockDistribution->target_warehouse_id;
                                            $modelStockItemTarget->item_id = $modelsDistributedItem->item_id;
                                            $modelStockItemTarget->uom_id = $modelsDistributedItem->def_uom;
                                            $modelStockItemTarget->quantity = $modelsDistributedItem->def_qty;
                                            if(!($falg = $modelStockItemTarget->save(false)))
                                            {
                                                Yii::$app->getSession()->setFlash('error',"canot save the stock target");
                                                $transaction->rollBack();
                                                return $this->redirect(['index']);
                                            }
                                        }

                                    }
                                }else
                                {
                                    Yii::$app->getSession()->setFlash('error',"can't update the source ware house");
                                    $transaction->rollBack();
                                    return $this->redirect(['index']);
                                }
                            }else
                            {

                                $transaction->rollBack();
								 Yii::$app->getSession()->setFlash('error',"item is not present in the source ware house");
                                return $this->redirect(['index']);
                            }

                       //-----end of updating stock of def uom------------------
                       //------updating stock for alt uom-----------------------
                            if($modelsDistributedItem->alt_uom != NULL && $modelsDistributedItem->alt_qty != NULL)
                            {
                                //$reportAlt = $modelsStock->getStockoperation($modelsStockDistribution->source_warehouse_id,$modelsStockDistribution->target_warehouse_id,$modelsDistributedItem->item_id,$modelsDistributedItem->alt_uom,$modelsDistributedItem->alt_qty);

                                $modelStockItem = new Stock();
                                $modelStockItemTarget = new Stock();

                                $stockSourceWarehouse = Stock::find()->where(['warehouse_id' => $modelsStockDistribution->source_warehouse_id,'item_id' => $modelsDistributedItem->item_id, 'uom_id' => $modelsDistributedItem->alt_uom])->one();

                                $stockTargetWarehouse = Stock::find()->where(['warehouse_id' => $modelsStockDistribution->target_warehouse_id,'item_id' => $modelsDistributedItem->item_id, 'uom_id' => $modelsDistributedItem->alt_uom])->one();

                                if( $stockSourceWarehouse != NULL )
                                {
                                    $stockSourceWarehouse->quantity = $stockSourceWarehouse->quantity - $modelsDistributedItem->alt_qty;

                                    if($flag = $stockSourceWarehouse->save(false))
                                     {
                                        if($stockTargetWarehouse != NULL)
                                        {
                                            $stockTargetWarehouse->quantity = $stockTargetWarehouse->quantity + $modelsDistributedItem->alt_qty;
                                            if(!($flag = $stockTargetWarehouse->save(false)))
                                            {
                                               Yii::$app->getSession()->setFlash('error',"canot save the stock target");
                                               $transaction->rollBack();
                                               return $this->render('create', [
                                                'modelsStockDistribution' => $modelsStockDistribution,
                                                'modelsDistributedItem' => (empty($modelsDistributedItem)) ? [new DistributedItem] : $modelsDistributedItem
                                                ]);
                                            }
                                        }else
                                        {
                                            $stockTargetWarehouse2 = Stock::find()->where(['warehouse_id' => $modelsStockDistribution->target_warehouse_id,'item_id' => $modelsDistributedItem->item_id])->one();
                                            if($stockTargetWarehouse2 != NULL)
                                            {
                                                $modelStockItemTarget->uom_id = $modelsDistributedItem->alt_uom;
                                                $modelStockItemTarget->quantity = $modelsDistributedItem->alt_qty;
                                                if(!($flag = $modelStockItemTarget->save(false)))
                                                {
                                                    Yii::$app->getSession()->setFlash('error',"canot save the stock target");
                                                    $transaction->rollBack();
                                                    return $this->render('create', [
                                                    'modelsStockDistribution' => $modelsStockDistribution,
                                                    'modelsDistributedItem' => (empty($modelsDistributedItem)) ? [new DistributedItem] : $modelsDistributedItem
                                                    ]);
                                                }
                                            }else
                                            {
                                                $modelStockItemTarget->warehouse_id = $modelsStockDistribution->target_warehouse_id;
                                                $modelStockItemTarget->item_id = $modelsDistributedItem->item_id;
                                                $modelStockItemTarget->uom_id = $modelsDistributedItem->alt_uom;
                                                $modelStockItemTarget->quantity = $modelsDistributedItem->alt_qty;
                                                if(!($falg = $modelStockItemTarget->save(false)))
                                                {
                                                    Yii::$app->getSession()->setFlash('error',"canot save the stock target");
                                                    $transaction->rollBack();
                                                    return $this->render('create', [
                                                    'modelsStockDistribution' => $modelsStockDistribution,
                                                    'modelsDistributedItem' => (empty($modelsDistributedItem)) ? [new DistributedItem] : $modelsDistributedItem
                                                    ]);
                                                }
                                            }

                                        }
                                    }else
                                    {
                                        Yii::$app->getSession()->setFlash('error',"can't update the source ware house");
                                        $transaction->rollBack();
                                        return $this->render('create', [
                                        'modelsStockDistribution' => $modelsStockDistribution,
                                        'modelsDistributedItem' => (empty($modelsDistributedItem)) ? [new DistributedItem] : $modelsDistributedItem
                                        ]);
                                    }
                                }else
                                {
                                    Yii::$app->getSession()->setFlash('error',"item is not present in the source ware house");
                                    $transaction->rollBack();
                                    return $this->render('create', [
                                    'modelsStockDistribution' => $modelsStockDistribution,
                                    'modelsDistributedItem' => (empty($modelsDistributedItem)) ? [new DistributedItem] : $modelsDistributedItem
                                    ]);
                                }
                            }
                       //-----------------end of updating alt uom-------

                            if (!($flag = $modelsDistributedItem->save(false))){
                                $transaction->rollBack();
                                Yii::$app->getSession()->setFlash('error','error in saving the distribution Item');
                                return $this->render('create', [
                                'modelsStockDistribution' => $modelsStockDistribution,
                                'modelsDistributedItem' => (empty($modelsDistributedItem)) ? [new DistributedItem] : $modelsDistributedItem
                                ]);
                            }
                        }
                    }
                    if ($flag)
                    {
                        $transaction->commit();
                        return $this->redirect(['view', 'id' => $modelsStockDistribution->id]);
                    }
                }catch (Exception $e)
                {
                    $transaction->rollBack();
                }
            }{
                Yii::$app->getSession()->setFlash("error","error in validation");
                return $this->render('create', [
            'modelsStockDistribution' => $modelsStockDistribution,
            'modelsDistributedItem' => (empty($modelsDistributedItem)) ? [new DistributedItem] : $modelsDistributedItem
        ]);
            }
        }else
        {
            return $this->render('create', [
            'modelsStockDistribution' => $modelsStockDistribution,
            'modelsDistributedItem' => (empty($modelsDistributedItem)) ? [new DistributedItem] : $modelsDistributedItem
            ]);
        }


    }

    /**
     * Updates an existing StockDistribution model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $modelsStockDistribution = $this->findModel($id);
        $modelsStockDistribution->status ="NEW";
        $modelsStockDistribution->stock_distribution_updated_by = Yii::$app->user->identity->username;
        $modelsStockDistribution->stock_distribution_updated_on = date('Y-m-d H:m:s');
        $modelsStockDistribution->stock_distribution_update_ops = "UPD";

        $modelsDistributedItem = $modelsStockDistribution->distributedItems;

        if ($modelsStockDistribution->load(Yii::$app->request->post())) {

            $oldIDs = ArrayHelper::map($modelsDistributedItem, 'id', 'id');
            $modelsDistributedItem = Model::createMultiple(DistributedItem::classname(), $modelsDistributedItem);
            Model::loadMultiple($modelsDistributedItem, Yii::$app->request->post());
            $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($modelsDistributedItem, 'id', 'id')));

            // ajax validation
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ArrayHelper::merge(
                    ActiveForm::validateMultiple($modelsDistributedItem),
                    ActiveForm::validate($modelsStockDistribution)
                );
            }

            // validate all models
            $valid = $modelsStockDistribution->validate();
            $valid = Model::validateMultiple($modelsDistributedItem) && $valid;

            if ($valid) {
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                    if ($flag = $modelsStockDistribution->save(false)) {
                        if (! empty($deletedIDs)) {
                            DistributedItem::deleteAll(['id' => $deletedIDs]);
                        }
                        foreach ($modelsDistributedItem as $modelsDistributedItem) {
                            $modelsDistributedItem->stock_distribution_id = $modelsStockDistribution->id;
                            if (! ($flag = $modelsDistributedItem->save(false))) {
                                $transaction->rollBack();
                                break;
                            }
                        }
                    }
                    if ($flag) {
                        $transaction->commit();
                        return $this->redirect(['view', 'id' => $modelsStockDistribution->id]);
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                }
            }
        }
        else {
            return $this->render('update', [
                'modelsStockDistribution' => $modelsStockDistribution,
                'modelsDistributedItem' => $modelsDistributedItem,
            ]);
        }

        return $this->render('update', [
            'modelsStockDistribution' => $modelsStockDistribution,
            'modelsDistributedItem' => (empty($modelsDistributedItem)) ? [new DistributedItem] : $modelsDistributedItem
        ]);
    }


    /**
     * Deletes an existing StockDistribution model.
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
     * Finds the StockDistribution model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return StockDistribution the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = StockDistribution::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

  //------------------------------------------------------------- function--------------------
    public function actionWarehouses($id)
    {
        $countItem = new Warehouse;
        $items = new Warehouse;
        $countItem = Warehouse::find()->where(['branch_id' => $id, 'warehouse_active_status' => "y"])->count();
        $items = Warehouse::find()->where(['branch_id' => $id, 'warehouse_active_status' => "y"])->all();
        if($countItem > 0)
            {
                foreach($items as $item )
                        {
                            echo '<option value="'.$item->id.'">'.$item->warehouse_name.'</option>';
                        }
            }
            else{
                "<option>-</option>";
            }
    }

    public function actionWarehousesfind($id)// function that use in _search.php
    {
        $countItem = new Warehouse;
        $items = new Warehouse;
        $branch = Branch::findOne(['branch_name' => $id]);
        $k= $branch->id;
            $countItem = Warehouse::find()->where(['branch_id' => $k])->count();
            $items = Warehouse::find()->where(['branch_id' => $k])->all();
            if($countItem > 0)
                {
                    foreach($items as $item )
                            {
                                echo '<option value="'.$item->id.'">'.$item->warehouse_name.'</option>';
                            }
                }
                else{
                    "<option>-</option>";
                }

    }


    public function actionUomdef($id)
        {


                             $ITEM = new Item; // varaible of item
                             $ITEM = Item::findOne($id);
                             $d_uom = Uom::findOne($ITEM->item_def_uom);
                              echo '<option value="'.$d_uom->id.'">'.$d_uom->uom_code.'</option>';


        }

   public function actionUomalt($id)
    {

        $ITEM = new Item; // varaible of item
        $ITEM = Item::findOne($id);
        $items = new Itemuom;   // varaible of itemuom
        $countItem = new Itemuom;
        $countItem = Itemuom::find()->where(['item_id' => $id])->count();
        $items = Itemuom::find()->where(['item_id' => $id])->all();
        if($countItem > 0)
            {
                foreach($items as $item )
                        {
                            $d_uom = Uom::findOne($item->uom_id);
                            if($item->uom_id != $ITEM->item_def_uom )
                            echo '<option value="'.$d_uom->id.'">'.$d_uom->uom_code.'</option>';

                        }
            }
        else{
            echo "<option> - </option>";

        }
    }



     public function actionItemselect($id)
        {

            $items = new Item;   // varaible of item
            $countItem = new Item;
            $countItem = Item::find()->where(['item_type_id' => $id, 'item_active_status' => "y"])->count();
            $items = Item::find()->where(['item_type_id' => $id, 'item_active_status' => "y"])->all();
            if($countItem > 0)
                {
                    foreach($items as $item )
                            {

                                echo '<option value="'.$item->id.'">'.$item->item_code.'</option>';
                            }
                }


        }


}
