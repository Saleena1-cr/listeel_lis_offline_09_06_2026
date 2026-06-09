<?php
namespace app\modules\setup\controllers;

use Yii;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\widgets\ActiveForm;
use app\modules\setup\models\Model;
use yii\web\Controller;
use app\modules\setup\models\Item;
use app\modules\setup\models\Product;
use app\modules\setup\models\MistryProductPointSetting;


class ProductPointController extends Controller

{

    // public function actionMistryPoints($id)
    // {   
    //     $model = $this->findModel($id);
    //     $model_points = new MistryProductPointSetting();

    //     return $this->renderAjax('point_form', [
    //             'model' => $model,
    //         ]);
    // }

    // public function actionMistryPointsAdd($id)
    // {   
    //     $modelProduct= Product::findOne($id);

    //     if(!$modelProduct){
    //         Yii::$app->session->setFlash('error', 'Product Not found. Please upload Item from offline.');
    //         return $this->redirect(Yii::$app->request->referrer);
    //     }

    //     $modelsPoint = [new MistryProductPointSetting];

    //     if ($modelProduct->load(Yii::$app->request->post())) {

    //         $modelsPoint = Model::createMultiple(MistryProductPointSetting::classname());

    //         Model::loadMultiple($modelsPoint, Yii::$app->request->post());

    //         // validate all models

    //         // $valid = Model::validateMultiple($modelsPoint) ;

    //         if (1) {

    //             $transaction = \Yii::$app->db->beginTransaction();

    //             try {
    //                     foreach ($modelsPoint as $modelPoint) {

    //                         $modelPoint->product_id = $modelProduct->id;

    //                         if (! ($flag = $modelPoint->save(false))) {
    //                             $transaction->rollBack();
    //                             break;
    //                         }
    //                     }

    //                 if ($flag) {
    //                     $transaction->commit(); 
    //                     Yii::$app->session->setFlash('success', 'Successfully saved');
    //                 }else{
    //                     Yii::$app->session->setFlash('error', 'Fail to saved');
    //                 }
    //             } catch (Exception $e) {
    //                 $transaction->rollBack();
    //                  // var_dump($e); die;
    //             }
    //         }
    //         return $this->redirect(Yii::$app->request->referrer);
    //     }

    //     return $this->renderAjax('point_form', [
    //         'modelProduct' => $modelProduct,
    //         'modelsPoint' => (empty($modelsPoint)) ? [new MistryProductPointSetting] : $modelsPoint
    //     ]);
    // }

    public function actionMistryPointsUpdate($id)
    {   
        $connected = @fsockopen("liandsons.com", 80); 
        if (!$connected){
            Yii::$app->getSession()->setFlash('error',"No Internet Connection");
            return $this->redirect(Yii::$app->request->referrer);
        } else {

            $modelProduct = Product::findOne($id);

            if(!$modelProduct){
                Yii::$app->session->setFlash('error', 'Product Not found. Please upload Item from offline.');
                return $this->redirect(Yii::$app->request->referrer);
            }

            $modelsPoint = $modelProduct->mistryProductPointSettings;

            if ($modelProduct->load(Yii::$app->request->post())) {

                $oldIDs = ArrayHelper::map($modelsPoint, 'id', 'id');

                $modelsPoint = Model::createMultiple(MistryProductPointSetting::classname(), $modelsPoint);

                Model::loadMultiple($modelsPoint, Yii::$app->request->post());

                $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($modelsPoint, 'id', 'id')));

                // delete all ids
                MistryProductPointSetting::deleteAll(['in', 'id', $deletedIDs]);

                if (1) {

                    $transaction = \Yii::$app->db->beginTransaction();

                    try {   
                            foreach ($modelsPoint as $modelPoint) {

                                $modelPoint->product_id = $modelProduct->id;
                                // $modelPoint->ticket_point = $modelPoint->point;

                                if (! ($flag = $modelPoint->save(false))) {
                                    $transaction->rollBack();
                                    break;
                                } 

                            } 

                        if ($flag) {
                            $transaction->commit(); 
                            Yii::$app->session->setFlash('success', 'Successfully saved');
                        }else{
                            Yii::$app->session->setFlash('error', 'Fail to saved');
                        }

                    } catch (Exception $e) {

                        $transaction->rollBack();
                    }
                }

                return $this->redirect(Yii::$app->request->referrer);
            }

            return $this->renderAjax('point_form2', [

                'modelProduct' => $modelProduct,

                'modelsPoint' => (empty($modelsPoint)) ? [new MistryProductPointSetting] : $modelsPoint

            ]);
        }    

    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $name = $model->first_name;

        if ($model->delete()) {

            Yii::$app->session->setFlash('success', 'Record  <strong>"' . $name . '"</strong> deleted successfully.');
        }

        return $this->redirect(['index']);

    }

    protected function findModel($id)
    {
        if (($model = Item::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

}