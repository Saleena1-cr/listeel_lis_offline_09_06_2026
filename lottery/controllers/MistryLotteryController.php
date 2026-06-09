<?php

namespace app\modules\lottery\controllers;

use Yii;
use app\modules\lottery\models\MistryLottery;
use app\modules\lottery\models\MistryLotterySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * MistryLotteryController implements the CRUD actions for MistryLottery model.
 */
class MistryLotteryController extends Controller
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
     * Lists all MistryLottery models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new MistryLotterySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single MistryLottery model.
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
     * Creates a new MistryLottery model.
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

            $model = new MistryLottery();

            if ($model->load(Yii::$app->request->post())) {

                $model->start_date = date('Y-m-d', strtotime($model->start_date));
                $model->end_date = date('Y-m-d', strtotime($model->end_date));
                $model->next_lottery_date = date('Y-m-d', strtotime($model->next_lottery_date));

                if($model->save()) {
                    Yii::$app->session->setFlash('success', 'Successfully Added.');
                }else{
                    Yii::$app->session->setFlash('error', 'Fail to Add 1.');
                }
                return $this->redirect(['index']);
            }
                
            return $this->renderAjax('create', [
                'model' => $model,
            ]);
        }    

    }

    /**
     * Updates an existing MistryLottery model.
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
            $model->start_date = date('d-m-Y', strtotime($model->start_date));
            $model->end_date = date('d-m-Y', strtotime($model->end_date));
            $model->next_lottery_date = date('d-m-Y', strtotime($model->next_lottery_date));

            if ($model->load(Yii::$app->request->post())) {

                $model->start_date = date('Y-m-d', strtotime($model->start_date));
                $model->end_date = date('Y-m-d', strtotime($model->end_date));
                $model->next_lottery_date = date('Y-m-d', strtotime($model->next_lottery_date));

                if($model->save()) {
                    Yii::$app->session->setFlash('success', 'Successfully saved.');
                }else{
                    Yii::$app->session->setFlash('error', 'Fail to save.');
                }
                return $this->redirect(['index']);
            }

            return $this->renderAjax('update', [
                'model' => $model,
            ]);
        }    
    }

    /**
     * Deletes an existing MistryLottery model.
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
     * Finds the MistryLottery model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return MistryLottery the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = MistryLottery::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
