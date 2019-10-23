<?php

namespace app\modules\setup\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\setup\models\Customer;

/**
 * CustomerSearch represents the model behind the search form about `app\modules\setup\models\Customer`.
 */
class CustomerSearch extends Customer
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'customer_type_id', 'online_id'], 'integer'],
            [['customer_no', 'customer_active_status', 'customer_name', 'customer_address', 'customer_phone', 'customer_updated_by', 'customer_updated_on', 'customer_update_ops', 'customer_remarks', 'customer_email', 'geo_location', 'online_id'], 'safe'],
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
        $query = Customer::find();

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
            'customer_type_id' => $this->customer_type_id,
			'online_id' => $this->online_id,
            'customer_updated_on' => $this->customer_updated_on,
        ]);

        $query->andFilterWhere(['like', 'customer_no', $this->customer_no])
            ->andFilterWhere(['like', 'customer_active_status', $this->customer_active_status])
            ->andFilterWhere(['like', 'customer_name', $this->customer_name])
            ->andFilterWhere(['like', 'customer_address', $this->customer_address])
            ->andFilterWhere(['like', 'customer_phone', $this->customer_phone])
			->andFilterWhere(['like', 'customer_email', $this->customer_email])
			->andFilterWhere(['like', 'geo_location', $this->geo_location])
			->andFilterWhere(['like', 'customer_updated_by', $this->customer_updated_by])
            ->andFilterWhere(['like', 'customer_updated_on', $this->customer_updated_on])
            ->andFilterWhere(['like', 'customer_update_ops', $this->customer_update_ops])
            ->andFilterWhere(['like', 'customer_remarks', $this->customer_remarks]);

        return $dataProvider;
    }
}
