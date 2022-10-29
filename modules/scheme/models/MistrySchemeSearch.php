<?php

namespace app\modules\scheme\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\scheme\models\MistryScheme;

/**
 * MistrySchemeSearch represents the model behind the search form about `app\modules\scheme\models\MistryScheme`.
 */
class MistrySchemeSearch extends MistryScheme
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'min_eligibility_point', 'max_eligibility_point'], 'integer'],
            [['name', 'description', 'start_date', 'end_date', 'next_lottery_date', 'status', 'created_at', 'updated_at'], 'safe'],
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
        $query = MistryScheme::find()->where(['status' => '1']);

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
            // 'start_date' => $this->start_date,
            // 'end_date' => $this->end_date,
            'min_eligibility_point' => $this->min_eligibility_point,
            'max_eligibility_point' => $this->max_eligibility_point,
            'next_lottery_date' => $this->next_lottery_date,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $start_date = $this->start_date ? date('Y-m-d', strtotime($this->start_date)) : '';
        $end_date = $this->end_date ? date('Y-m-d', strtotime($this->end_date)) : '';

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'Date(start_date)', $start_date ])
            ->andFilterWhere(['like', 'Date(end_date)', $end_date]);

        return $dataProvider;
    }
}
