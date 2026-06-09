<?php

namespace app\modules\sales\controllers;

use Yii;
use app\modules\sales\models\Reserve;
use app\modules\sales\models\Reserveditem;
use app\modules\sales\models\reserveSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use app\modules\sales\models\Item;
use app\modules\sales\models\Uom;
use app\modules\sales\models\Model;
use app\modules\sales\models\Counter;

/**
 * ReserveController implements the CRUD actions for Reserve model.
 */
class ReserveController extends Controller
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
     * Lists all Reserve models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ReserveSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Reserve model.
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
     * Creates a new Reserve model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $reserve = new Reserve();
		$reserved_item = [new Reserveditem];
		$counter_reserve = new Counter();
		$counter_reserved_item = new Counter();
		
        if ($reserve->load(Yii::$app->request->post())) {

            $reserved_item = Model::createMultiple(Reserveditem::classname());
            Model::loadMultiple($reserved_item, Yii::$app->request->post());

            // validate all models
            $valid = $reserve->validate();
            $valid = Model::validateMultiple($reserved_item) && $valid;

            if ($valid) {
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                	$counter_reserve=Counter::findOne("reserve");
		            $counter_reserve->value = $counter_reserve->value+1;
		            $reserve->id = $counter_reserve->value;
					$reserve->save(false);
					$counter_reserve->save(false);
                    foreach ($reserved_item as $item) 
                    	{
	                	$counter_reserved_item=Counter::findOne("reserved_item");
			            $counter_reserved_item->value = $counter_reserved_item->value+1;
			            $item->id = $counter_reserved_item->value;
                        $item->reserved_id = $reserve->id;
                        $item->save(false);
						$counter_reserved_item->save(false);
                        }
                  	$transaction->commit();
                    return $this->redirect(['view', 'id' => $reserve->id]);
                    }
                catch (Exception $e) {
                    $transaction->rollBack();
                }
            }
			else {
		        return $this->render('create', [
		            'reserve' => $reserve,
		            'reserved_items' =>$reserved_item,
		        ]);
			}
        }

        return $this->render('create', [
            'reserve' => $reserve,
            'reserved_item' => (empty($reserved_item)) ? [new Reserveditem] : $reserved_item
        ]);

/*
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
*/		
		
    }

    /**
     * Updates an existing Reserve model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $reserve = $this->findModel($id);
		$counter_reserved_item= new Counter();	

			//$salesorder = Salesorder::findOne($id);
        	$reserved_item = $reserve->reservedItems;
		
		//$salesorder->sales_order_status = 'SUB';
			
        if($reserve->load(Yii::$app->request->post()))
        	{
        	$oldIDs = ArrayHelper::map($reserved_item, 'id', 'id');
			$reserved_item = Model::createMultiple(Reserveditem::classname());
            Model::loadMultiple($reserved_item, Yii::$app->request->post());
			$deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($reserved_item, 'id', 'id')));
			
            $valid = $reserve->validate();
            $valid = Model::validateMultiple($reserved_item) && $valid;
            //$valid = $salesitem->validate() && $valid;
            if ($valid)
            	{            	
                $transaction = \Yii::$app->db->beginTransaction();
                try {
					if (! empty($deletedIDs)) {
                            Reserveditem::deleteAll(['id' => $deletedIDs]);
                        }
					
                	//start for reserve....
                    if($reserve->branch_id=="")
	            		{
	            		$reserve->branch_id = 1;
	            		}
                    $reserve->save(false);
                	//End for salesorder....
                
                    foreach ($reserved_item as $r_item) 
                    	{
                    	$r_item->reserved_id = $reserve->id;
                    	if($r_item->id == "")
							{
		                	$counter_reserved_item=Counter::findOne("reserved_item");
				            $counter_reserved_item->value = $counter_reserved_item->value+1;
				            $r_item->id = $counter_reserved_item->value;
							$counter_reserved_item->save(false);
							$r_item->save(false);
	                        }
						else
							{
							$r_item->update(false);
							}
						}
           	      	$transaction->commit();
                  	return $this->redirect(['view', 'id' =>$reserve->id]);
                	}
                catch (Exception $e) {
                    $transaction->rollBack();
                	}
            	}
			else
				{
				//invalid data....
            	return $this->render('create', [
            	    'reserve' => $reserve,
            	    'reserved_item' => $reserved_item,
            		]);
				}
            }
        else {
        	//render to default page when data is not set...............
            return $this->render('create', [
                'reserve' => $reserve,
                'reserved_item' => (empty($reserved_item)) ? [new Reserveditem] : $reserved_item,            
            ]);
        }
    }




    public function actionUomlist($id)
    {
		if($item = Item::findOne($id))
			{
			if($d_uom = Uom::findOne($item->item_def_uom))
				{
				echo '<option value="'.$d_uom->id.'" selected="select">'.$d_uom->uom_code.'</option>';
				}
			else {
				echo "";
				}
			}
    }
	
	
    /**
     * Deletes an existing Reserve model.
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
     * Finds the Reserve model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Reserve the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Reserve::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
