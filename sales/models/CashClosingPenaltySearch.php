<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class CashClosingPenaltySearch extends CashClosingPenalty
{
    public function rules()
    {
        return [
            [['biometric_id', 'username', 'penalty_date', 'status', 'uploaded_to_payroll'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = CashClosingPenalty::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $this->penalty_date = $this->penalty_date ? date('Y-m-d', strtotime($this->penalty_date)) : null;

        $query->andFilterWhere([
            'biometric_id' => $this->biometric_id,
            'status' => $this->status,
            'uploaded_to_payroll' => $this->uploaded_to_payroll,
            'penalty_date' => $this->penalty_date,
        ]);

        $query->andFilterWhere(
            ['LIKE', 'username', $this->username]
        );

        $this->penalty_date = $this->penalty_date ? date('d-m-Y', strtotime($this->penalty_date)) : null;

        return $dataProvider;
    }
}
