<?php

namespace app\modules\setup\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\setup\models\CustomerType;

/**
 * CustomertypeSearch represents the model behind the search form about `app\modules\setup\models\Customertype`.
 */
class CustomerTypeSearch extends CustomerType
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['customer_type_active_status', 'customer_type_code', 'customer_type_desc', 'customer_type_updated_by', 'customer_type_updated_on', 'customer_type_update_ops', 'customer_type_remarks'], 'safe'],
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
        $query = Customertype::find();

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
            'customer_type_updated_on' => $this->customer_type_updated_on,
        ]);

        $query->andFilterWhere(['like', 'customer_type_active_status', $this->customer_type_active_status])
            ->andFilterWhere(['like', 'customer_type_code', $this->customer_type_code])
            ->andFilterWhere(['like', 'customer_type_desc', $this->customer_type_desc])
            ->andFilterWhere(['like', 'customer_type_updated_by', $this->customer_type_updated_by])
            ->andFilterWhere(['like', 'customer_type_update_ops', $this->customer_type_update_ops])
            ->andFilterWhere(['like', 'customer_type_remarks', $this->customer_type_remarks]);

        return $dataProvider;
    }
}
