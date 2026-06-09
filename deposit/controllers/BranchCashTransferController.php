<?php

namespace app\modules\deposit\controllers;

use Yii;
use app\modules\deposit\models\BranchCashTransfer;
use app\modules\deposit\models\BranchCashTransferSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\distribution\models\Branch;

/**
 * BranchCashTransferController implements the CRUD actions for BranchCashTransfer model.
 */
class BranchCashTransferController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all BranchCashTransfer models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new BranchCashTransferSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single BranchCashTransfer model.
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
     * Creates a new BranchCashTransfer model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new BranchCashTransfer();

        if ($model->load(Yii::$app->request->post())) {
            $model->transfer_by = Yii::$app->user->id;
            //$model->received_by= Yii::$app->user->id;
            $model->transfer_date = date('Y-m-d H:i:s');
            $model->status = 'TRF';
            $model->save();
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    public function actionReceive($id)
    {
        //echo "dasdasd";die();
        $model = BranchCashTransfer::findOne($id);

        //if ($model->load(Yii::$app->request->post())) {
            //$model->transfer_by = Yii::$app->user->id;
            $model->received_by= Yii::$app->user->id;
            $model->received_date = date('Y-m-d H:i:s');
            $model->status = 'REC';
            $model->save();
            return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Updates an existing BranchCashTransfer model.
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
     * Deletes an existing BranchCashTransfer model.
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
     * Finds the BranchCashTransfer model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return BranchCashTransfer the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = BranchCashTransfer::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionFilter_branch($id)
	{

		$branchs = Branch::find()->where("id != ".$id." AND branch_active_status ='y' ")->all();
		//print_r($branchs);die();
		
		
		foreach($branchs as $branch )
				{

					echo '<option value="'.$branch->id.'">'.$branch->branch_name.'</option>';
				}
			


	}
	
	public function actionCancel($id)
    {
        //echo "dasdasd";die();
        $model = BranchCashTransfer::findOne($id);

        //if ($model->load(Yii::$app->request->post())) {
            //$model->transfer_by = Yii::$app->user->id;
            $model->received_by= Yii::$app->user->id;
            $model->received_date = date('Y-m-d H:i:s');
            $model->status = 'CAN';
            $model->save();
            return $this->redirect(['view', 'id' => $model->id]);
    }
}
