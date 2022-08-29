<?php

namespace app\modules\stockadjust\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\stockadjust\models\StockDelivery;

/**
 * StockDeliverySearch represents the model behind the search form about `app\modules\stockdelivery\models\StockDelivery`.
 */
class StockDeliverySearch extends StockDelivery
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'financial_year_id', 'branch_id', 'sales_order_id'], 'integer'],
            [['stock_delivery_status','delivery_truck_no', 'stock_delivery_updated_by', 'stock_delivery_updated_on', 'stock_delivery_update_ops', 'stock_delivery_remarks', 'adjust_no'], 'safe'],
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

            'sort' => [
            'attributes' => [
                    'branch_id' => [
                        'asc' => ['branch_id' => SORT_ASC],
                        'desc' => ['branch_id' => SORT_DESC],
                            ],

                    'stock_delivery_updated_on' => [
                        'asc' => ['stock_delivery_updated_on' => SORT_ASC],
                        'desc' => ['stock_delivery_updated_on' => SORT_DESC],
                            ]
                          ],

                            'sortParam' => 'post-sort',
                            'defaultOrder' => ['branch_id' => SORT_ASC, 'stock_delivery_updated_on' => SORT_DESC]
             ],
        ]);

        

        if (!($this->load($params)) && $this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

       // $query->joinWith('branch');
       //$query->joinWith('salesOrder');

        $query->andFilterWhere([
            'id' => $this->id,
            'financial_year_id' => $this->financial_year_id,
            'stock_delivery_updated_on' => $this->stock_delivery_updated_on,
            'branch_id' => $this->branch_id,
            'sales_order_id' => $this->sales_order_id,
            'stock_delivery_status' => $this->stock_delivery_status,
        ]);

        $query->andFilterWhere(['like', 'delivery_truck_no', $this->delivery_truck_no])
            ->andFilterWhere(['like', 'stock_delivery_updated_by', $this->stock_delivery_updated_by])
            ->andFilterWhere(['like', 'stock_delivery_update_ops', $this->stock_delivery_update_ops])
            ->andFilterWhere(['like', 'stock_delivery_remarks', $this->stock_delivery_remarks ])
            ->andFilterWhere(['like', 'adjust_no', $this->adjust_no]);

        return $dataProvider;
    }
}
