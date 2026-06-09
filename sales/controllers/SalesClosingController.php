<?php

namespace app\modules\sales\controllers;

use Yii;
use app\modules\sales\models\SalesClosing;
use app\modules\sales\models\SalesClosingSearch;
use app\modules\sales\models\SalesClosingItems;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use app\modules\sales\models\Model;
use yii\helpers\ArrayHelper;

class SalesClosingController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'accept' => ['post'],
                    'escalate' => ['post'],
                    'accept-by-accounts' => ['post']
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new SalesClosingSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->renderAjax('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new SalesClosing();
        $modelitems = [new SalesClosingItems];

        if ($model->load(Yii::$app->request->post())) {
            $modelitems = Model::createMultiple(SalesClosingItems::classname());
            Model::loadMultiple($modelitems, Yii::$app->request->post());

            $model->closing_date = date('Y-m-d', strtotime($model->closing_date));
            $model->created_by = Yii::$app->user->id;
            $model->closed_by = Yii::$app->user->identity->username;

            $transaction = Yii::$app->db->beginTransaction();

            try {
                if(($flag = $model->save())) {
                    foreach ($modelitems as $item) {
                        $item->sales_closing_id = $model->id;
                        $item->created_by = $model->created_by;
                        if (! ($flag = $item->save(false))) {
                            $transaction->rollBack();
                            Yii::$app->session->setFlash('danger', 'Failed to save!');
                            break;
                        }
                    }
                }
                if($flag) {
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Successfully saved!');
                }
            } catch(Exception $e) {
                $transaction->rollback();
                Yii::$app->session->setFlash('danger', 'An exception has occured!');
            }

            return $this->redirect(Yii::$app->request->referrer);
        } else {
            return $this->renderAjax('_form', [
                'model' => $model,
                'modelitems' => (empty($modelitems)) ? [new SalesClosingItems] : $modelitems
            ]);
        }
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $modelitems = $model->salesClosingItems;

        if ($model->load(Yii::$app->request->post())) {
            $oldIDs = ArrayHelper::map($modelitems, 'id', 'id');
            $modelitems = Model::createMultiple(SalesClosingItems::classname(), $modelitems);
            Model::loadMultiple($modelitems, Yii::$app->request->post());
            $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($modelitems, 'id', 'id')));

            $model->closing_date = date('Y-m-d', strtotime($model->closing_date));

            $transaction = Yii::$app->db->beginTransaction();

            try {
                if(($flag = $model->save())) {
                    if (! empty($deletedIDs)) {
                        Yii::$app->db->createCommand("UPDATE sales_closing_items SET record_status='0' WHERE id IN (".implode(',', $deletedIDs).")")->execute();
                    }
                    foreach ($modelitems as $item) {
                        $item->sales_closing_id = $model->id;
                        $item->created_by = $item->isNewRecord ? $model->created_by : $item->created_by;

                        if (! ($flag = $item->save(false))) {
                            $transaction->rollBack();
                            Yii::$app->session->setFlash('danger', 'Failed to save!');
                            break;
                        }
                    }
                }
                if($flag) {
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Successfully saved!');
                }
            } catch(Exception $e) {
                $transaction->rollback();
                Yii::$app->session->setFlash('danger', 'An exception has occured!');
            }

            return $this->redirect(Yii::$app->request->referrer);
        } else {
            return $this->renderAjax('_form', [
                'model' => $model,
                'modelitems' => $modelitems
            ]);
        }
    }

    public function actionAccept($id) {
        $model = $this->findModel($id);
        $model->status = '1';
        $model->accepted_by = Yii::$app->user->identity->username;
        $model->accepted_time = date('Y-m-d H:i:s');
        if($model->save())
            Yii::$app->session->setFlash('success', 'Successfully accepted!');
        else
            Yii::$app->session->setFlash('danger', 'Failed to save!');
        return $this->redirect(Yii::$app->request->referrer);
    }

    public function actionEscalate($id) {
        $model = $this->findModel($id);
        $model->status = '2';
        $model->escalated_to_accounts_time = date('Y-m-d H:i:s');
        if($model->save())
            Yii::$app->session->setFlash('success', 'Successfully escalated to accounts!');
        else
            Yii::$app->session->setFlash('danger', 'Failed to save!');
        return $this->redirect(Yii::$app->request->referrer);
    }

    public function actionAcceptByAccounts($id) {
        $model = $this->findModel($id);
        $model->status = '1';
        $model->accepted_by = Yii::$app->user->identity->username;
        $model->accepted_time = date('Y-m-d H:i:s');
        $model->accounts_approved_by = $model->accepted_by;
        $model->accounts_approved_time  = $model->accepted_time;
        if($model->save())
            Yii::$app->session->setFlash('success', 'Successfully accepted!');
        else
            Yii::$app->session->setFlash('danger', 'Failed to save!');
        return $this->redirect(Yii::$app->request->referrer);
    }

    protected function findModel($id)
    {
        if (($model = SalesClosing::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
