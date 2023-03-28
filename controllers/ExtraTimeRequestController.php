<?php

namespace app\controllers;

use Yii;
use app\models\ExtraTimeRequest;
use app\models\ExtraTimeRequestSearch;
use app\models\UserLoginLock;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
date_default_timezone_set("Asia/Calcutta");
/**
 * ExtraTimeRequestController implements the CRUD actions for ExtraTimeRequest model.
 */
class ExtraTimeRequestController extends Controller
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
     * Lists all ExtraTimeRequest models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ExtraTimeRequestSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionUserRequest()
    {
        $searchModel = new ExtraTimeRequestSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index_user', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ExtraTimeRequest model.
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
     * Creates a new ExtraTimeRequest model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new ExtraTimeRequest();

        if ($model->load(Yii::$app->request->post())) {

            $model->user_id = Yii::$app->user->id;
            $model->created_on = date('Y-m-d H:i:s');
            if($model->save()){
                Yii::$app->session->setFlash('success', 'Successfully Requested');
            }else{
                Yii::$app->session->setFlash('danger', 'Fail to request.');
            }
            return $this->redirect(Yii::$app->request->referrer);
        } else {
            return $this->renderAjax('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing ExtraTimeRequest model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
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

    /**
     * Deletes an existing ExtraTimeRequest model.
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
     * Finds the ExtraTimeRequest model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ExtraTimeRequest the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */

    public function actionApprove($id)
    {
        $model = $this->findModel($id);
        $flag = false;
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $model->status = '1';
            if($flag = $model->save()){
                $userLock_model = UserLoginLock::find()->where(['user_id' => $model->user_id])->andWhere(['=','date(login_time)',date('Y-m-d',strtotime($model->created_on))])->one();
                if($userLock_model){
                    $userLock_model->extra_time = $userLock_model->extra_time + $model->extra_time; 
                    if($flag && $userLock_model->save()){
                        $flag = true;
                    }else{
                        $flag = false;
                    }
                }else{
                    // $flag = false;
                    Yii::$app->session->setFlash('danger', 'Fail to Approved. User Lock unavailable.');
                    return $this->redirect(Yii::$app->request->referrer);
                }
                
            }

            if($flag){
                $transaction->commit();
                Yii::$app->session->setFlash('success', 'Successfully Approved');
            }else{
                $transaction->rollBack();    
                Yii::$app->session->setFlash('danger', 'Fail to Approved.');
            }

        } catch (Exception $e) {
            // Roll back the transaction if any operation fails
            $transaction->rollBack();
            Yii::$app->session->setFlash('danger', 'Fail to Approved.');
        } 
        return $this->redirect(Yii::$app->request->referrer);
    }

    public function actionReject($id)
    {
        $model = $this->findModel($id);
        $model->status = '2';
        if($model->save()){
            Yii::$app->session->setFlash('success', 'Successfully Reject');
        }else{
            Yii::$app->session->setFlash('danger', 'Fail to Reject.');
        }
        return $this->redirect(Yii::$app->request->referrer);
    }

    protected function findModel($id)
    {
        if (($model = ExtraTimeRequest::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
