<?php

namespace app\modules\mistry\controllers;

use Yii;
use app\modules\mistry\models\MistryViewOrders;
use app\modules\mistry\models\MistryViewOrdersSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

use app\modules\mistry\models\Mistry;
use app\modules\mistry\models\MistryPoint;
use app\modules\sales\models\Salesorder;
use app\modules\sales\models\Salesitem;

/**
 * MistryViewOrdersController implements the CRUD actions for MistryViewOrders model.
 */
class MistryViewOrdersController extends Controller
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
     * Lists all MistryViewOrders models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new MistryViewOrdersSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single MistryViewOrders model.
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
     * Creates a new MistryViewOrders model.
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

            $model = new MistryViewOrders();

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'model' => $model,
                ]);
            }
        }    
    }

    /**
     * Updates an existing MistryViewOrders model.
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

            if ($model->load(Yii::$app->request->post())) {

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', ' Successfully Approved.');
                }else{  
                    Yii::$app->session->setFlash('error', ' Fail to Approve.');
                }

                return $this->redirect(['index']);
            } 

            return $this->renderAjax('update', [
                'model' => $model,
            ]);
        }    
        
    }

    /**
     * Deletes an existing MistryViewOrders model.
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
     * Finds the MistryViewOrders model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return MistryViewOrders the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = MistryViewOrders::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionViewOrderDetails($id,$mistry_id){ 

        $model_order = Salesorder::find()->asArray()->select('sales_order.sales_order_no as sales_order_no, sales_order.created_date as created_date,customer.customer_name as customer_name,customer.customer_address as customer_address')->leftJoin('customer', 'customer.id = sales_order.customer_id')->where(['sales_order.id' => $id])->one(); 

        $model_items = Salesitem::find()->asArray()->select('item.item_code,sales_item.sales_item_price_with_tax,sales_item.sales_item_qty,uom.uom_code')->leftjoin('item', 'item.id = sales_item.item_id')->leftjoin('uom', 'uom.id = sales_item.sales_item_uom')->where(['sales_item.sales_order_id' => $id])->all();

        return $this->renderAjax('order_view', [
            'order' => $model_order, 
            'orderItems' => $model_items, 
        ]);
    }
}
