<?php

namespace app\modules\sales\controllers;

use Yii;
use app\modules\sales\models\SalesClosingType;
use app\modules\sales\models\SalesClosingTypeSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class SalesClosingTypeController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    // 'delete' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new SalesClosingTypeSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new SalesClosingType();

        if ($model->load(Yii::$app->request->post())) {
            $model->created_by = Yii::$app->user->id;
            if($model->save())
                Yii::$app->session->setFlash('success', 'Successfully saved!');
            else
                Yii::$app->session->setFlash('success', 'Failed to save!');
            return $this->redirect(Yii::$app->request->referrer);
        } else {
            return $this->renderAjax('_form', [
                'model' => $model,
            ]);
        }
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            if($model->save())
                Yii::$app->session->setFlash('success', 'Successfully saved!');
            else
                Yii::$app->session->setFlash('success', 'Failed to save!');
            return $this->redirect(Yii::$app->request->referrer);
        } else {
            return $this->renderAjax('_form', [
                'model' => $model,
            ]);
        }
    }

    protected function findModel($id)
    {
        if (($model = SalesClosingType::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
