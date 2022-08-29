<?php

namespace app\modules\setup\controllers;

use Yii;
use app\modules\setup\models\Customer;
use app\modules\setup\models\CustomerSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;



use app\modules\setup\models\Groups;
use app\modules\setup\models\Ledgers;

/**
 * CustomerController implements the CRUD actions for Customer model.
 */
class CustomerController extends Controller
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
     * Lists all Customer models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CustomerSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Customer model.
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
     * Creates a new Customer model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Customer();
		$modelsLedgers = new Ledgers();
		$recievable = "Recievable";

		if(($modelsGroups  = Groups::findOne(['name'=> $recievable ])) != NULL ){
			$modelsLedgers->group_id = $modelsGroups->id ;
		}

		$model->customer_updated_on = date('Y-m-d H:m:s');
		$model->customer_update_ops = "CRT";
		$model->customer_updated_by = Yii::$app->user->identity->username;

        if ($model->load(Yii::$app->request->post())) {

        	$valid = $model->validate();

	        $transaction = \Yii::$app->db->beginTransaction();
			if($model->save(false)){
        	$modelsLedgers->name = $model->customer_name;
        	$modelsLedgers->code = $model->customer_no;
        	$modelsLedgers->op_balance = 0;
        	$modelsLedgers->op_balance_dc = "D";
        	$modelsLedgers->type = 0;
				if($modelsLedgers->save(false)){
					$transaction->commit();
	           		return $this->redirect(['view', 'id' => $model->id]);
				}
			}else {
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
     * Updates an existing Customer model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
		$modelsLedgers  = Ledgers::findOne(['code'=> $model->customer_no]);

		$model->customer_updated_on = date('Y-m-d H:m:s');
		$model->customer_update_ops = "UPD";
		$model->customer_updated_by = Yii::$app->user->identity->username;

        if ($model->load(Yii::$app->request->post()) ) {
            $transaction = \Yii::$app->db->beginTransaction();

        	if($model->save(false))
            {
        	$modelsLedgers->name = $model->customer_name;
			$modelsLedgers->code = $model->customer_no;
			if($modelsLedgers->save(false)){
                $transaction->commit();
                return $this->redirect(['view', 'id' => $model->id]);
            }
			}
            $transaction->rollBack();
            Yii::$app->getSession()->setFlash('error',"Error");
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Customer model.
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
     * Finds the Customer model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Customer the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Customer::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
