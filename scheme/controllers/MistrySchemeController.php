<?php

namespace app\modules\scheme\controllers;

use Yii;
use yii\helpers\ArrayHelper;
use app\modules\scheme\models\MistryScheme;
use app\modules\scheme\models\MistrySchemeReward;
use app\modules\scheme\models\MistrySchemeSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\scheme\models\Model;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * MistrySchemeController implements the CRUD actions for MistryScheme model.
 */
class MistrySchemeController extends Controller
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
     * Lists all MistryScheme models.
     * @return mixed
     */
    public function actionIndex()
    {       
        $searchModel = new MistrySchemeSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single MistryScheme model.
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
     * Creates a new MistryScheme model.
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

            $model = new MistryScheme();
            $modelSchemePrizes = [new MistrySchemeReward];

            if ($model->load(Yii::$app->request->post())) {

                $modelSchemePrizes = Model::createMultiple(MistrySchemeReward::classname());
                Model::loadMultiple($modelSchemePrizes, Yii::$app->request->post());

                $transaction = \Yii::$app->db2->beginTransaction();

                $flag = true;

                $model->start_date = date('Y-m-d', strtotime($model->start_date));
                $model->end_date = date('Y-m-d', strtotime($model->end_date));


                if ($flag = $model->save()) {

                    foreach ($modelSchemePrizes as $index => $modelSchemePrize) {
                        $modelSchemePrize->mistry_scheme_id  = $model->id;
                        
                        if(!empty(UploadedFile::getInstance($modelSchemePrize, "[{$index}]photo")))
                        {
                            
                            $modelSchemePrize->photo = UploadedFile::getInstance($modelSchemePrize, "[{$index}]photo");

                            // photo saving to online server start here

                            if (isset($modelSchemePrize->photo))
                            {
                                $url = Yii::$app->params['online_url']."/api/web/v1/mistryschemes/uploadfile";
                                $filename = $modelSchemePrize->photo->name;
                                $filedata = $modelSchemePrize->photo->tempName;
                                $filesize = $modelSchemePrize->photo->size;
                                if ($filedata != '')
                                {
                                    $headers = array();
                                    $headers[] = 'Content-Type: multipart/form-data';
                                    // $headers[] = 'Accept: application/json';
                                    $headers[] = 'token: 1234567890987654321 ';

                                    $postfields = array("photo" => curl_file_create($filedata), "filename" => $filename);
                                    $ch = curl_init();
                                    $options = array(
                                        CURLOPT_URL => $url,
                                        CURLOPT_HEADER => false,
                                        CURLOPT_POST => 1,
                                        CURLOPT_HTTPHEADER => $headers,
                                        CURLOPT_POSTFIELDS => $postfields,
                                        CURLOPT_INFILESIZE => $filesize,
                                        CURLOPT_RETURNTRANSFER => true
                                    ); // cURL options
                                    curl_setopt_array($ch, $options);
                                    $response = curl_exec($ch);
                                    if(!curl_errno($ch))
                                    {
                                        $info = curl_getinfo($ch);
                                        if ($info['http_code'] == 200){
                                            $response_arr = json_decode($response,true);
                                            $modelSchemePrize->photo = $response_arr['file_url'];
                                        }else{
                                            Yii::$app->session->setFlash('error', 'Fail to Photo.');
                                            $flag = false;
                                            print_r($response);die;
                                            break;
                                        }
                                    }
                                    else
                                    {
                                        // $errmsg = curl_error($ch);
                                        Yii::$app->session->setFlash('error', 'Fail to Photo.');
                                        $flag = false;
                                        break;
                                    }
                                    curl_close($ch);
                                }
                            }

                            // for saving in local
                            //photo upload
                            // $path = 'uploads/scheme/';
                            // FileHelper::createDirectory($path);
                            // $rnd_string = Yii::$app->security->generateRandomString(6);
                            // $modelSchemePrize->photo->saveAs($path. $rnd_string . date('Ymdhis') . '.' . $modelSchemePrize->photo->extension);

                            // $modelSchemePrize->photo = $path  .$rnd_string . date('Ymdhis') . '.' . $modelSchemePrize->photo->extension;
                        }else {
                          $modelSchemePrize->photo = null;
                        }

                        if(!$flag = $modelSchemePrize->save()) {
                            // $transaction->rollBack();
                            break;
                        }
                    }

                    if ($flag) {
                        $transaction->commit();
                        Yii::$app->session->setFlash('success', 'Successfully Added.');
                    }else{
                        $transaction->rollBack();
                        print_r($model->errors);die;
                        Yii::$app->session->setFlash('error', 'Fail to save 1.');
                    }
                    
                }else{
                    Yii::$app->session->setFlash('error', 'Fail to save 2.');
                }
                return $this->redirect(['index']);
            } 
            return $this->renderAjax('create', [
                'model' => $model,
                'modelSchemePrizes' => (empty($modelSchemePrizes)) ? [new MistrySchemeReward] : $modelSchemePrizes
            ]);
        }    

    }

    /**
     * Updates an existing MistryScheme model.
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
            $modelSchemePrizes = $model->mistrySchemeRewards;

            if ($model->load(Yii::$app->request->post())) { 

                $oldIDs = ArrayHelper::map($modelSchemePrizes, 'id', 'id');

                $modelSchemePrizes = Model::createMultiple(MistrySchemeReward::classname(), $modelSchemePrizes);
                Model::loadMultiple($modelSchemePrizes, Yii::$app->request->post());
                $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($modelSchemePrizes, 'id', 'id')));

                $flag = true;
                $transaction = \Yii::$app->db->beginTransaction();

                $model->start_date = date('Y-m-d', strtotime($model->start_date));
                $model->end_date = date('Y-m-d', strtotime($model->end_date));
                if ($flag = $model->save()) {

                    foreach ($modelSchemePrizes as $index => $modelSchemePrize) {
                        $modelSchemePrize->mistry_scheme_id  = $model->id;

                        if($modelSchemePrize->photo == ''){
                            $modelSchemePrize->photo = $modelSchemePrize->old_photo;
                        }
                        
                        if(!empty(UploadedFile::getInstance($modelSchemePrize, "[{$index}]photo")))
                        {   
                            $modelSchemePrize->photo = UploadedFile::getInstance($modelSchemePrize, "[{$index}]photo");
                            if (isset($modelSchemePrize->photo))
                            {  
                                $url = Yii::$app->params['online_url']."/api/web/v1/mistryschemes/uploadfile";
                                $filename = $modelSchemePrize->photo->name;
                                $filedata = $modelSchemePrize->photo->tempName;
                                $filesize = $modelSchemePrize->photo->size;
                                if ($filedata != '')
                                {
                                    $headers = array();
                                    $headers[] = 'Content-Type: multipart/form-data';
                                    // $headers[] = 'Accept: application/json';
                                    $headers[] = 'token: 1234567890987654321 ';

                                    $postfields = array("photo" => curl_file_create($filedata), "filename" => $filename);
                                    $ch = curl_init();
                                    $options = array(
                                        CURLOPT_URL => $url,
                                        CURLOPT_HEADER => false,
                                        CURLOPT_POST => 1,
                                        CURLOPT_HTTPHEADER => $headers,
                                        CURLOPT_POSTFIELDS => $postfields,
                                        CURLOPT_INFILESIZE => $filesize,
                                        CURLOPT_RETURNTRANSFER => true
                                    ); // cURL options
                                    curl_setopt_array($ch, $options);
                                    $response = curl_exec($ch); 
                                    if(!curl_errno($ch))
                                    {
                                        $info = curl_getinfo($ch);
                                        if ($info['http_code'] == 200){
                                            $response_arr = json_decode($response,true);
                                            $modelSchemePrize->photo = $response_arr['file_url'];
                                        }else{
                                            Yii::$app->session->setFlash('error', 'Fail to Photo.');
                                            $flag = false;
                                            break;
                                        }
                                    }
                                    else
                                    {
                                        // $errmsg = curl_error($ch);
                                        Yii::$app->session->setFlash('error', 'Fail to Photo.');
                                        $flag = false;
                                        break;
                                    }
                                    curl_close($ch);
                                }
                            }
                            //photo upload to local server
                            // $path = 'uploads/scheme/';
                            // FileHelper::createDirectory($path);
                            // $modelSchemePrize->photo = UploadedFile::getInstance($modelSchemePrize, "[{$index}]photo");
                            // $rnd_string = Yii::$app->security->generateRandomString(6);
                            // $modelSchemePrize->photo->saveAs($path. $rnd_string . date('Ymdhis') . '.' . $modelSchemePrize->photo->extension);

                            // $modelSchemePrize->photo = $path  .$rnd_string . date('Ymdhis') . '.' . $modelSchemePrize->photo->extension;
                        }else {
                          // $modelSchemePrize->photo = null;
                        }

                        if(!$flag = $modelSchemePrize->save()) {
                            $transaction->rollBack();
                            break;
                        }
                    }

                    if (!empty($deletedIDs)) {
                        MistrySchemeReward::deleteAll(['id' => $deletedIDs]);
                    }

                    if ($flag) {
                        $transaction->commit();
                        Yii::$app->session->setFlash('success', 'Successfully Added.');
                    }else{
                        $transaction->rollBack();
                        Yii::$app->session->setFlash('error', 'Fail to Add 1.');
                    }
                    
                }else{
                    Yii::$app->session->setFlash('error', 'Fail to Add 2.');
                }
                return $this->redirect(['index']);
            }

            $model->start_date = date('d-m-Y', strtotime($model->start_date));
            $model->end_date = date('d-m-Y', strtotime($model->end_date));
            return $this->renderAjax('update', [
                'model' => $model,
                'modelSchemePrizes' => (empty($modelSchemePrizes)) ? [new MistrySchemeReward] : $modelSchemePrizes
            ]);
        }    
    }

    /**
     * Deletes an existing MistryScheme model.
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
     * Finds the MistryScheme model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return MistryScheme the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = MistryScheme::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
