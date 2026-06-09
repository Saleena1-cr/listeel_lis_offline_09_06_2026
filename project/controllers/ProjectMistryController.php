<?php

namespace app\modules\project\controllers;

use Yii;
use app\modules\project\models\ClientDetails;
use app\modules\project\models\MistryOtp;
use app\modules\project\models\ProjectMistry;
use app\modules\project\models\ProjectMistrySearch;
use app\modules\project\models\ClientDetailsMistryProject;
use app\modules\setup\models\Customer;
// use app\modules\mistry\models\Mistry;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ProjectMistryController implements the CRUD actions for ProjectMistry model.
 */
class ProjectMistryController extends Controller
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
     * Lists all ProjectMistry models.
     * @return mixed
     */
    public function actionIndex($id)
    { 
        $projectModel = ClientDetailsMistryProject::findOne($id); 
        $customerModel = Customer::findOne($projectModel->customer_id); 
        $searchModel = new ProjectMistrySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $id);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'projectModel' => $projectModel,
            'customerModel' => $customerModel,
        ]);
    }

    /**
     * Displays a single ProjectMistry model.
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
     * Creates a new ProjectMistry model.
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

            $model = new ProjectMistry();

            $projectModel = ClientDetailsMistryProject::findOne($id); 
            $customerModel = Customer::findOne($projectModel->customer_id); 

            // Checking customer phone number exist or not
            if (!preg_match('/^[6-9]\d{9}$/', $customerModel->customer_phone)) {
                return '<h4 style="color:red;">Sorry, Customer Phone number not found for OTP verification !!! <h4>';
            }

             if ($model->load(Yii::$app->request->post())) {

                $model->client_details_project_id = $id;

                if($model->start_date != '')
                $model->start_date = date('Y-m-d', strtotime($model->start_date));

                if($model->end_date != '')
                $model->end_date = date('Y-m-d', strtotime($model->end_date));

                // Validate mistry already exist
                $mistry_exist = ProjectMistry::find()->where(['mistry_id' => $model->mistry_id, 'client_details_project_id' => $projectModel->id, 'status' => 1])->one();

                if(!$mistry_exist){
                    if ($model->save()) {
                        Yii::$app->session->setFlash('success', ' Successfully Added.');
                    }else{
                        Yii::$app->session->setFlash('error', ' Fail to Add.');
                    }
                    
                }else{
                    Yii::$app->session->setFlash('error', 'Mistery already Added.');
                }
                return $this->redirect(['index','id' => $id]);    

            } else {
                return $this->renderAjax('_form', [
                    'model' => $model,
                    'projectModel' => $projectModel,
                    'customerModel' => $customerModel,
                ]);
            }
        }    

    }

    /**
     * Updates an existing ProjectMistry model.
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
            if(is_null($model->end_date)){
                $model->end_date = '';
            }else{
                $model->end_date = date('d-m-Y', strtotime($model->end_date));
            }
            


            if ($model->load(Yii::$app->request->post())) {

                if($model->start_date != '')
                $model->start_date = date('Y-m-d', strtotime($model->start_date));

                if($model->end_date != '')
                $model->end_date = date('Y-m-d', strtotime($model->end_date));
                
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', ' Successfully Updated.');
                }else{
                    Yii::$app->session->setFlash('error', ' Fail to Update.');
                }
                return $this->redirect(Yii::$app->request->referrer);

            } else {
                return $this->renderAjax('update', [
                    'model' => $model,
                ]);
            }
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

    /**
     * Deletes an existing ProjectMistry model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    // public function actionDelete($id)
    // {
    //     $this->findModel($id)->delete();

    //     return $this->redirect(['index']);
    // }

    /**
     * Finds the ProjectMistry model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ProjectMistry the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */

    public function actionOtp(){

        $model = Yii::$app->request->post();
        if($model['cust_id']){
            $cust_id = $model['cust_id'];
            $customerModel = Customer::findOne($cust_id); 
            $mobile_number = $customerModel->customer_phone;
            $opt_code = rand(pow(10, 6-1), pow(10, 6)-1);
            
            $mistryOtp_model = new MistryOtp();

            $mistryOtp_model->phone = $mobile_number;
            $mistryOtp_model->otp = $opt_code; 

            $text = "OTP for Registration is ".$opt_code.".%0D%0ALIANDSONS ENTERPRISES";
            $sentOtpCode = $mistryOtp_model->sendSms($mobile_number,$text);
            // $sentOtpCode = true;
            if($sentOtpCode){

                if($mistryOtp_model->save(false)){
                    return json_encode(['success' => 'true', 'msg' => 'Otp sent Successfully']);
                }else{ 
                    return json_encode(['success' => 'false', 'msg' => 'Fail to save otp']);
                }

            }else{
                return json_encode(['success' => 'false', 'msg' => 'Fail to sent Otp']);
            }

            

        }else{
            return json_encode(['success' => 'false', 'msg' => 'Customer Number not found.']);
        }

        
    }

    public function actionVerifyOtp(){

        $model = Yii::$app->request->post();
        if($model['cust_id'] && $model['otp_val']){

            $customerModel = Customer::findOne($model['cust_id']); 

            $mobile_number = $customerModel->customer_phone;
            $opt_verify_code = $model['otp_val'];
            
            $mistryOtp_model =MistryOtp::find()->where(['phone' => $mobile_number, 'verified' => 0])->orderBy(['id' => SORT_DESC])->one();

            if($mistryOtp_model){
                if ($mistryOtp_model->otp == $opt_verify_code) {
                    
                    $mistryOtp_model->verified = 1;
                    if($mistryOtp_model->save(false)){
                        return json_encode(['success' => 'true', 'msg' => 'Otp verified Successfully']);
                    }else{ 
                        return json_encode(['success' => 'false', 'msg' => 'Fail to verified Otp']);
                    }

                }else{ 
                    return json_encode(['success' => 'false', 'msg' => 'Otp code verification fail.']);
                }
            }else{ 
                return json_encode(['success' => 'false', 'msg' => 'Otp code verification fail.']);
            }

        }else{
            return json_encode(['success' => 'false', 'msg' => 'OTP code not found.']);
        }
    }



    protected function findModel($id)
    {
        if (($model = ProjectMistry::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
