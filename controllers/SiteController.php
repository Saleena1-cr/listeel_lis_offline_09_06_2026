<?php
namespace app\controllers;


use Yii;

use app\models\User;
use app\models\LoginForm;
use app\models\AdminLogin;
use app\models\PasswordForm;
use app\models\PasswordResetRequestForm;
use app\models\ResetPasswordForm;
use app\models\SignupForm;
use app\models\ContactForm;
use yii\base\InvalidParamException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;
use app\modules\sales\models\Salesorder;
use app\modules\purchase\models\PurchaseOrder;

class SiteController extends Controller
{
    public function behaviors()
    {
        /*return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];*/
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout', 'signup', 'adminLogin'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['logout','changepassword'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                    'login-as' => ['post'],
                ],
            ],
        ];

    }

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    public function actionIndex()
    {
       /* if (Yii::$app()->user->isGuest)
        {
        $this->redirect(Yii::$app()->createUrl('site/login'));
        }
        else*/
        $model = new Salesorder();
        $model->month = date('Y-m');
        $model->month1 = date('Y-m');
        $y = date('Y',strtotime($model->month));
        $m = date('m',strtotime($model->month));
        $d=cal_days_in_month(CAL_GREGORIAN,$m,$y);
        $weekly_graph_data='';
        $weekly_sales_data='';
        $weekly_branch_sales_data='';
        $j=0;
        for($i = 1; $i <= 5; $i++)
        {

                $j=$j+1;
                $date1 =$y."-".$m."-".$j;
                $j=$j+5;
                $date2 =$y."-".$m."-".$j;
                if($i==5)
                {
                    $date2 =$y."-".$m."-".$d;
                }

                $date1=date('Y-m-d',strtotime($date1));
                $date2=date('Y-m-d',strtotime($date2));
                //echo $date1."=======".$date2."<br>";
                
                $sales[$i] = Salesorder::find()->where(['between','created_date',$date1,$date2])->andwhere(['!=','sales_order_status','CAN'])->sum('sales_order_net_total');

                $purchase[$i] = PurchaseOrder::find()->where(['between','purchase_order_date',$date1,$date2])->andwhere(['!=','purchase_order_status','CAN'])->sum('purchase_order_amount');

                $branch_sales[$i] = Salesorder::find()->where(['between','created_date',$date1,$date2])->andwhere(['!=','sales_order_status','CAN'])->andwhere(['branch_id'=> Yii::$app->user->identity->branchs])->sum('sales_order_net_total');

               

                $sales[$i]=$sales[$i]?$sales[$i]:0;
                $purchase[$i]=$purchase[$i]?$purchase[$i]:0;
                $branch_sales[$i]=$branch_sales[$i]?$branch_sales[$i]:0;

                $weekly_graph_data.='["'.$this->ordinal($i).'",'.$sales[$i].','.$purchase[$i].'],';

                $weekly_sales_data.='["'.$this->ordinal($i).'",'.$sales[$i].'],';                

                $weekly_branch_sales_data.='["'.$this->ordinal($i).'",'.$branch_sales[$i].'],';
                //echo"<pre>";print_r($sales);die();
            }
            // /echo"<pre>";print_r($sales);die();
       
                if((Yii::$app->request->post('search1'))=='search1')
                    {
                        if ($model->load(Yii::$app->request->post()))
                        {
                        //echo "<pre>";print_r($model);die();
                        $y = date('Y',strtotime($model->month));
                        $m = date('m',strtotime($model->month));
                        $d=cal_days_in_month(CAL_GREGORIAN,$m,$y);
                        $weekly_graph_data='';
                        $j=0;
                        for($i = 1; $i <= 5; $i++)
                        {

                                $j=$j+1;
                                $date1 =$y."-".$m."-".$j;
                                $j=$j+5;
                                $date2 =$y."-".$m."-".$j;
                                if($i==5)
                                {
                                    $date2 =$y."-".$m."-".$d;
                                }

                                $date1=date('Y-m-d',strtotime($date1));
                                $date2=date('Y-m-d',strtotime($date2));
                                //echo $date1."=======".$date2."<br>";
                                
                                $sales_s1[$i] = Salesorder::find()->where(['between','created_date',$date1,$date2])->andwhere(['!=','sales_order_status','CAN'])->sum('sales_order_net_total');

                                $purchase_s1[$i] = PurchaseOrder::find()->where(['between','purchase_order_date',$date1,$date2])->andwhere(['!=','purchase_order_status','CAN'])->sum('purchase_order_amount');

                                $sales_s1[$i]=$sales_s1[$i]?$sales_s1[$i]:0;
                                $purchase_s1[$i]=$purchase_s1[$i]?$purchase_s1[$i]:0;

                                $weekly_graph_data.='["'.$this->ordinal($i).'",'.$sales_s1[$i].','.$purchase_s1[$i].'],';
                                
                        } 

                        $model->month=$model->month;
                        $model->month1=$model->month1;
                        //$model->month1=$model->month1;
                        return $this->render('index',
                           ['model' => $model,
                             'weekly_graph_data' => $weekly_graph_data,
                             'weekly_sales_data' => $weekly_sales_data,
                             'weekly_branch_sales_data' => $weekly_branch_sales_data,
                             'sales'=>$sales,
                             'purchase'=>$purchase,
                             'branch_sales'=>$branch_sales,
                             'sales_s1'=>$sales_s1,
                             'purchase_s1'=>$purchase_s1,
                             'branch_sales'=>$branch_sales,
                         ]);
                    }

                    }

                    else if((Yii::$app->request->post('search'))=='search')
                    {

                        if ($model->load(Yii::$app->request->post()))
                        {
                        
                        $y = date('Y',strtotime($model->month1));
                        $m = date('m',strtotime($model->month1));
                        $d=cal_days_in_month(CAL_GREGORIAN,$m,$y);
                        $weekly_sales_data='';
                        $weekly_branch_sales_data='';
                        $j=0;
                        for($i = 1; $i <= 5; $i++)
                        {
                                $j=$j+1;
                                $date1 =$y."-".$m."-".$j;
                                $j=$j+5;
                                $date2 =$y."-".$m."-".$j;
                                if($i==5)
                                {
                                    $date2 =$y."-".$m."-".$d;
                                }

                                $date1=date('Y-m-d',strtotime($date1));
                                $date2=date('Y-m-d',strtotime($date2));

                                $sales_s1[$i] = Salesorder::find()->where(['between','created_date',$date1,$date2])->andwhere(['!=','sales_order_status','CAN'])->sum('sales_order_net_total');

                                $branch_sales[$i] = Salesorder::find()->where(['between','created_date',$date1,$date2])->andwhere(['!=','sales_order_status','CAN'])->andwhere(['branch_id'=> Yii::$app->user->identity->branchs])->sum('sales_order_net_total');


                                if($model->branch_n)
                                {
                                    
                                     $sales_s1[$i] = Salesorder::find()->where(['between','created_date',$date1,$date2])->andwhere(['!=','sales_order_status','CAN'])->andwhere(['branch_id'=> $model->branch_n])->sum('sales_order_net_total');
                                }
                                /*echo "<pre>";
                                print_r($branch_sales[2]);
                                die();*/
                                $sales_s1[$i]=$sales_s1[$i]?$sales_s1[$i]:0;
                                $branch_sales[$i]=$branch_sales[$i]?$branch_sales[$i]:0;

                                $weekly_sales_data.='["'.$this->ordinal($i).'",'.$sales_s1[$i].'],';               

                                $weekly_branch_sales_data.='["'.$this->ordinal($i).'",'.$branch_sales[$i].'],';

                                
                        } 
                        
                        $model->month=$model->month;
                        $model->month1=$model->month1;
                        //echo"<pre>";print_r($weekly_branch_sales_data);die();
                        //echo"<pre>";print_r($model);die();
                        return $this->render('index',
                            ['model' => $model,
                             'weekly_graph_data' => $weekly_graph_data,
                             'weekly_sales_data' => $weekly_sales_data,
                             'weekly_branch_sales_data' => $weekly_branch_sales_data,
                             'sales'=>$sales_s1,
                             'purchase'=>$purchase,
                             'branch_sales'=>$branch_sales,
                             'sales_s1'=>$sales,
                             'purchase_s1'=>$purchase,
                             'branch_sales'=>$branch_sales,
                         ]);

                    }
                
                    }
                    return $this->render('index',
                    ['model' => $model,
                         'weekly_graph_data' => $weekly_graph_data,
                         'weekly_sales_data' => $weekly_sales_data,
                         'weekly_branch_sales_data' => $weekly_branch_sales_data,
                         'sales'=>$sales,
                         'purchase'=>$purchase,
                         'branch_sales'=>$branch_sales,
                         'sales_s1'=>$sales,
                         'purchase_s1'=>$purchase,
                         'branch_sales'=>$branch_sales,
                    ]);

    }

    public function ordinal($number) 
    {
        $ends = array('th','st','nd','rd','th','th','th','th','th','th');
        if ((($number % 100) >= 11) && (($number%100) <= 13))
            return $number. 'th';
        else
            return $number. $ends[$number % 10];
    }

        public function actionLogin()
    {
        if (!\Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionLoginAsList() {
        $users = User::find()->asArray()->select('id, username')->where(['!=', 'id', Yii::$app->user->id])->orderBy('username ASC')->all();

        return $this->render('login-as-list', [
            'users' => $users
        ]);
    }

    public function actionLoginAs($user_id) {
        $user = User::findOne($user_id);
        if($user) {
            // Yii::$app->user->logout();
            Yii::$app->user->login($user);
        }
        return $this->redirect(['index']);
    }
    
    public function actionAdmin_login()
    {
        $model = new AdminLogin();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }
        return $this->render('admin_login', [
            'model' => $model,
        ]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    public function actionAbout()
    {
        return $this->render('about');
    }

    public function actionSignup()
    {

        if(Yii::$app->user->can('admin'))
          {
                $model = new SignupForm();
                if ($model->load(Yii::$app->request->post())) {
                   if ($user = $model->signup()) {
                       // if (Yii::$app->getUser()->login($user)) {
                        if($user != null){
                            return $this->redirect(['user/branch', 'id' => $user->id]);
                        }
                        //}
                    }
                }

                return $this->render('signup', [
                    'model' => $model,
                ]);
          }else{
                 Yii::$app->getSession()->setFlash('error', 'Sorry, you are not allowed to access this.');
              throw new ForbiddenHttpException;
          }
    }

    public function actionRequestPasswordReset()
    {
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->getSession()->setFlash('success', 'Check your email for further instructions.');

                return $this->goHome();
            } else {
                Yii::$app->getSession()->setFlash('error', 'Sorry, we are unable to reset password for email provided.');
            }
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    public function actionResetPassword($token)
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidParamException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->getSession()->setFlash('success', 'New password was saved.');

            return $this->goHome();
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

}
