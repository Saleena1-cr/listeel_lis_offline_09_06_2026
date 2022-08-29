<?php

namespace app\modules\stockdelivery\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\stockdelivery\models\StockDelivery;

/**
 * StockDeliverySearch represents the model behind the search form about `app\modules\stockdelivery\models\StockDelivery`.
 */
class StockDeliveryViewSearch extends StockDelivery
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'financial_year_id'], 'integer'],
            [['stock_delivery_status','delivery_truck_no', 'stock_delivery_updated_by', 'stock_delivery_updated_on', 'stock_delivery_update_ops', 'stock_delivery_remarks', 'sales_order_id', 'branch_id'], 'safe'],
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
        $query = StockDelivery::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        //$query->joinWith('branch');
        //$query->joinWith('salesOrder');

        $query->andFilterWhere([
            'id' => $this->id,
            'financial_year_id' => $this->financial_year_id,
            'stock_delivery_updated_on' => $this->stock_delivery_updated_on,
        ]);

        $query->andFilterWhere(['like', 'delivery_truck_no', $this->delivery_truck_no])
            ->andFilterWhere(['like', 'stock_delivery_updated_by', $this->stock_delivery_updated_by])
            ->andFilterWhere(['like', 'stock_delivery_update_ops', $this->stock_delivery_update_ops])
            ->andFilterWhere(['like', 'stock_delivery_remarks', $this->stock_delivery_remarks ]);
            //->andFilterWhere(['like', 'branch.branch_name', $this->branch_id])
           // ->andFilterWhere(['like', 'sales_order.sales_order_no', $this->sales_order_id]);

        return $dataProvider;
    }
}
