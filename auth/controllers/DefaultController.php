<?php

namespace app\modules\auth\controllers;

use yii\web\Controller;

class DefaultController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }
	public function actionAdmin_login()
    {
        return $this->render('admin_login');
    }
}
