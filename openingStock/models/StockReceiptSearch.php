<?php

namespace app\modules\openingStock\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\openingStock\models\StockReceipt;

/**
 * StockReceiptSearch represents the model behind the search form about `app\modules\openingStock\models\StockReceipt`.
 */
class StockReceiptSearch extends StockReceipt
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'financial_year', 'purchase_order_id', 'branch_id'], 'integer'],
            [['stock_receipt_status', 'stock_receipt_no', 'stock_receipt_truck_no', 'stock_receipt_updated_by', 'stock_receipt_updated_on', 'stock_receipt_update_ops', 'stock_receipt_remarks'], 'safe'],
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
        $query = StockReceipt::find();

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
            'financial_year' => $this->financial_year,
            'purchase_order_id' => $this->purchase_order_id,
            'branch_id' => $this->branch_id,
            'stock_receipt_updated_on' => $this->stock_receipt_updated_on,
        ]);

        $query->andFilterWhere(['like', 'stock_receipt_status', $this->stock_receipt_status])
            ->andFilterWhere(['like', 'stock_receipt_no', $this->stock_receipt_no])
            ->andFilterWhere(['like', 'stock_receipt_truck_no', $this->stock_receipt_truck_no])
            ->andFilterWhere(['like', 'stock_receipt_updated_by', $this->stock_receipt_updated_by])
            ->andFilterWhere(['like', 'stock_receipt_update_ops', $this->stock_receipt_update_ops])
            ->andFilterWhere(['like', 'stock_receipt_remarks', $this->stock_receipt_remarks]);

        return $dataProvider;
    }
}
