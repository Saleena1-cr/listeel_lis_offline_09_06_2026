<?php

namespace app\modules\project\controllers;

use Yii;
use app\modules\setup\models\Customer;
use app\modules\project\models\ClientDetails;
use app\modules\project\models\ClientDetailsMistryProject;
use app\modules\project\models\ClientDetailsMistryProjectSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ClientDetailsMistryProjectController implements the CRUD actions for ClientDetailsMistryProject model.
 */
class ClientDetailsMistryProjectController extends Controller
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
     * Lists all ClientDetailsMistryProject models.
     * @return mixed
     */
    public function actionIndex($id)
    {   
        $customerModel = Customer::findOne($id); 
        $searchModel = new ClientDetailsMistryProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $id);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'customerModel' => $customerModel,
        ]);
    }

    /**
     * Displays a single ClientDetailsMistryProject model.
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
     * Creates a new ClientDetailsMistryProject model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($id)
    {   
        $connected = @fsockopen("liandsons.com", 80); 
        if (!$connected){
            Yii::$app->getSession()->setFlash('error',"No Internet Connection");
            return $this->redirect(Yii::$app->request->referrer);
        } else {

            $model = new ClientDetailsMistryProject();

            if ($model->load(Yii::$app->request->post())) {

                $model->client_details_id = Customer::findOne($id)->online_id;
                $model->customer_id = $id;

                if($model->start_date != '')
                $model->start_date = date('Y-m-d', strtotime($model->start_date));

                if($model->end_date != '')
                $model->end_date = date('Y-m-d', strtotime($model->end_date));

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', ' Successfully Added.');
                }else{
                    Yii::$app->session->setFlash('error', ' Fail to Add.');
                }
                return $this->redirect(['index','id' => $id]);
            } else {
                return $this->renderAjax('create', [
                    'model' => $model,
                ]);
            }
        }    
    }

    /**
     * Updates an existing ClientDetailsMistryProject model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {   
        $connected = @fsockopen("liandsons.com", 80); 
        if (!$connected){
            Yii::$app->getSession()->setFlash('error',"No Internet Connection");
            return $this->redirect(Yii::$app->request->referrer);
        } else {

            $model = $this->findModel($id);

            if ($model->load(Yii::$app->request->post())) {

                if($model->start_date != '')
                $model->start_date = date('Y-m-d', strtotime($model->start_date));

                if($model->end_date != '')
                $model->end_date = date('Y-m-d', strtotime($model->end_date));

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', ' Successfully Added.');
                }else{
                    Yii::$app->session->setFlash('error', ' Fail to Add.');
                }
                return $this->redirect(['index','id' => $id]);
            } else {
                return $this->renderAjax('update', [
                    'model' => $model,
                ]);
            }
        }    
    }

    /**
     * Deletes an existing ClientDetailsMistryProject model.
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
     * Finds the ClientDetailsMistryProject model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ClientDetailsMistryProject the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ClientDetailsMistryProject::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
