<?php

namespace app\modules\setup\controllers;

use Yii;
use app\modules\setup\models\Item;
use app\modules\setup\models\ItemSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\modules\setup\models\Uom;
use app\modules\setup\models\MistryProductPointSetting;

/**
 * ItemController implements the CRUD actions for Item model.
 */
class ItemController extends Controller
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
     * Lists all Item models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ItemSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Item model.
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
     * Creates a new Item model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Item();

		$model->item_updated_on = date('Y-m-d H:m:s');
		$model->item_update_ops = "CRT";
		$model->item_updated_by = Yii::$app->user->identity->username;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $connected = @fsockopen("liandsons.com", 80); 
            if (!$connected){
                Yii::$app->getSession()->setFlash('warning',"Item created. But not uploaded because of poor internet connection. Please click the upload button for the item to upload later.");
            }
            $uom=Uom::find()->where(['id'=>$model->item_def_uom,'uom_active_status' => "y"])->one();
            $sales = Yii::$app->db2->createCommand('INSERT INTO product ( id,product_type_id, name, details, status , uom) VALUES ( "'.$model->id.'","'.$model->item_type_id.'", "'.$model->item_code.'", "'.$model->item_desc.'", "A", "'.$uom->uom_code.'")');
            $test = $sales->execute();

            // copy product to Labour Database
            $l = Yii::$app->db3->createCommand("INSERT INTO product(product_id, product_name, uom_id, updated_by) VALUE(".$model->id.", '".$model->item_desc."', ".$model->item_def_uom.", 1)")->execute();
            if(!$l) {
                Yii::$app->session->setFlash('danger', 'Product created. But did not create in Labour Database. Please add product in Labour Application manually');
            } else {
                Yii::$app->session->setFlash('success', 'Product created. Also created successfully in Labour Database. Please set Points in Labour and also Task Points in Online Marketing App');
            }

            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    public function actionUpload($item_id) {
        $connected = @fsockopen("liandsons.com", 80); 
        if (!$connected){
            Yii::$app->getSession()->setFlash('danger',"No Internet Connection available for Item Upload!");
        } else {
            $model = $this->findModel($item_id);
            $uom=Uom::find()->where(['id'=>$model->item_def_uom,'uom_active_status' => "y"])->one();
            $query = Yii::$app->db2->createCommand('INSERT INTO product ( id,product_type_id, name, details, status , uom) VALUES ( "'.$model->id.'","'.$model->item_type_id.'", "'.$model->item_code.'", "'.$model->item_desc.'", "A", "'.$uom->uom_code.'")')->execute();
            if($query) {
                Yii::$app->getSession()->setFlash('success',"Item successfully uploaded");
            } else {
                Yii::$app->getSession()->setFlash('danger',"Failed to upload item!");
            }
        }
        return $this->redirect(Yii::$app->request->referrer);
    }

    /**
     * Updates an existing Item model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

		$model->item_updated_on = date('Y-m-d H:m:s');
		$model->item_update_ops = "UPD";
		$model->item_updated_by = Yii::$app->user->identity->username;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $connected = @fsockopen("liandsons.com", 80); 
            if (!$connected){
                Yii::$app->getSession()->setFlash('warning',"Item uploaded. But not uploaded because of poor internet connection. Please update again when internet is available.");
            }

            $uom=Uom::find()->where(['id'=>$model->item_def_uom,'uom_active_status' => "y"])->one();
            if($model->item_active_status=="y")
                $status="A";
            else
                $status="N";
            //$sales = Yii::$app->db2->createCommand('INSERT INTO product ( id,product_type_id, name, details, status , uom) VALUES ( "'.$model->id.'","'.$model->item_type_id.'", "'.$model->item_code.'", "'.$model->item_desc.'", "A", "'.$uom->uom_code.'")');

            $sales = Yii::$app->db2->createCommand('UPDATE product SET product_type_id = "'.$model->item_type_id.'", name ="'.$model->item_code.'",details ="'.$model->item_desc.'",status = "'.$status.'" , uom = "'.$uom->uom_code.'" WHERE id = "'.$model->id.'"');

                
            $test = $sales->execute();

            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Item model.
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
     * Finds the Item model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Item the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Item::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionMistryPoints($id)
    {
        $model = $this->findModel($id);
        $model_points = new MistryProductPointSetting();

        return $this->renderAjax('point_form', [
                'model' => $model,
            ]);
    }
}
