<?php

namespace app\modules\deposit\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\deposit\models\BranchCashTransfer;

/**
 * BranchCashTransferSearch represents the model behind the search form about `app\models\BranchCashTransfer`.
 */
class BranchCashTransferSearch extends BranchCashTransfer
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'source_branch', 'target_branch', 'transfer_by', 'received_by'], 'integer'],
            [['amount'], 'number'],
            [['discription','transfer_date', 'received_date','status'], 'safe'],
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
        $query = BranchCashTransfer::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'source_branch' => $this->source_branch,
            'target_branch' => $this->target_branch,
            'transfer_by' => $this->transfer_by,
            'received_by' => $this->received_by,
            'amount' => $this->amount,
            'transfer_date' => $this->transfer_date,
            //'received_date' => $this->received_date,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'discription', $this->discription]);
        $query->andFilterWhere(['like', 'received_date', $this->received_date]);

        return $dataProvider;
    }
}
