<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\SalesOrderStats;

/**
 * SalesOrderStatsSearch represents the model behind the search form about `app\models\SalesOrderStats`.
 */
class SalesOrderStatsSearch extends SalesOrderStats
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['order_id', 'status', 'updated_by', 'updated_time', 'old_updated_time', 'old_status'], 'safe'],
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
        $query = SalesOrderStats::find()->orderBy(['order_id' => SORT_DESC,'old_updated_time' => SORT_ASC]);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
			'pagination'=>false,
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
            //'updated_time' => $this->updated_time,
            //'old_updated_time' => $this->old_updated_time,
        ]);

        $query->andFilterWhere(['like', 'order_id', $this->order_id])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by])
            ->andFilterWhere(['like', 'old_status', $this->old_status])
			->andFilterWhere(['like', 'updated_time', $this->updated_time])
			->andFilterWhere(['like', 'old_updated_time', $this->old_updated_time]);

        return $dataProvider;
    }
}
