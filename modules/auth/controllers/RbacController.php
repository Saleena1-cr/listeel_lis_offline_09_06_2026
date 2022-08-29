<?php

namespace app\modules\auth\controllers;

use Yii;
use app\modules\auth\models\AuthItem;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * RbacController implements the CRUD actions for AuthItem model.
 */
class RbacController extends Controller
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
     * Lists all AuthItem models.
     * @return mixed
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => AuthItem::find(),
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single AuthItem model.
     * @param string $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new AuthItem model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new AuthItem();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->name]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing AuthItem model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->name]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing AuthItem model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }
	
	public function actionCreate_permission()
     {
        $auth = Yii::$app->authManager;
        
		// Index
        $index = $auth->createPermission('setup/warehouse/index');
        $index->description = 'create a warehouse index';
        $auth->add($index);
        
        
        $create = $auth->createPermission('setup/warehouse/create');
        $create->description = 'create warehouse';
        $auth->add($create);
        
        $view = $auth->createPermission('setup/warehouse/view');
        $view->description = 'view warehouse';
        $auth->add($view);
        
        $update = $auth->createPermission('setup/warehouse/update');
        $update->description = 'update warehouse';
        $auth->add($update);
        
        $delete = $auth->createPermission('setup/warehouse/delete');
        $delete->description = 'delete warehouse';
        $auth->add($delete);
    
   }
	   
	// Create role
     public function actionCreate_role()
     {
         $auth = Yii::$app->authManager;
      // User -> index/create/view
      // Admin -> {User} and update/delete -> index/create/view/update/delete
        
		
		$index = $auth->createPermission('setup/warehouse/index');
		$create = $auth->createPermission('setup/warehouse/create');
		$view = $auth->createPermission('setup/warehouse/view');
			
		$update = $auth->createPermission('setup/warehouse/update');
		$delete = $auth->createPermission('setup/warehouse/delete');
		
		

			
		// add "user" role and give this role the "createPost" permission
		$user = $auth->createRole('user');
		//$auth->add($user);
		$auth->addChild($user, $index);
		$auth->addChild($user, $create);
		$auth->addChild($user, $view);
			
		// add "admin" role and give this role the "updatePost" permission
		// as well as the permissions of the "user" role
		$admin = $auth->createRole('admin');
		//$auth->add($admin);
		//$auth->addChild($admin, $user);
		$auth->addChild($admin, $update);
		$auth->addChild($admin, $delete);
    }

	   
	     // User assigment
	 public function actionAssignment()
     {
       $auth = Yii::$app->authManager;
    
       $user = $auth->createRole('user');
       $admin = $auth->createRole('admin');
    
       $auth->assign($user, 2);
       $auth->assign($admin, 1);
      }



    /**
     * Finds the AuthItem model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return AuthItem the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = AuthItem::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
