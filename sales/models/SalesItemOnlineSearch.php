<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\SalesItemOnline;

/**
 * SalesItemOnlineSearch represents the model behind the search form about `app\modules\sales\models\SalesItemOnline`.
 */
class SalesItemOnlineSearch extends SalesItemOnline
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'sales_order_id'], 'integer'],
            [['product_id', 'price', 'amount', 'quantity', 'remark', 'status'], 'safe'],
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
        $query = SalesItemOnline::find();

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
            'sales_order_id' => $this->sales_order_id,
        ]);

        $query->andFilterWhere(['like', 'product_id', $this->product_id])
            ->andFilterWhere(['like', 'price', $this->price])
            ->andFilterWhere(['like', 'amount', $this->amount])
            ->andFilterWhere(['like', 'quatity', $this->quantity])
            ->andFilterWhere(['like', 'remark', $this->remark])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
