<?php

namespace app\modules\mistry\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\mistry\models\Mistry;

/**
 * MistrySearch represents the model behind the search form about `app\modules\mistry\models\Mistry`.
 */
class MistrySearch extends Mistry
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'mistry_type_id', 'mistry_grade_id'], 'integer'],
            [['auth_key', 'name', 'phone', 'status', 'created_at', 'updated_at'], 'safe'],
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
        $query = Mistry::find();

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

        $query->andFilterWhere([
            'id' => $this->id,
            'mistry_type_id' => $this->mistry_type_id,
            'mistry_grade_id' => $this->mistry_grade_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'auth_key', $this->auth_key])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'phone', $this->phone])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
