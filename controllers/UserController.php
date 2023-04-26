<?php

namespace app\controllers;

use Yii;
use app\models\ChangePassword;
use app\models\User;
use app\models\search\UserSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\ForbiddenHttpException;
use app\models\UserLoginLock;
use app\models\UserBranch;
use app\modules\distribution\models\Branch;
/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends Controller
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
     * Lists all User models.
     * @return mixed
     */
    public function actionIndex()
    {
        if(Yii::$app->user->can('admin'))
          {
                    $searchModel = new UserSearch();
                $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

                return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                ]);
          }else{
             Yii::$app->getSession()->setFlash('error', 'Sorry, you are not allowed to access this.');
              throw new ForbiddenHttpException;
          }

    }

	 public function actionChange_password()
    {

		$model = new ChangePassword();
        $user = new User();
		$user = Yii::$app->user->identity;
		//$loadedPost = $user->load(Yii::$app->request->post());
        //$user->username = Yii::$app->user->identity->username;

        if($model->load(Yii::$app->request->post())&& $model->validate())
		{
		 $user->password = $model->newPassword;
		 
		 $finger = $model->newPasswordConfirm;
		 
		 $usernme = $user->attributes['username'];
		 
		 $c = mysqli_connect('localhost','root','','lis2023');
		 mysqli_query($c,"UPDATE USER set finger = '$finger' WHERE username = '$usernme'");
		 $user->save(false);
		 
		Yii::$app->session->setFlash('success','You have successfully changed your password');
		// Yii::$app->getSession()->setFlash('success', 'You have successfully changed your password.');

         return $this->goBack();

		}

			 return $this->render('change_password', [
             'model' => $model,
        ]);
    }


     public function actionReset_password($id)
    {
        if(Yii::$app->user->can('admin'))
          {
                 $user =  $this->findModel($id);
                $user->password = "1234567";

                if($user->save()){
                            Yii::$app->session->setFlash('success',' Successfully Reset  password to 1234567');
                            return $this->goBack();
                        }else{
                             Yii::$app->getSession()->setFlash('success', 'SORRY! Unable to reset your password.');
                             return $this->redirect(['index']);

                        }
          }else{
               Yii::$app->getSession()->setFlash('error', 'Sorry, you are not allowed to access this.');
              throw new ForbiddenHttpException;
          }
    }

    /**
     * Displays a single User model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        // $branch = Branch::findOne(['id' => Yii::$app->user->identity->branchs]);
        $user_branch = Yii::$app->db->createCommand("SELECT branch_id FROM user_branch where user_id = " . $model->id)->queryOne();
        $branch = Branch::findOne($user_branch['branch_id']);
        $model->branch_name = $branch->branch_name;
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new User model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new User();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $modelUserBranch = UserBranch::findOne(['user_id' => $model->id]);
        
        if($modelUserBranch == null){
            Yii::$app->session->setFlash('error',' Branch have not been set');
            $modelUserBranch = new UserBranch();
            $modelUserBranch->user_id = $model->id;
        }

        if ($model->load(Yii::$app->request->post()) && $modelUserBranch->load(Yii::$app->request->post())) {
           // Yii::$app->session->getFlash();
			$finger = $model->attributes['finger'];
		 
			$usernme = $model->attributes['username'];
           
           $model->password_hash = Yii::$app->security->generatePasswordHash($finger);
           
			if($model->save() && $modelUserBranch->save())
			{
				 $c = mysqli_connect('localhost','root','','lis2023');
				 mysqli_query($c,"UPDATE USER set finger = '$finger' WHERE username = '$usernme'");
			}
           
			return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
                'modelUserBranch' => $modelUserBranch,
            ]);
        }
    }

    public function actionUpdatestatus($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
			if($model->save()) Yii::$app->session->setFlash('success', 'Successfully updated!');
            else Yii::$app->session->setFlash('danger', 'Failed to update!');
           
			return $this->redirect(Yii::$app->request->referrer);
        } else {
            return $this->renderAjax('update_status', [
                'model' => $model,
            ]);
        }
    }

    public function actionUpdatebiometricid($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
			if($model->save()) Yii::$app->session->setFlash('success', 'Successfully updated!');
            else Yii::$app->session->setFlash('danger', 'Failed to update!');
           
			return $this->redirect(Yii::$app->request->referrer);
        } else {
            return $this->renderAjax('update_biometric_id', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing User model.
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
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    //----------------------------------------------------------------------------------------

    public function actionBack()
    {
        return $this->redirect(['index']);
    }

     public function actionBranch($id)
    {
        $model = $this->findModel($id);
        $modelUserBranch = new UserBranch();
        $modelUserBranch->user_id = $model->id;

        if ($modelUserBranch->load(Yii::$app->request->post()) && $modelUserBranch->save()) {
            return $this->redirect(['admin/assignment/view', 'id' => $modelUserBranch->user_id]);
        } else {
            return $this->render('branch', [
                'model' => $model,
                'modelUserBranch' => $modelUserBranch,
            ]);
        }
    }

    // public function actionLoginAs($id)
    // {   
    //     $user = $this->findModel($id);
    //     if($user) {

    //         $alreadyLogin = UserLoginLock::find()->where(['user_id' => $id])->andWhere(['=','date(login_time)',date('Y-m-d')])->exists();

    //         if($alreadyLogin == false){ 
    //            $loginlock_model = new UserLoginLock();
    //             $loginlock_model->user_id = $id;
    //             $loginlock_model->login_time = date('Y-m-d H:i:s');
    //             if($loginlock_model->save()){
    //                 Yii::$app->user->login($user, false);
    //                 return $this->redirect(['site/index']);
    //             }else{
    //                 Yii::$app->session->setFlash('danger','Fail to Login');
    //                 return $this->redirect(['index']);
    //             }
    //         }else{
    //             Yii::$app->user->login($user, false);
    //             return $this->redirect(['site/index']);
    //         }
            
    //     }else{
    //         Yii::$app->session->setFlash('danger','Fail to Login');
    //         return $this->redirect(['index']);
    //     }    
        
    // }

    public function actionLoginAs($id)
    {   
        $user = $this->findModel($id);
        if($user) {
            Yii::$app->user->login($user, false);
            return $this->redirect(['site/index']);
        }else{
            Yii::$app->session->setFlash('danger','Fail to Login');
            return $this->redirect(['index']);
        }    
    }
}
