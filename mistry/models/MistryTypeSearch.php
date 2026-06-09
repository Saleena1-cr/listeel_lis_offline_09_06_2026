<?php

namespace app\modules\mistry\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\mistry\models\MistryType;

/**
 * MistryTypeSearch represents the model behind the search form about `app\modules\mistry\models\MistryType`.
 */
class MistryTypeSearch extends MistryType
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['name', 'can_enroll_scheme', 'status'], 'safe'],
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
        $query = MistryType::find();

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
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'can_enroll_scheme', $this->can_enroll_scheme])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
