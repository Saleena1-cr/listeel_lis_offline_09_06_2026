<?php

namespace app\modules\mistry\controllers;

use Yii;
use app\modules\mistry\models\MistryGradeSetting;
use app\modules\mistry\models\MistryGradeSettingSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * MistryGradeSettingController implements the CRUD actions for MistryGradeSetting model.
 */
class MistryGradeSettingController extends Controller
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
     * Lists all MistryGradeSetting models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new MistryGradeSettingSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single MistryGradeSetting model.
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
     * Creates a new MistryGradeSetting model.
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

            $model = new MistryGradeSetting();

            if ($model->load(Yii::$app->request->post())) {

                if(count($model->product_type_id) > 0){

                    $counter = 0;
                    $transaction = Yii::$app->db->beginTransaction();
                    foreach ($model->product_type_id as $k => $product_type_id) {

                        // Check for already exist
                        $model_exist_check = MistryGradeSetting::find()->where(['mistry_grade_id' => $model->mistry_grade_id ])->andWhere(['product_type_id' => $product_type_id])->andwhere(['status' => 1 ])->one();
                        if($model_exist_check){
                            $model_grade_setting = $model_exist_check;
                        }else{
                            $model_grade_setting = new MistryGradeSetting();
                        }
                        
                        $model_grade_setting->mistry_grade_id = $model->mistry_grade_id;
                        $model_grade_setting->product_type_id = $product_type_id;
                        $model_grade_setting->no_of_unit = $model->no_of_unit[$k];

                        if($model_grade_setting->save()){
                            $counter++;
                        }
                    }

                    if($counter == count($model->product_type_id)){
                        $transaction->commit();
                        Yii::$app->session->setFlash('success', ' Successfully Added.');
                    }else{
                        $transaction->rollBack();
                        Yii::$app->session->setFlash('error', ' Fail to Add.');
                    }
                }

                return $this->redirect(['index']);

            } else {
                return $this->renderAjax('_form', [
                    'model' => $model,
                ]);
            }
        }    
    }

    public function actionAjaxUpdate(){

        if(Yii::$app->request->isAjax){
            $data = Yii::$app->request->post();
            $grade_id =  $data['data_id'];
            $return_array = ['status' => 'true', 'html' => $this->renderAjax('_form_ajax', ['grade_id' => $grade_id])];
            return json_encode($return_array);
        }else{
            return json_encode(['status' => 'false']);
        }
    }

    /**
     * Updates an existing MistryGradeSetting model.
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

                return $this->redirect(Yii::$app->request->referrer);
                
            } else {
                return $this->renderAjax('_form_update', [
                    'model' => $model,
                ]);
            }
        }    
    }

    /**
     * Deletes an existing MistryGradeSetting model.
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
     * Finds the MistryGradeSetting model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return MistryGradeSetting the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = MistryGradeSetting::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
