<?php

namespace app\modules\distribution\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\distribution\models\Stock;

/**
 * StockSearch represents the model behind the search form about `app\modules\distribution\models\Stock`.
 */
class StockSearch extends Stock
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'item_id', 'warehouse_id', 'stock_def_uom', 'stock_alt_uom'], 'integer'],
            [['stock_def_qty', 'stock_alt_qty'], 'number'],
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
        $query = Stock::find();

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
            'item_id' => $this->item_id,
            'warehouse_id' => $this->warehouse_id,
            'stock_def_uom' => $this->stock_def_uom,
            'stock_def_qty' => $this->stock_def_qty,
            'stock_alt_uom' => $this->stock_alt_uom,
            'stock_alt_qty' => $this->stock_alt_qty,
        ]);

        return $dataProvider;
    }
}
