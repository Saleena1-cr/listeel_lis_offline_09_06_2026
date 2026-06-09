<?php

namespace app\modules\scheme\controllers;

use Yii;
use app\modules\mistry\models\Mistry;
use app\modules\scheme\models\MistryScheme;
use app\modules\scheme\models\MistrySchemeReward;
use app\modules\scheme\models\MistrySchemeEnrollment;
use app\modules\scheme\models\MistrySchemeEnrollmentSearch;
use app\modules\mistry\models\MistryPoint;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * MistrySchemeEnrollmentController implements the CRUD actions for MistrySchemeEnrollment model.
 */
class MistrySchemeEnrollmentController extends Controller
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


    public function actionIndex($id=null)
    {   
        $model_scheme = MistryScheme::findOne($id);
        $model_scheme_rewards = MistrySchemeReward::find()->where(['mistry_scheme_id' => $id])->all();
        $searchModel = new MistrySchemeEnrollmentSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $id);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model_scheme' => $model_scheme,
            'model_scheme_rewards' => $model_scheme_rewards,
        ]);
    }

    /**
     * Displays a single MistrySchemeEnrollment model.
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
     * Creates a new MistrySchemeEnrollment model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    // public function actionCreate()
    // {
    //     $model = new MistrySchemeEnrollment();

    //     if ($model->load(Yii::$app->request->post()) && $model->save()) {
    //         return $this->redirect(['view', 'id' => $model->id]);
    //     } else {
    //         return $this->render('create', [
    //             'model' => $model,
    //         ]);
    //     }
    // }

    public function actionCreate($id)
    {   
        $connected = @fsockopen("liandsons.com", 80); 
        if (!$connected){
            Yii::$app->getSession()->setFlash('error',"No Internet Connection");
            return $this->redirect(Yii::$app->request->referrer);
        } else {

            $model = new MistrySchemeEnrollment();

            $model_mistry_scheme = MistryScheme::findOne($id);

            //Calculate mistry point
            // $mistry_eligible_arr = Mistry::find()->select('mistry.id')->leftJoin('mistry_type', 'mistry_type.id = mistry.mistry_type_id')->where(['mistry.status' => 1])->andWhere(['mistry_type.can_enroll_scheme' => 1]);

            $mistry_points = MistryPoint::find()->asArray()->select('mistry_point.mistry_id, mistry.name as name, SUM(mistry_point.point) as point')->leftJoin('mistry', 'mistry.id = mistry_point.mistry_id')->where(['mistry_point.approval' => 'Pending'])->andWhere(['mistry_point.redeemed' => 0])->groupBy(['mistry_point.mistry_id'])->all(); 

            $mistry_point_arr = '';
            foreach ($mistry_points as $mistry_val) {
                
                // change point from mistry_scheme to mistry_scheme_reward cost_cp in API.
                if($model_mistry_scheme->point <= $mistry_val['point']){
                    $mistry_point_arr[] = $mistry_val;
                }
            }

             if ($model->load(Yii::$app->request->post())) {

                if(count($model->mistry_id) > 0){
                    $flag = 0;
                    $transaction = Yii::$app->db->beginTransaction();

                    foreach ($model->mistry_id as $k => $val) {

                        //Check mistry already added. then skip
                        $mistry_aready_check = MistrySchemeEnrollment::find()->where(['mistry_scheme_id' => $model->mistry_scheme_id,'mistry_id' => $val, 'status' => 1])->one();
                        if($mistry_aready_check){
                            $flag++;
                            continue;
                        }

                        $model_mistry_scheme_insert = new MistrySchemeEnrollment();
                        $model_mistry_scheme_insert->mistry_scheme_id = $model->mistry_scheme_id;
                        $model_mistry_scheme_insert->mistry_id = $val;
                        if($model_mistry_scheme_insert->save(false)) {
                            $flag++;
                        }
                    }

                    if($flag == count($model->mistry_id)) {
                         $transaction->commit();
                        Yii::$app->session->setFlash('success', ' Successfully Added.');
                    }else{
                        $transaction->rollBack();
                        Yii::$app->session->setFlash('error', ' Fail to Add.');
                    }

                }else {
                    Yii::$app->session->setFlash('error', 'Please select mistry to add. Fail to Add.');
                }
                    
                return $this->redirect(['index','id' => $id]);    

            } else {

                $model->mistry_scheme_id = $id;
                return $this->renderAjax('_form', [
                    'model' => $model,
                    'model_mistry_scheme' => $model_mistry_scheme,
                    'mistry_point_arr' => $mistry_point_arr,
                ]);
            }
        }    

    }

    /**
     * Updates an existing MistrySchemeEnrollment model.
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
     * Deletes an existing MistrySchemeEnrollment model.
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
     * Finds the MistrySchemeEnrollment model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return MistrySchemeEnrollment the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = MistrySchemeEnrollment::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionRemove($id)
    {   
        $connected = @fsockopen("liandsons.com", 80); 
        if (!$connected){
            Yii::$app->getSession()->setFlash('error',"No Internet Connection");
            return $this->redirect(Yii::$app->request->referrer);
        } else {

            $model = $this->findModel($id);
            $model->status = 0;
            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', ' Successfully Deleted.');
            }else{
                Yii::$app->session->setFlash('error', ' Fail to Delete.');
            }
            return $this->redirect(Yii::$app->request->referrer);
        }    
    }

    public function actionCollect($id)
    {   
        $connected = @fsockopen("liandsons.com", 80); 
        if (!$connected){
            Yii::$app->getSession()->setFlash('error',"No Internet Connection");
            return $this->redirect(Yii::$app->request->referrer);
        } else {

            $model = $this->findModel($id);
            $model->collected = 1;
            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', ' Successfully Collected.');
            }else{
                Yii::$app->session->setFlash('error', ' Fail to Collect.');
            }
            return $this->redirect(Yii::$app->request->referrer);
        }    
    }
}
