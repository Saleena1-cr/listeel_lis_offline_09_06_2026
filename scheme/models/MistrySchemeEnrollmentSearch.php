<?php

namespace app\modules\scheme\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\scheme\models\MistrySchemeEnrollment;

/**
 * MistrySchemeEnrollmentSearch represents the model behind the search form about `app\modules\scheme\models\MistrySchemeEnrollment`.
 */
class MistrySchemeEnrollmentSearch extends MistrySchemeEnrollment
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'mistry_scheme_id', 'mistry_id','mistry_scheme_reward_id'], 'integer'],
            [['status', 'created_at', 'updated_at'], 'safe'],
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
    public function search($params, $id)
    {
        $query = MistrySchemeEnrollment::find()->where(['status' => '1'])->andFilterWhere(['mistry_scheme_id' => $id]);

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
            'mistry_scheme_id' => $this->mistry_scheme_id,
            'mistry_scheme_reward_id' => $this->mistry_scheme_reward_id,
            'mistry_id' => $this->mistry_id,
            // 'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $created_at = $this->created_at ? date('Y-m-d', strtotime($this->created_at)) : null;

        $query->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'created_at', $created_at]);

        return $dataProvider;
    }
}
