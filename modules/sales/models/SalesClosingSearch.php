<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\SalesClosing;

class SalesClosingSearch extends SalesClosing
{
    public function rules()
    {
        return [
            [['closed_by', 'closing_date', 'remark', 'status', 'accepted_by', 'accounts_approved_by', 'created_by', 'created_date', 'record_status', 'handover_to'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = SalesClosing::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->record_status = '1';
        $this->closing_date = date('d-m-Y');

        if(!Yii::$app->user->can('Accounts') && !Yii::$app->user->can('admin')) {
            $username = Yii::$app->user->identity->username;
            $query->andWhere(['OR', ['closed_by'=>$username], ['handover_to'=>$username]]);
        }

        $this->load($params);

        $this->closing_date = date('Y-m-d', strtotime($this->closing_date));

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'status' => $this->status,
            'record_status' => $this->record_status,
            'closing_date' => $this->closing_date,
            'closed_by' => $this->closed_by,
            'accepted_by' => $this->accepted_by,
            'accounts_approved_by' => $this->accounts_approved_by,
            'handover_to' => $this->handover_to
        ]);

        $query->andFilterWhere(['like', 'remark', $this->remark]);

        return $dataProvider;
    }
}
