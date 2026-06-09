<?php

namespace app\modules\setup\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\setup\models\Financialyear;

/**
 * FinancialyearSearch represents the model behind the search form about `app\modules\setup\models\Financialyear`.
 */
class FinancialyearSearch extends Financialyear
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['financial_year_name', 'financial_year_start_date', 'financial_year_end_date', 'financial_year_updated_by', 'financial_year_updated_on', 'financial_year_update_ops'], 'safe'],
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
        $query = Financialyear::find();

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
            'financial_year_start_date' => $this->financial_year_start_date,
            'financial_year_end_date' => $this->financial_year_end_date,
            'financial_year_updated_on' => $this->financial_year_updated_on,
        ]);

        $query->andFilterWhere(['like', 'financial_year_name', $this->financial_year_name])
            ->andFilterWhere(['like', 'financial_year_updated_by', $this->financial_year_updated_by])
            ->andFilterWhere(['like', 'financial_year_update_ops', $this->financial_year_update_ops]);

        return $dataProvider;
    }
}
