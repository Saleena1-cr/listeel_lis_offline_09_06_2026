<?php

namespace app\modules\mistry\controllers;

use Yii;
use app\modules\mistry\models\Mistry;
use app\modules\mistry\models\MistrySearch;
use app\modules\mistry\models\MistryGrade;
use app\modules\mistry\models\MistryType;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\setup\models\ItemSearch;
use app\modules\setup\models\CustomerSearch;

/**
 * MistryController implements the CRUD actions for Mistry model.
 */
class MistryController extends Controller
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
     * Lists all Mistry models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new MistrySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Mistry model.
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
     * Creates a new Mistry model.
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

            $model = new Mistry();
            
            if(!MistryGrade::findOne(1)){
                Yii::$app->session->setFlash('error', 'Please create Mistry-Grade first.');
                return $this->redirect(['index']);
            }
            if(!MistryType::findOne(1)){
                Yii::$app->session->setFlash('error', 'Please create Mistry-Type first.');
                return $this->redirect(['index']);
            }

            if ($model->load(Yii::$app->request->post())) { 
                $model->auth_key = Yii::$app->security->generateRandomString(60);

                if($model->product_type_ids){
                    $model->product_type_ids = json_encode($model->product_type_ids);
                }else{
                    $model->product_type_ids = null;
                }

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
     * Updates an existing Mistry model.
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

                if($model->product_type_ids){
                    $model->product_type_ids = json_encode($model->product_type_ids);
                }else{
                    $model->product_type_ids = null;
                }
                
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', ' Successfully Updated.');
                }else{
                    Yii::$app->session->setFlash('error', ' Fail to Update.');
                }
                return $this->redirect(['index']);

            } else {
                return $this->renderAjax('create', [
                    'model' => $model,
                ]);
            }
        }    
    }

    public function actionItemPoints() {
        $searchModel = new ItemSearch();
        $searchModel->item_active_status = 'y';
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('item-points', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionProjects() {
        $searchModel = new CustomerSearch();
        $searchModel->customer_active_status = 'y';
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('projects', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Finds the Mistry model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Mistry the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Mistry::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
