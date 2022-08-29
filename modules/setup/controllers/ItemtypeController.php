<?php

namespace app\modules\setup\controllers;

use Yii;
use app\modules\setup\models\Itemtype;
use app\modules\setup\models\ItemtypeSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * ItemtypeController implements the CRUD actions for Itemtype model.
 */
class ItemtypeController extends Controller
{
    public function behaviors()
    {
           $behaviors['access'] = [
           'class' => AccessControl::className(),
           'rules' => [
                 [
                       'allow' => true,
                       'roles' => ['@'],
                       'matchCallback' => function ($rule, $action) {

                       $module      = Yii::$app->controller->module->id;
                       $action      = Yii::$app->controller->action->id;
                       $controller  = Yii::$app->controller->id;
                       $route       = "$module/$controller/$action";

                       $post = Yii::$app->request->post();
                       if (\Yii::$app->user->can($route)) {
                             return true;
                        }
                        }
                 ],
             ],
           ];
		    return $behaviors;

    }

    /**
     * Lists all Itemtype models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ItemtypeSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Itemtype model.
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
     * Creates a new Itemtype model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Itemtype();

		// assingning value to the variable

		$model->item_type_updated_on = date('Y-m-d H:m:s');
		$model->item_type_update_ops = "CRT";
		$model->item_type_updated_by = Yii::$app->user->identity->username;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Itemtype model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

		// assingning value to the variable

		$model->item_type_updated_on = date('Y-m-d H:m:s');
		$model->item_type_update_ops = "UPD";
		$model->item_type_updated_by = Yii::$app->user->identity->username;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Itemtype model.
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
     * Finds the Itemtype model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Itemtype the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Itemtype::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
	
	public function actionInsertType() {
		$types = Itemtype::findAll();
		foreach ( $types as $type ) {
			$sales = Yii::$app->db2->createCommand('INSERT INTO product_type SET ( name, description ) VALUES ( "'.$type->item_type.'", "'.$type->item_type_desc.'" )');
			$test = $sales->execute();
			if ( $test ) {
				echo 'boom';
			} else {
				echo 'foos';
			}
		}
		return true;  //INSERT INTO `tbl_user` (`name`, `email`) VALUES (:name, :email)
	}
}
