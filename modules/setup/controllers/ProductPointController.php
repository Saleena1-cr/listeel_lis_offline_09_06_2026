<?php
namespace app\modules\setup\controllers;

use Yii;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\widgets\ActiveForm;
use yii\web\Model;
use yii\web\Controller;
use app\modules\setup\models\Item;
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

    public function actionMistryPoints($id)
    {   
        $modelProduct= Item::findOne($id);
        $modelsPoint = [new MistryProductPointSetting];



        if ($modelProduct->load(Yii::$app->request->post())) {


            $modelsAddress = Model::createMultiple(MistryProductPointSetting::classname());

            Model::loadMultiple($modelsAddress, Yii::$app->request->post());


            // validate all models

            $valid = $modelCustomer->validate();

            $valid = Model::validateMultiple($modelsAddress) && $valid;


            if ($valid) {

                $transaction = \Yii::$app->db->beginTransaction();


                try {

                    if ($flag = $modelCustomer->save(false)) {

                        foreach ($modelsAddress as $modelAddress) {

                            $modelAddress->customer_id = $modelCustomer->id;

                            if (! ($flag = $modelAddress->save(false))) {

                                $transaction->rollBack();

                                break;

                            }

                        }

                    }


                    if ($flag) {

                        $transaction->commit();

                        return $this->redirect(['view', 'id' => $modelCustomer->id]);

                    }

                } catch (Exception $e) {

                    $transaction->rollBack();

                }

            }

        }


        return $this->renderAjax('point_form', [

            'modelProduct' => $modelProduct,

            'modelsPoint' => (empty($modelsPoint)) ? [new MistryProductPointSetting] : $modelsPoint

        ]);

    }

    public function actionUpdate($id)
    {
        $modelCustomer = $this->findModel($id);

        $modelsAddress = $modelCustomer->addresses;

        if ($modelCustomer->load(Yii::$app->request->post())) {


            $oldIDs = ArrayHelper::map($modelsAddress, 'id', 'id');

            $modelsAddress = Model::createMultiple(MistryProductPointSetting::classname(), $modelsAddress);

            Model::loadMultiple($modelsAddress, Yii::$app->request->post());

            $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($modelsAddress, 'id', 'id')));


            // validate all models

            $valid = $modelCustomer->validate();

            $valid = Model::validateMultiple($modelsAddress) && $valid;


            if ($valid) {

                $transaction = \Yii::$app->db->beginTransaction();

                try {
                    if ($flag = $modelCustomer->save(false)) {

                        if (!empty($deletedIDs)) {
                            MistryProductPointSetting::deleteAll(['id' => $deletedIDs]);
                        }

                        foreach ($modelsAddress as $modelAddress) {

                            $modelAddress->customer_id = $modelCustomer->id;

                            if (! ($flag = $modelAddress->save(false))) {

                                $transaction->rollBack();

                                break;
                            }
                        }
                    }

                    if ($flag) {

                        $transaction->commit();

                        return $this->redirect(['view', 'id' => $modelCustomer->id]);
                    }

                } catch (Exception $e) {

                    $transaction->rollBack();
                }
            }
        }

        return $this->render('update', [

            'modelCustomer' => $modelCustomer,

            'modelsAddress' => (empty($modelsAddress)) ? [new MistryProductPointSetting] : $modelsAddress

        ]);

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