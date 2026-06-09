<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\SalesClosingDenomination;

class SalesClosingDenominationSearch extends SalesClosingDenomination
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'created_by', 'branch_id'], 'integer'],
            [['amount'], 'number'],
            [['closed_by', 'closing_date', 'handover_to', 'remark', 'status', 'accepted_by', 'accepted_time', 'escalated_to_accounts_time', 'accounts_approved_by', 'accounts_approved_time', 'created_date', 'record_status'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = SalesClosingDenomination::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->record_status = '1';
        $this->closing_date = date('d-m-Y');

        $username = Yii::$app->user->identity->username;

        if(!Yii::$app->user->can('Accounts') && !Yii::$app->user->can('admin')) {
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
            'branch_id' => $this->branch_id,
            'status' => $this->status,
            'record_status' => $this->record_status,
            'closing_date' => $this->closing_date,
            'closed_by' => $this->closed_by,
            'accepted_by' => $this->accepted_by,
            'accounts_approved_by' => $this->accounts_approved_by,
            'handover_to' => $this->handover_to
        ]);

        $query->andFilterWhere(['like', 'remark', $this->remark]);

        // so as to always show closing that are handed over to current user but not accepted
        $query->orWhere(['status' => '0', 'handover_to' => $username]);
        
        // $query->andFilterWhere([
        //     'id' => $this->id,
        //     'amount' => $this->amount,
        //     'closing_date' => $this->closing_date,
        //     'accepted_time' => $this->accepted_time,
        //     'escalated_to_accounts_time' => $this->escalated_to_accounts_time,
        //     'accounts_approved_time' => $this->accounts_approved_time,
        //     'created_by' => $this->created_by,
        //     'created_date' => $this->created_date,
        // ]);

        // $query->andFilterWhere(['like', 'closed_by', $this->closed_by])
        //     ->andFilterWhere(['like', 'handover_to', $this->handover_to])
        //     ->andFilterWhere(['like', 'remark', $this->remark])
        //     ->andFilterWhere(['like', 'status', $this->status])
        //     ->andFilterWhere(['like', 'accepted_by', $this->accepted_by])
        //     ->andFilterWhere(['like', 'accounts_approved_by', $this->accounts_approved_by])
        //     ->andFilterWhere(['like', 'record_status', $this->record_status]);

        return $dataProvider;
    }
}
