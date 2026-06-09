<?php

namespace app\modules\setup\controllers;

use Yii;
use app\modules\setup\models\Driver;
use app\modules\setup\models\DriverSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * DriverController implements the CRUD actions for Driver model.
 */
class DriverController extends Controller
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
     * Lists all Driver models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new DriverSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Driver model.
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
     * Creates a new Driver model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Driver();

        if ($model->load(Yii::$app->request->post())) {
			$id = $this->randomID();
			$model->driver_id = 'DR' . $id;
			$model->auth_key = Yii::$app->security->generateRandomString();
			$model->password = md5($model->password);
			$model->save();
			
			//////////////////////////////
			/// INSERT row into the online database
			
			$driver = Yii::$app->db2->createCommand('INSERT INTO driver(id, driver_id, driver_name, driver_address, mobile_no, auth_key, password, status, assign_status) VALUES("'.$model->id.'", "'.$model->driver_id.'", "'.$model->driver_name.'", "'.$model->driver_address.'", "'.$model->mobile_no.'", "'.$model->auth_key.'", "'.$model->password.'", "'.$model->status.'", "'.$model->assign_status.'")');
			$test = $driver->execute();
			
			//////////////////////////////
			
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->renderAjax('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Driver model.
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
			
			$driver = Yii::$app->db2->createCommand('UPDATE driver SET driver_id = "'.$model->driver_id.'", driver_name = "'.$model->driver_name.'", driver_address = "'.$model->driver_address.'", mobile_no = "'.$model->mobile_no.'", auth_key = "'.$model->auth_key.'", status = "'.$model->status.'", assign_status = "'.$model->assign_status.'" WHERE id = "'.$model->id.'"');
			$test = $driver->execute();
			
			//////////////////////////////
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

	public function actionUpdatePassword($id) {
		$model = $this->findModel($id);
		if ($model->load(Yii::$app->request->post())) {
			$model->password = md5($model->passwordUpdate);
			$model->save();
			
			/// Update the online database
			
			$driver = Yii::$app->db2->createCommand('UPDATE driver SET password = "'.$model->password.'" WHERE id = "'.$model->id.'"');
			$test = $driver->execute();
			
			//////////////////////////////
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
			return $this->renderAjax('updatePassword', [
				'model' => $model,
			]);
		}
	}
	
    /**
     * Deletes an existing Driver model.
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
	
		$driver = Yii::$app->db2->createCommand('UPDATE driver SET status = "'.$model->status.'" WHERE driver_id = "'.$id.'"');
		$test = $driver->execute();
		//////////////////////////////
			
		return $this->redirect(['index']);
	
    }

    /**
     * Finds the Driver model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Driver the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Driver::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
	
	/**
	 * Generate a random id for the driver
	 */
	public function randomID($length = 4) {
		$chars = "0123456789";
		//abcdefghijklmnopqrstuvwxyz
		$id = substr( str_shuffle( $chars ), 0, $length );
		return $id;
	}
}
