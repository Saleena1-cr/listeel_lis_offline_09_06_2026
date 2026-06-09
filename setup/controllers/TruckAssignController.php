<?php

namespace app\modules\setup\controllers;

use Yii;
use app\modules\setup\models\TruckAssign;
use app\modules\setup\models\TruckAssignSearch;
use app\modules\setup\models\Driver;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TruckAssignController implements the CRUD actions for TruckAssign model.
 */
class TruckAssignController extends Controller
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
     * Lists all TruckAssign models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TruckAssignSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TruckAssign model.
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
     * Creates a new TruckAssign model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate2()
    {
        $model = new TruckAssign();

        if ($model->load(Yii::$app->request->post())) {
			$model->created_by = Yii::$app->user->identity->id;
			$model->created_date = date('Y-m-d H:i:s');
			$driver_id = $model->driver_id;
			$driver = Driver::findOne(['id' => $driver_id]);
			$driver->assign_status = 'yes';
			$driver->save(false);
			$model->save();
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }
	
	public function actionCreate()
    {
        $model = new TruckAssign();

        if ($model->load(Yii::$app->request->post())) {
			$valid = $model->validate();
			if ( $valid ) {
                $transaction = \Yii::$app->db->beginTransaction();
                try {
					$model->created_by = Yii::$app->user->identity->id;
					$model->created_date = date('Y-m-d H:i:s');
					
					if ( !( $flag = $model->save() ) ) {
						$transaction->rollBack();
						return $this->render('create', [
							'model' => $model,
						]);
					} 
					
					if ($flag) {
						$driver_id = $model->driver_id;
						$driver = Driver::findOne(['id' => $driver_id]);
						$driver->assign_status = 'yes';
						$driver->assign_id = $model->id;
						$driver->save(false);
						$transaction->commit();
						return $this->redirect(['view', 'id' => $model->id]);
					} else {
						$transaction->rollBack();
						return $this->render('create', [
							'model' => $model,
						]);
					}
				} catch (Exception $e) {
					$transaction->rollBack();
					return $this->render('create', [
						'model' => $model,
					]);
				}
			}    
        } else {
            return $this->renderAjax('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing TruckAssign model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
		$oldDriver = $model->driver_id;
        if ($model->load(Yii::$app->request->post())) {
			$model->save();
			$newDriver = $model->driver_id;
			if ( $oldDriver != $newDriver ) {
				// update the old driver columns
				$driver_id = $oldDriver;
				$driver = Driver::findOne(['id' => $driver_id]);
				$driver->assign_status = 'no';
				$driver->assign_id = '';
				$driver->save(false);
				
				// update the new driver columns
				$driver_id = $newDriver;
				$driver = Driver::findOne(['id' => $driver_id]);
				$driver->assign_status = 'yes';
				$driver->assign_id = $model->id;
				$driver->save(false);
			}
			
			if ( $model->status == '0' ) {
				$driver_id = $oldDriver;
				$driver = Driver::findOne(['id' => $driver_id]);
				$driver->assign_status = 'no';
				$driver->assign_id = '';
				$driver->save(false);
			}
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing TruckAssign model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
		$driver_id = $model->driver_id;
		$driver = Driver::findOne(['id' => $driver_id]);
		$driver->assign_status = 'no';
		$driver->assign_id = '';
		$driver->save(false);
		$model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the TruckAssign model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TruckAssign the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TruckAssign::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
