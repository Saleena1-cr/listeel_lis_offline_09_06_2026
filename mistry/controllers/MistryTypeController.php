<?php

namespace app\modules\mistry\controllers;

use Yii;
use app\modules\mistry\models\MistryType;
use app\modules\mistry\models\MistryTypeSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * MistryTypeController implements the CRUD actions for MistryType model.
 */
class MistryTypeController extends Controller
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
     * Lists all MistryType models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new MistryTypeSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single MistryType model.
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
     * Creates a new MistryType model.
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
           $model = new MistryType();

            if ($model->load(Yii::$app->request->post())) {
                
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', ' Successfully Added.');
                }else{
                    Yii::$app->session->setFlash('error', ' Fail to Add.');
                }
                return $this->redirect(['index']);

            } else { 
                return $this->renderAjax('create', [
                    'model' => $model,
                ]);
            }
        }
        
    }

    /**
     * Updates an existing MistryType model.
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

            if ($model->load(Yii::$app->request->post()) ) {

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', ' Successfully Updated.');
                }else{
                    Yii::$app->session->setFlash('error', ' Fail to Update.');
                }

                return $this->redirect(['index']);
            } else {
                return $this->renderAjax('update', [
                    'model' => $model,
                ]);
            }
        }    
    }

    /**
     * Deletes an existing MistryType model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->status = '0';
        if ($model->save()) {
            Yii::$app->session->setFlash('success', ' Successfully Inactivate.');
        }else{
            Yii::$app->session->setFlash('error', ' Fail to Inactivate.');
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the MistryType model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return MistryType the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = MistryType::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
