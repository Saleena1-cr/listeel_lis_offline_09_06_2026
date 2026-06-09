<?php

namespace app\modules\sales\controllers;

use Yii;
use app\modules\sales\models\SalesClosingDenomination;
use app\modules\sales\models\SalesClosingDenominationSearch;
use app\modules\sales\models\CashClosingPenaltySearch;
use app\modules\sales\models\CashClosingPenalty;
use app\modules\sales\models\SalesClosingItemsDenomination;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use app\modules\sales\models\Model;
use yii\helpers\ArrayHelper;
use app\modules\setup\models\Settings;

class SalesClosingDenominationController extends Controller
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
        $searchModel = new SalesClosingDenominationSearch();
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

    public function actionCreate($cash_balance, $url)
    {
        $model = new SalesClosingDenomination();
        $modelitems = [new SalesClosingItemsDenomination];

        $cash_balance = str_replace(',', '', $cash_balance);

        $is_admin = Yii::$app->user->can('admin');

        if (!$is_admin) {
            $branch = Yii::$app->db->createCommand("SELECT branch_id FROM user_branch WHERE user_id=" . Yii::$app->user->id)->queryOne();
            if (!$branch) return '<h4>User branch not set</h4>';
            $model->branch_id = $branch['branch_id'];
        }

        if ($model->load(Yii::$app->request->post())) {
            if (!$is_admin) $model->branch_id = $branch['branch_id'];

            $model->closing_date = $is_admin ? $model->closing_date : date('Y-m-d');
            $model->closing_date = date('Y-m-d', strtotime($model->closing_date));

            if (!$is_admin && SalesClosingDenomination::find()->where(['branch_id' => $model->branch_id, 'closing_date' => $model->closing_date])->exists()) {
                $branch_model = Yii::$app->db->createCommand("SELECT branch_name FROM branch WHERE id=" . $model->branch_id)->queryOne();
                Yii::$app->session->SetFlash('danger', 'Cash Closing for ' . date('d-m-Y', strtotime($model->closing_date)) . ' and branch ' . $branch_model['branch_name'] . ' already exists!');
                return $this->redirect(Yii::$app->request->referrer);
            }

            if ((int)$cash_balance != (int)$model->amount) {
                Yii::$app->session->SetFlash('warning', 'Failed to save. Total cash balance mismatch!');
                echo (int)$cash_balance . ' : ' . (int)$model->amount;die;
                return $this->redirect(Yii::$app->request->referrer);
            }

            $modelitems = Model::createMultiple(SalesClosingItemsDenomination::classname());
            Model::loadMultiple($modelitems, Yii::$app->request->post());

            $model->report_url = $url;
            $model->report_total_amount = $cash_balance;
            $model->created_by = Yii::$app->user->id;
            $model->closed_by = Yii::$app->user->identity->username;

            $transaction = Yii::$app->db->beginTransaction();

            try {
                if(($flag = $model->save())) {
                    foreach ($modelitems as $item) {
                        $item->sales_closing_denomination_id = $model->id;
                        $item->created_by = $model->created_by;
                        if (! ($flag = $item->save(false))) {
                            $transaction->rollBack();
                            Yii::$app->session->setFlash('danger', 'Failed to save!');
                            break;
                        }
                    }
                }
                if($flag) {
                    Yii::$app->db->createCommand("UPDATE user_login_lock SET cash_closing_status='1' WHERE user_id = " . $model->created_by . " AND DATE(login_time) = '" . $model->closing_date . "'")->execute();
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Successfully saved!');
                }
            } catch(Exception $e) {
                $transaction->rollback();
                Yii::$app->session->setFlash('danger', 'An exception has occured!');
            }

            return $this->redirect(['index']);
        } else {
            $model->amount = $cash_balance;
            return $this->renderAjax('_form', [
                'model' => $model,
                'modelitems' => (empty($modelitems)) ? [new SalesClosingItemsDenomination] : $modelitems,
                'url' => $url,
                'is_admin' => $is_admin
            ]);
        }
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $modelitems = $model->salesClosingItemsDenomination;

        $is_admin = Yii::$app->user->can('admin');

        if ($model->closing_date != date('Y-m-d') && !$is_admin) return '<h4>Only admin can edit previous date closings</h4>';

        if (!$is_admin) {
            $branch = Yii::$app->db->createCommand("SELECT branch_id FROM user_branch WHERE user_id=" . Yii::$app->user->id)->queryOne();
            if (!$branch) return '<h4>User branch not set</h4>';
            $model->branch_id = $branch['branch_id'];
        }

        if ($model->load(Yii::$app->request->post())) {
            if (!$is_admin) $model->branch_id = $branch['branch_id'];

            $model->closing_date = $is_admin ? $model->closing_date : date('Y-m-d');

            $oldIDs = ArrayHelper::map($modelitems, 'id', 'id');
            $modelitems = Model::createMultiple(SalesClosingItemsDenomination::classname(), $modelitems);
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
                        $item->sales_closing_denomination_id = $model->id;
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
                'modelitems' => $modelitems,
                'is_admin' => $is_admin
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

    public function actionPenalties() {
        $searchModel = new CashClosingPenaltySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $settings = Settings::find()->asArray()->select('cash_closing_penalty')->one();

        return $this->render('penalties', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'settings' => $settings
        ]);
    }

    public function actionUpdatePenaltyStatus($id) {
        if (Yii::$app->user->id != 1) return '<h4>Only admin can update this status</h4>';

        $model = CashClosingPenalty::findOne($id);

        if ($model->uploaded_to_payroll == '1') return '<h4>Penalty already uploaded to payroll!</h4>';

        if ($model->load(Yii::$app->request->post())) {
            $model->updated_by = Yii::$app->user->identity->username;
            if ($model->save()) Yii::$app->session->setFlash('success', 'Status successfully updated');
            else Yii::$app->session->setFlash('danger', 'Failed to update status');

            return $this->redirect(Yii::$app->request->referrer);
        }

        return $this->renderAjax('update-penalty-status', [
            'model' => $model
        ]);
    }

    public function actionUpdatePenaltySetting() {
        if (Yii::$app->user->id != 1) return '<h4>Only admin can update this status</h4>';

        $model = Settings::find()->one();

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) Yii::$app->session->setFlash('success', 'Update successfully');
            else Yii::$app->session->setFlash('danger', 'Failed to update ');

            return $this->redirect(Yii::$app->request->referrer);
        }

        return $this->renderAjax('update-penalty-setting', [
            'model' => $model
        ]);
    }

    protected function findModel($id)
    {
        if (($model = SalesClosingDenomination::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
