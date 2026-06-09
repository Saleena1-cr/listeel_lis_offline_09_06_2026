<?php

namespace app\modules\mistry\controllers;

use Yii;
use app\modules\mistry\models\Mistry;
use app\modules\mistry\models\MistryGrade;
use app\modules\mistry\models\MistryGradeSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * MistryGradeController implements the CRUD actions for MistryGrade model.
 */
class MistryGradeController extends Controller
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
     * Lists all MistryGrade models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new MistryGradeSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single MistryGrade model.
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
     * Creates a new MistryGrade model.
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

            $model = new MistryGrade();

            if ($model->load(Yii::$app->request->post())) {
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', ' Successfully Added.');
                }else{
                    Yii::$app->session->setFlash('error', ' Fail to Add.');
                }
                return $this->redirect(['index']);
            } else {
                return $this->renderAjax('_form', [
                    'model' => $model,
                    'restrict_inactive' => 1,
                ]);
            }
        }    
    }

    /**
     * Updates an existing MistryGrade model.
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

            // Restrict delete. Check for default grade. i.e id = 1
            $restrict_inactive = 1;
            $mistry_has_grade = Mistry::find()->where(['mistry_grade_id' => $id])->one();
            if($id == 1 || $mistry_has_grade){
                $restrict_inactive = 0;
            }

            if ($model->load(Yii::$app->request->post()) ) {

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', ' Successfully Updated.');
                }else{
                    Yii::$app->session->setFlash('error', ' Fail to Update.');
                }

                return $this->redirect(['index']);
            } else {
                return $this->renderAjax('_form', [
                    'model' => $model,
                    'restrict_inactive' => $restrict_inactive,
                ]);
            }
        }    
    }   

    /**
     * Deletes an existing MistryGrade model.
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
     * Finds the MistryGrade model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return MistryGrade the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = MistryGrade::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
