<?php

namespace app\modules\lottery\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\lottery\models\MistryLottery;

/**
 * MistryLotterySearch represents the model behind the search form about `app\modules\lottery\models\MistryLottery`.
 */
class MistryLotterySearch extends MistryLottery
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'ticket_cost_point'], 'integer'],
            [['name', 'description', 'start_date', 'end_date', 'next_lottery_date', 'status', 'created_at', 'updated_at'], 'safe'],
            [['amount'], 'number'],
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
        $query = MistryLottery::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->status = '1';
        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'status' => $this->status,
            'ticket_cost_point' => $this->ticket_cost_point,
            'amount' => $this->amount,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'next_lottery_date' => $this->next_lottery_date,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}
