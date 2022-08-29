<?php

namespace app\modules\setup\controllers;

use Yii;
use app\modules\setup\models\Supplier;
use app\modules\setup\models\SupplierSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

use app\modules\setup\models\Groups;
use app\modules\setup\models\Ledgers;

/**
 * SupplierController implements the CRUD actions for Supplier model.
 */
class SupplierController extends Controller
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
     * Lists all Supplier models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SupplierSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Supplier model.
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
     * Creates a new Supplier model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Supplier();
		$modelsLedgers = new Ledgers();
		$recievable = "Payable";

		if(($modelsGroups  = Groups::findOne(['name'=> $recievable ])) != NULL ){
			$modelsLedgers->group_id = $modelsGroups->id ;
		}


	    $model->supplier_updated_on = date('Y-m-d H:m:s');
		$model->supplier_update_ops = "CRT";
		$model->supplier_updated_by = Yii::$app->user->identity->username;

        if ($model->load(Yii::$app->request->post())) {

        	$valid = $model->validate();

	        $transaction = \Yii::$app->db->beginTransaction();
			if($model->save(false)){
			$group = Groups::FindOne(['code' => 'PAYABLE']);
        	$modelsLedgers->name = $model->supplier_name;
        	$modelsLedgers->code = $model->supplier_code;
        	$modelsLedgers->op_balance = 0;
			$modelsLedgers->group_id = $group->id;
        	$modelsLedgers->op_balance_dc = "D";
        	$modelsLedgers->type = 0;
				if($modelsLedgers->save(false)){
					$transaction->commit();
	           		return $this->redirect(['view', 'id' => $model->id]);
				}else{
                    $transaction->rollBack();
                }
			}else {
                    $transaction->rollBack();
		            return $this->render('create', [
		                'model' => $model,
		            ]);
		        }
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Supplier model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
		$modelsLedgers  = Ledgers::findOne(['code'=> $model->supplier_code]);

	    $model->supplier_updated_on = date('Y-m-d H:m:s');
		$model->supplier_update_ops = "UPD";
		$model->supplier_updated_by = Yii::$app->user->identity->username;


        if ($model->load(Yii::$app->request->post()) && $model->save()) {
			$modelsLedgers->code = $model->supplier_code;		// newly added by sushil (4feb19)
        	$modelsLedgers->name = $model->supplier_name;
			$modelsLedgers->save();
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Supplier model.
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
     * Finds the Supplier model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Supplier the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */

    protected function findModel($id)
    {
        if (($model = Supplier::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
