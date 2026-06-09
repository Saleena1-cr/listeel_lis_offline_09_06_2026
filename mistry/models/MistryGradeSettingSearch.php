<?php

namespace app\modules\mistry\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\mistry\models\MistryGradeSetting;

/**
 * MistryGradeSettingSearch represents the model behind the search form about `app\modules\mistry\models\MistryGradeSetting`.
 */
class MistryGradeSettingSearch extends MistryGradeSetting
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'mistry_grade_id', 'product_type_id', 'no_of_unit'], 'integer'],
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
    public function search($params)
    {
        $query = MistryGradeSetting::find()->where(['status' => 1]);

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
            'mistry_grade_id' => $this->mistry_grade_id,
            'product_type_id' => $this->product_type_id,
            'no_of_unit' => $this->no_of_unit,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
