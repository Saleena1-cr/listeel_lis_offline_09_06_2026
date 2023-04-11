<?php

namespace app\modules\setup\controllers;

use Yii;
use app\modules\setup\models\Settings;
use yii\web\Controller;

class SettingsController extends Controller
{
    public function actionIndex()
    {
        $model = Settings::findOne(1);

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) Yii::$app->session->setFlash('success', 'Successfully updated!');
            else Yii::$app->session->setFlash('danger', 'Failed to update: ' . implode(',', $model->errors));
        }

        return $this->render('index', [
            'model' => $model
        ]);
    }
}
