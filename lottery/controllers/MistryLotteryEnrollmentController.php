<?php

namespace app\modules\lottery\controllers;

use Yii;
use app\modules\lottery\models\MistryLottery;
use app\modules\lottery\models\MistryLotteryEnrollment;
use app\modules\lottery\models\MistryLotteryEnrollmentSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * MistryLotteryEnrollmentController implements the CRUD actions for MistryLotteryEnrollment model.
 */
class MistryLotteryEnrollmentController extends Controller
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
     * Lists all MistryLotteryEnrollment models.
     * @return mixed
     */
    public function actionIndex($id=null)
    {   
        $model_lottery = MistryLottery::findOne($id);
        $searchModel = new MistryLotteryEnrollmentSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams,$id);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model_lottery' => $model_lottery,
        ]);
    }

    /**
     * Displays a single MistryLotteryEnrollment model.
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
     * Creates a new MistryLotteryEnrollment model.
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

            $model = new MistryLotteryEnrollment();

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'model' => $model,
                ]);
            }
        }    
    }

    public function actionSpinLottery($id = null)
    {   
        $connected = @fsockopen("liandsons.com", 80); 
        if (!$connected){
            Yii::$app->getSession()->setFlash('error',"No Internet Connection");
            return $this->redirect(Yii::$app->request->referrer);
        } else {

            $model_lottery = MistryLottery::findOne($id);
            $model = new MistryLotteryEnrollment();

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } 

            return $this->render('spin-form2', [
                'model' => $model,
                'model_lottery' => $model_lottery,
            ]);
        }    
    }
    /**
     * Updates an existing MistryLotteryEnrollment model.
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

    public function actionWinner()
    {   
        if(Yii::$app->request->isAjax && $data = Yii::$app->request->post()){

            $lottery_id =  $data['lottery_id'];
            $phase_no =  $data['phase_no'];
            $mistery_id =  $data['mistery_id'];
            $amount =  $data['amount'];

            $model = MistryLotteryEnrollment::find()->where(['mistry_lottery_id' => $data['lottery_id'], 'mistry_id' => $data['mistery_id'], 'status' => 1])->one();
            $model->phase = $data['phase_no'];
            $model->win = '1';
            $model->reward_amount = $data['amount'];
            $model->lottery_date = date('Y-m-d h:m:i');

            if($model->save()){
                return json_encode(['status' => 'true']);
            }else{ 
                return json_encode(['status' => 'false']);
            }

        }else{
            return json_encode(['status' => 'false']);
        }
    }

    /**
     * Deletes an existing MistryLotteryEnrollment model.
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
     * Finds the MistryLotteryEnrollment model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return MistryLotteryEnrollment the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = MistryLotteryEnrollment::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
