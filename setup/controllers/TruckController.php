<?php

namespace app\modules\setup\controllers;

use Yii;
use app\modules\setup\models\Truck;
use app\modules\setup\models\TruckAssign;
use app\modules\setup\models\TruckSearch;
use app\modules\sales\models\Counter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TruckController implements the CRUD actions for Truck model.
 */
class TruckController extends Controller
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
     * Lists all Truck models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TruckSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Truck model.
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
     * Creates a new Truck model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Truck();

        if ($model->load(Yii::$app->request->post())) {
			$counter = Counter::findOne("truck_counter");
			$counter->value = $counter->value + 1;
			$counterTruck = $counter->value;
			if ( $counterTruck < 10 ) {
				$counterTruck = '000'.$counterTruck;
			} else if ( $counterTruck < 100 ) {
				$counterTruck = '00'.$counterTruck;
			} else if ( $counterTruck < 1000 ) {
				$counterTruck = '0'.$counterTruck;
			} 
			$counterTruck = 'TRK' . $counterTruck;
			$model->truck_id = $counterTruck;
			$model->created_by = Yii::$app->user->identity->id;
			$model->created_date = date('Y-m-d H:i:s');
			$counter->save(false);
			$model->save(false);
			
			//////////////////////////////
			/// INSERT the data on the online database
			
			$truck = Yii::$app->db2->createCommand('INSERT INTO truck(id, truck_id, owner, registration_no, body_type, engine_no, chassis_no, fuel_type, status, created_by, created_date) VALUES("'.$model->id.'", "'.$model->truck_id.'", "'.$model->owner.'", "'.$model->registration_no.'", "'.$model->body_type.'", "'.$model->engine_no.'", "'.$model->chassis_no.'", "'.$model->fuel_type.'", "A", "'.$model->created_by.'", "'.$model->created_date.'")');
			$test = $truck->execute();
			
			//////////////////////////////
			
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->renderAjax('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Truck model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
			//////////////////////////////
			/// Update the online database
			
			$truck = Yii::$app->db2->createCommand('UPDATE truck SET truck_id = "'.$model->truck_id.'", owner = "'.$model->owner.'", registration_no = "'.$model->registration_no.'", body_type = "'.$model->body_type.'", engine_no = "'.$model->engine_no.'", chassis_no = "'.$model->chassis_no.'", fuel_type = "'.$model->fuel_type.'", created_by = "'.$model->created_by.'", created_date = "'.$model->created_date.'" WHERE id = '.$model->id);
			$test = $truck->execute();

            return $this->redirect(['view', 'id' => $model->id]);
            
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Truck model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
		$model->status = '0';
		$model->save();
		
		/// Delete the row on the online database
	
		$truck = Yii::$app->db2->createCommand('UPDATE truck SET status = "'.$model->status.'" WHERE truck_id = "'.$id.'"');
		$test = $truck->execute();
		//////////////////////////////
			
		return $this->redirect(['index']);
			
    }

    /**
     * Finds the Truck model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Truck the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Truck::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
