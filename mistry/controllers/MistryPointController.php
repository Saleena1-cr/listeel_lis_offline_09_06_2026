<?php

namespace app\modules\mistry\controllers;

use Yii;
use app\modules\mistry\models\MistryPoint;
use app\modules\mistry\models\MistryPointSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * MistryPointController implements the CRUD actions for MistryPoint model.
 */
class MistryPointController extends Controller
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
     * Lists all MistryPoint models.
     * @return mixed
     */
    public function actionIndex($id)
    {
        $searchModel = new MistryPointSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams,$mistry_id = $id);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'mistry_id' => $id,
        ]);
    }

    /**
     * Displays a single MistryPoint model.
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
     * Creates a new MistryPoint model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {   
        $connected = @fsockopen("liandsons.com", 80); 
        if (!$connected){
            Yii::$app->getSession()->setFlash('error',"No Internet Connection");
            return $this->redirect(Yii::$app->request->referrer);
        } else {

            $model = new MistryPoint();

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'model' => $model,
                ]);
            }
        }    
    }

    /**
     * Updates an existing MistryPoint model.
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

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                ]);
            }
        }    
    }

    /**
     * Deletes an existing MistryPoint model.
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
     * Finds the MistryPoint model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return MistryPoint the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = MistryPoint::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionApproveStatus($id)
    {   
        $connected = @fsockopen("liandsons.com", 80); 
        if (!$connected){
            Yii::$app->getSession()->setFlash('error',"No Internet Connection");
            return $this->redirect(Yii::$app->request->referrer);
        } else {

        $model = $this->findModel($id);

            if ($model->load(Yii::$app->request->post())) {
                if($model->approval == 'Approved'){
                    $model->approval_taken_by = Yii::$app->user->identity->username;
                    $model->approval_taken_date = date('Y-m-d');
                }
                $model->ticket_point = (int)$model->ticket_point;
                $model->original_ticket_point = (int)$model->original_ticket_point;
                if($model->save()){
                    Yii::$app->session->setFlash('success', 'Successfully save.');
                }else{
                    Yii::$app->session->setFlash('error', 'Fail to save.');
                }
                return $this->redirect(Yii::$app->request->referrer);
            } else { 
                return $this->renderAjax('status_form', [
                    'model' => $model
                ]);
            }
        }    
    }

    public function actionRedeemStatus($id)
    {   
        $connected = @fsockopen("liandsons.com", 80); 
        if (!$connected){
            Yii::$app->getSession()->setFlash('error',"No Internet Connection");
            return $this->redirect(Yii::$app->request->referrer);
        } else {

            $model = $this->findModel($id);

            if ($model->load(Yii::$app->request->post())) {
                $model->redeemed_date = date('Y-m-d');
                if($model->save()){
                    Yii::$app->session->setFlash('success', 'Successfully save.');
                }else{
                    Yii::$app->session->setFlash('error', 'Fail to save.');
                }
                return $this->redirect(Yii::$app->request->referrer);
            } else { 
                return $this->renderAjax('redeem_form', [
                    'model' => $model
                ]);
            }
        }    
    }
}
