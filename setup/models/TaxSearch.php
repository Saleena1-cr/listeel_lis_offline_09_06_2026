<?php

namespace app\modules\setup\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\setup\models\Tax;

/**
 * TaxSearch represents the model behind the search form about `app\modules\setup\models\Tax`.
 */
class TaxSearch extends Tax
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['tax_code', 'tax_active_status', 'tax_desc', 'tax_updated_by', 'tax_updated_on', 'tax_update_ops'], 'safe'],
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
        $query = Tax::find();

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
            'tax_updated_on' => $this->tax_updated_on,
        ]);

        $query->andFilterWhere(['like', 'tax_code', $this->tax_code])
            ->andFilterWhere(['like', 'tax_active_status', $this->tax_active_status])
            ->andFilterWhere(['like', 'tax_desc', $this->tax_desc])
            ->andFilterWhere(['like', 'tax_updated_by', $this->tax_updated_by])
            ->andFilterWhere(['like', 'tax_update_ops', $this->tax_update_ops]);

        return $dataProvider;
    }
}
