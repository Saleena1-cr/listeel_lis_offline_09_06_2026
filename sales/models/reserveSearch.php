<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\Reserve;

/**
 * ReserveSearch represents the model behind the search form about `app\modules\sales\models\Reserve`.
 */
class ReserveSearch extends Reserve
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'branch_id'], 'integer'],
            [['reserve_status', 'reserve_date', 'reserve_till_date', 'reserve_by', 'reserve_remarks'], 'safe'],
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
        $query = Reserve::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'branch_id' => $this->branch_id,
            'reserve_date' => $this->reserve_date,
            'reserve_till_date' => $this->reserve_till_date,
        ]);

        $query->andFilterWhere(['like', 'reserve_status', $this->reserve_status])
            ->andFilterWhere(['like', 'reserve_by', $this->reserve_by])
            ->andFilterWhere(['like', 'reserve_remarks', $this->reserve_remarks]);

        return $dataProvider;
    }
}
