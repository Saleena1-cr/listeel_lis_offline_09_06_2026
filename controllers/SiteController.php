<?php
namespace app\controllers;

date_default_timezone_set("Asia/Calcutta");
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
use app\models\UserLoginLock;
use app\modules\setup\models\Settings;
use yii\helpers\ArrayHelper;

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

        $this->loginLockProcess();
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
                
                $sales[$i] = Salesorder::find()->where(['between','created_date',$date1,$date2])->andwhere(['!=','sales_order_status','CAN'])->andwhere(['NOT',['LIKE', 'sales_order_no','OPEN']])->sum('sales_order_net_total');

                $purchase[$i] = PurchaseOrder::find()->where(['between','purchase_order_date',$date1,$date2])->andwhere(['!=','purchase_order_status','CAN'])->sum('purchase_order_amount');

                $branch_sales[$i] = Salesorder::find()->where(['between','created_date',$date1,$date2])->andwhere(['!=','sales_order_status','CAN'])->andwhere(['NOT',['LIKE', 'sales_order_no','OPEN']])->andwhere(['branch_id'=> Yii::$app->user->identity->branchs])->sum('sales_order_net_total');

               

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
                                
                                $sales_s1[$i] = Salesorder::find()->where(['between','created_date',$date1,$date2])->andwhere(['!=','sales_order_status','CAN'])->andwhere(['NOT',['LIKE', 'sales_order_no','OPEN']])->sum('sales_order_net_total');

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

                                $sales_s1[$i] = Salesorder::find()->where(['between','created_date',$date1,$date2])->andwhere(['!=','sales_order_status','CAN'])->andwhere(['NOT',['LIKE', 'sales_order_no','OPEN']])->sum('sales_order_net_total');

                                $branch_sales[$i] = Salesorder::find()->where(['between','created_date',$date1,$date2])->andwhere(['!=','sales_order_status','CAN'])->andwhere(['NOT',['LIKE', 'sales_order_no','OPEN']])->andwhere(['branch_id'=> Yii::$app->user->identity->branchs])->sum('sales_order_net_total');


                                if($model->branch_n)
                                {
                                    
                                     $sales_s1[$i] = Salesorder::find()->where(['between','created_date',$date1,$date2])->andwhere(['!=','sales_order_status','CAN'])->andwhere(['NOT',['LIKE', 'sales_order_no','OPEN']])->andwhere(['branch_id'=> $model->branch_n])->sum('sales_order_net_total');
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
            $this->loginLockProcess();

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
            $this->loginLockProcess();

            return $this->goBack();
        }
        return $this->render('admin_login', [
            'model' => $model,
        ]);
    }

    public function actionLogout()
    {
        $user_id = Yii::$app->user->id;

        if ($user_id != 1) {
            $cash_unclosed_exists = UserLoginLock::find()->where(['user_id' => $user_id, 'cash_closing_status' => '0'])->andWhere(['date(login_time)' => date('Y-m-d')])->exists();
            if ($cash_unclosed_exists) {
                Yii::$app->session->setFlash('danger', 'You have not entered cash closing yet! Please create cash closing before logging out!');
                return $this->redirect(['/reporting/default/salesorder']);
            }

            Yii::$app->db->createCommand("INSERT INTO logout_logs (user_id) VALUES (".$user_id.")")->execute();
        }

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

    public function actionTest($date=null, $item=null) {
        $warehouses = \yii\helpers\ArrayHelper::map(\app\modules\distribution\models\Warehouse::find()->all(), 'id', 'warehouse_name');
        $items = \yii\helpers\ArrayHelper::map(\app\modules\distribution\models\Item::find()->all(), 'id', 'item_desc');
        $sql1 = "SELECT DATE (updated_date) as updated_date1, item_id, warehouse_id, 'AUDT', SUM(quantity_added) AS qty from stock_audit";
        $sql2 = "SELECT DATE(updated_date) as updated_date2, itm_id, warehouse_id,  SUM(itm_qty) AS qty from stock_rep_new";
        if($date && $item) {
            $sql1.= " WHERE DATE (updated_date)='$date' AND item_id=$item";
        } else if($date) {
            $sql1.= " WHERE DATE (updated_date)='$date'";
            $sql2.= " WHERE DATE (updated_date)='$date'";
        } else if($item) {
            $sql1.= " WHERE item_id=$item";
            $sql2.= " WHERE itm_id=$item";
        }
        $sql1.= " GROUP BY updated_date1, item_id, warehouse_id ORDER BY updated_date1, item_id, warehouse_id";
        $sql2.= " GROUP BY DATE (updated_date), itm_id, warehouse_id ORDER BY DATE (updated_date), itm_id, warehouse_id";
        $data1 = Yii::$app->db->createCommand($sql1)->queryAll();
        $data2 = Yii::$app->db->createCommand($sql2)->queryAll();
        $max1 = count($data1);
        $max2 = count($data2);
        $max = $max1>$max2 ? $max1 : $max2;

        $str = '<table class="table table-bordered">';
        $d1 = $d2 = 0;
        for ($i=0; $i < $max; $i++) { 
            if(!isset($data1[$d1])) {
                $str.= '<tr><td>End of data 1</td></tr>'; break;
            } else if(!isset($data2[$d2])) {
                $str.= '<tr><td>End of data 2</td></tr>'; break;
            }
            $date_1 = $data1[$d1]['updated_date1'];
            $date_2 = $data2[$d2]['updated_date2'];
            $w_1 = $data1[$d1]['warehouse_id'];
            $w_2 = $data2[$d2]['warehouse_id'];
            $item_1 = $data1[$d1]['item_id'];
            $item_2 = $data2[$d2]['itm_id'];
            $qty_1 = $data1[$d1]['qty'];
            $qty_2 = $data2[$d2]['qty'];
            if($date_1 > $date_2) {
                $d2++;
                continue;
            } else if($date_1 < $date_2) {
                $d1++;
                continue;
            }
            // dates are equal
            if($w_1==$w_2 && $item_1==$item_2) {
                if($qty_1!=$qty_2) {
                    $ww = isset($warehouses[$w_1]) ? $warehouses[$w_1] : $w_1;
                    $ii = isset($items[$item_1]) ? $items[$item_1] : $item_1;
                    $str.= '<tr><td>'.$date_1.'</td><td>'.$ww.'</td><td><a href="index.php?r=site/check&i='.$item_1.'&d='.$date_1.'" target="_blank">'.$ii.'</a></td><td>Qty1: '.$qty_1.'</td><td>Qty2: '.$qty_2.'</td></tr>';
                }
                $d1++; $d2++;
            } else {
                $d2++;
            }
        }

        $str.= '</table>';

        return $this->render('test', [
            'str' => $str,
            'date' => $date,
            'item' => $item,
            'items' => $items
        ]);
    }

    // same as actionTest but without GROUP BY
    public function actionTest2($date=null, $item=null) {
        $warehouses = \yii\helpers\ArrayHelper::map(\app\modules\distribution\models\Warehouse::find()->all(), 'id', 'warehouse_name');
        $items = \yii\helpers\ArrayHelper::map(\app\modules\distribution\models\Item::find()->all(), 'id', 'item_desc');
        $sql1 = "SELECT DATE (updated_date) as updated_date1, item_id, warehouse_id, 'AUDT', quantity_added AS qty from stock_audit";
        $sql2 = "SELECT DATE(updated_date) as updated_date2, itm_id, warehouse_id,  itm_qty AS qty from stock_rep_new";
        if($date && $item) {
            $sql1.= " WHERE DATE (updated_date)='$date' AND item_id=$item";
        } else if($date) {
            $sql1.= " WHERE DATE (updated_date)='$date'";
            $sql2.= " WHERE DATE (updated_date)='$date'";
        } else if($item) {
            $sql1.= " WHERE item_id=$item";
            $sql2.= " WHERE itm_id=$item";
        }
        $sql1.= " ORDER BY updated_date1, item_id, warehouse_id";
        $sql2.= " ORDER BY DATE (updated_date), itm_id, warehouse_id";
        $data1 = Yii::$app->db->createCommand($sql1)->queryAll();
        $data2 = Yii::$app->db->createCommand($sql2)->queryAll();
        $max1 = count($data1);
        $max2 = count($data2);
        $max = $max1>$max2 ? $max1 : $max2;

        $str = '<table class="table table-bordered">';
        $d1 = $d2 = 0;
        for ($i=0; $i < $max; $i++) { 
            if(!isset($data1[$d1])) {
                $str.= '<tr><td>End of data 1</td></tr>'; break;
            } else if(!isset($data2[$d2])) {
                $str.= '<tr><td>End of data 2</td></tr>'; break;
            }
            $date_1 = $data1[$d1]['updated_date1'];
            $date_2 = $data2[$d2]['updated_date2'];
            $w_1 = $data1[$d1]['warehouse_id'];
            $w_2 = $data2[$d2]['warehouse_id'];
            $item_1 = $data1[$d1]['item_id'];
            $item_2 = $data2[$d2]['itm_id'];
            $qty_1 = $data1[$d1]['qty'];
            $qty_2 = $data2[$d2]['qty'];
            if($date_1 > $date_2) {
                $d2++;
                continue;
            } else if($date_1 < $date_2) {
                $d1++;
                continue;
            }
            // dates are equal
            if($w_1==$w_2 && $item_1==$item_2) {
                if($qty_1!=$qty_2) {
                    $ww = isset($warehouses[$w_1]) ? $warehouses[$w_1] : $w_1;
                    $ii = isset($items[$item_1]) ? $items[$item_1] : $item_1;
                    $str.= '<tr><td>'.$date_1.'</td><td>'.$ww.'</td><td><a href="index.php?r=site/check&i='.$item_1.'&d='.$date_1.'" target="_blank">'.$ii.'</a></td><td>Qty1: '.$qty_1.'</td><td>Qty2: '.$qty_2.'</td></tr>';
                }
                $d1++; $d2++;
            } else {
                $d2++;
            }
        }

        $str.= '</table>';

        return $this->render('test', [
            'str' => $str,
            'date' => $date,
            'item' => $item,
            'items' => $items
        ]);
    }

    public function actionCheck($i=1, $d=null) {
        if(!$d)
            $d = date('Y-m-d');
        $stockDist = Yii::$app->db->createCommand("SELECT stock_distribution_id, item_id, def_qty FROM distributed_item WHERE stock_distribution_id IN (SELECT id FROM stock_distribution WHERE DATE(stock_distribution_updated_on)='$d') AND item_id = $i")->queryAll();
        $stockRect = Yii::$app->db->createCommand("SELECT stock_receipt_id, item_id, warehouse_id, def_item_qty FROM received_item WHERE stock_receipt_id IN (SELECT id FROM stock_receipt WHERE DATE(stock_receipt_updated_on)='$d') AND item_id = $i")->queryAll();
        $stockDel = Yii::$app->db->createCommand("SELECT stock_delivery_id, item_id, warehouse_id, item_qty FROM delivered_item WHERE stock_delivery_id IN (SELECT id FROM stock_delivery WHERE DATE(stock_delivery_updated_on)='$d') AND item_id = $i")->queryAll();
        $stockAudit = Yii::$app->db->createCommand("SELECT item_id, warehouse_id, quantity_added FROM stock_audit WHERE DATE(updated_date)='$d' AND item_id = $i ORDER BY DATE(updated_date)")->queryAll();
        return $this->render('check', [
            'i' => $i,
            'd' => $d,
            'warehouses' => \yii\helpers\ArrayHelper::map(\app\modules\distribution\models\Warehouse::find()->all(), 'id', 'warehouse_name'),
            'items' => \yii\helpers\ArrayHelper::map(\app\modules\distribution\models\Item::find()->where(['item_active_status'=>"Y"])->all(), 'id', 'item_desc'),
            'stockDist' => $stockDist,
            'stockRect' => $stockRect,
            'stockDel' => $stockDel,
            'stockAudit' => $stockAudit
        ]);
    }

    public function actionTest3() {
        $distributions = \app\modules\stockDelivery\models\StockDelivery::find()->asArray()->select('id, DATE(stock_delivery_updated_on) AS del_date')->where(['!=', 'stock_delivery_status', 'CAN'])->limit(100)->all();
        foreach ($distributions as $key => $distribution) {
            $ids[$distribution['del_date']][] = $distribution['id'];
        }

        foreach ($ids as $date => $id) {
            $items = \app\modules\stockDelivery\models\DeliveredItem::find()->asArray()->select('item_id, warehouse_id, ("'.$date.'") AS del_date, SUM(item_qty) AS qty')->where(['stock_delivery_id'=>$id])->groupBy('item_id, warehouse_id')->all();
            foreach ($items as $item) {
                $audit = \app\modules\sales\models\StockAudit::find()->asArray()->select('item_id, warehouse_id, SUM(quantity_added) AS qty')->where(['item_id'=>$item['item_id'], 'warehouse_id'=>$item['warehouse_id'], 'DATE(updated_date)'=>$item['del_date']])->groupBy('item_id, warehouse_id')->one();
                if(!$audit) {
                    echo 'NOT FOUND!<br>';
                    continue;
                }
                if($audit['qty'] != ($item['qty'])*-1) {
                    // for source warehouse
                    $stock_dist_ids = \yii\helpers\ArrayHelper::map(\app\modules\distribution\models\StockDistribution::find()->asArray()->where(['DATE(stock_distribution_updated_on)' => $date, 'source_warehouse_id'=>$audit['warehouse_id']])->all(), 'id', 'id');
                    $diff = ($audit['qty']*-1) - $item['qty'];
                    $dist_qty = \app\modules\distribution\models\DistributedItem::find()->where(['stock_distribution_id'=>$stock_dist_ids, 'item_id'=>$audit['item_id']])->sum('def_qty');
                    if(!$dist_qty) {
                        // target warehouse
                        $stock_dist_ids = \yii\helpers\ArrayHelper::map(\app\modules\distribution\models\StockDistribution::find()->asArray()->where(['DATE(stock_distribution_updated_on)' => $date, 'target_warehouse_id'=>$audit['warehouse_id']])->all(), 'id', 'id');
                        $dist_qty = \app\modules\distribution\models\DistributedItem::find()->where(['stock_distribution_id'=>$stock_dist_ids, 'item_id'=>$audit['item_id']])->sum('def_qty');
                        if(!$dist_qty) {
                            echo 'Dist not found!<br>';
                            continue;
                        }
                        $dist_qty*= -1;
                        if($diff != $dist_qty) {
                            echo $diff.' : '.$dist_qty.' Mismatch on '.$date.' -> Item: '.$audit['item_id'].', WH: '.$audit['warehouse_id'].'<br>';
                            die;
                            continue;
                        }
                    }
                    if($diff != $dist_qty) {
                        $audit = \app\modules\sales\models\StockAudit::find()->asArray()->select('item_id, warehouse_id, SUM(quantity_added) AS qty')->where(['item_id'=>$item['item_id'], 'warehouse_id'=>$item['warehouse_id'], 'DATE(updated_date)'=>$item['del_date']])->groupBy('item_id, warehouse_id')->one();
                        echo ($audit['qty']*-1).' - '.$item['qty'].'<br>';
                        echo $diff.' : '.$dist_qty.' Mismatch on '.$date.' -> Item: '.$audit['item_id'].', WH: '.$audit['warehouse_id'].'<br>';
                        die;
                        continue;
                    }
                }
            }
        }
    }

    protected function loginLockProcess() {
        // saving user login time
        $id = Yii::$app->user->id;
        if ($id != 1) {
            $user = User::findOne($id);
            $alreadyLoginToday = UserLoginLock::find()->where(['user_id' => $id])->andWhere(['=','date(login_time)',date('Y-m-d')])->exists();
            if($alreadyLoginToday == false){
                $loginlock_model = new UserLoginLock();
                $loginlock_model->user_id = $id;
                $loginlock_model->login_time = date('Y-m-d H:i:s');
                $loginlock_model->save();
            }
        }

        // calculate and upload unclosed cash denominations for all users. No problem with processing this for all users. This will calculate penalties even if the concerned user does not log in.
        $cash_unclosed = UserLoginLock::find()->andWhere(['<', 'DATE(login_time)', date('Y-m-d')])->andWhere(['cash_closing_status' => '0'])->all();
        if ($cash_unclosed) {
            $penalty = Settings::find()->asArray()->select('cash_closing_penalty')->one();
            if ($penalty) {
                $users = User::find()->asArray()->select('id, username, biometric_id')->all();
                $biometric_ids = ArrayHelper::map($users, 'id', 'biometric_id');
                $usernames = ArrayHelper::map($users, 'id', 'username');
                $batchInsertData = [];

                $db_transaction = Yii::$app->db->beginTransaction();
                $db2_transaction = Yii::$app->db2->beginTransaction();

                $db_rollback = false;

                try {
                    foreach($cash_unclosed as $unclosed) {
                        if (!isset($biometric_ids[$unclosed['user_id']]) || !$biometric_ids[$unclosed['user_id']] || !isset($usernames[$unclosed['user_id']]) || !$usernames[$unclosed['user_id']]) continue;     // skip if biometric_id not set
    
                        $batchInsertData[] = [
                            $biometric_ids[$unclosed['user_id']],
                            $usernames[$unclosed['user_id']],
                            date('Y-m-d', strtotime($unclosed['login_time'])),
                            $penalty['cash_closing_penalty']
                        ];

                        $unclosed->cash_closing_status = '2';
                        if (!$unclosed->save()) {
                            $db_rollback = true;
                            break;
                        }
                    }

                    if ($db_rollback) {
                        $db_transaction->rollback();
                        $db2_transaction->rollback();
                        Yii::$app->session->setFlash('danger', 'Failed to calculate and upload cash closing penalty. Please inform admin and contact Globizs. Err: ' . json_encode($unclosed->errors));
                        return;
                    }
    
                    if ($batchInsertData) {
                        $insert_status = Yii::$app->db2->createCommand()->batchInsert('cash_closing_penalty', ['biometric_id', 'username', 'penalty_date', 'penalty_amount'], $batchInsertData)->execute();
                        if ($insert_status) {
                            $db_transaction->commit();
                            $db2_transaction->commit();
                        } else {
                            $db_transaction->rollback();
                            $db2_transaction->rollback();
                            Yii::$app->session->setFlash('danger', 'Failed to calculate and upload cash closing penalty. Please inform admin and contact Globizs. Err: Batch insert failed');
                        }
                    }
                } catch(Exception $e) {
                    Yii::$app->session->setFlash('danger', 'Failed to calculate and upload cash closing penalty. Please inform admin and contact Globizs. Err: DB Exception');
                }
            }
        }
    }
}
