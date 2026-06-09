<?php

namespace app\modules\stockdelivery\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\stockdelivery\models\DeliveredItem;

/**
 * DeliveredItemSearch represents the model behind the search form about `app\modules\stockdelivery\models\DeliveredItem`.
 */
class DeliveredItemSearch extends DeliveredItem
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'stock_delivery_id', 'item_id', 'warehouse_id', 'item_uom', 'alt_item_uom'], 'integer'],
            [['item_qty', 'alt_item_qty'], 'number'],
            [['delivered_item_updated_by', 'delivered_item_updated_on', 'delivered_item_update_ops'], 'safe'],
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
        $query = DeliveredItem::find();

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
            'stock_delivery_id' => $this->stock_delivery_id,
            'item_id' => $this->item_id,
            'warehouse_id' => $this->warehouse_id,
            'item_uom' => $this->item_uom,
            'item_qty' => $this->item_qty,
            'delivered_item_updated_on' => $this->delivered_item_updated_on,
            'alt_item_uom' => $this->alt_item_uom,
            'alt_item_qty' => $this->alt_item_qty,
        ]);

        $query->andFilterWhere(['like', 'delivered_item_updated_by', $this->delivered_item_updated_by])
            ->andFilterWhere(['like', 'delivered_item_update_ops', $this->delivered_item_update_ops]);

        return $dataProvider;
    }
}
