<?php

namespace app\modules\stock\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\stock\models\ReceivedItem;

/**
 * ReceivedItemSearch represents the model behind the search form about `app\modules\stock\models\ReceivedItem`.
 */
class ReceivedItemSearch extends ReceivedItem
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'stock_receipt_id', 'item_id', 'warehouse_id', 'def_item_uom', 'alt_item_uom'], 'integer'],
            [['def_item_qty', 'alt_item_qty'], 'number'],
            [['received_item_updated_by', 'received_item_updated_on', 'received_item_update_ops'], 'safe'],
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
        $query = ReceivedItem::find();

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
            'stock_receipt_id' => $this->stock_receipt_id,
            'item_id' => $this->item_id,
            'warehouse_id' => $this->warehouse_id,
            'def_item_uom' => $this->def_item_uom,
            'def_item_qty' => $this->def_item_qty,
            'received_item_updated_on' => $this->received_item_updated_on,
            'alt_item_uom' => $this->alt_item_uom,
            'alt_item_qty' => $this->alt_item_qty,
        ]);

        $query->andFilterWhere(['like', 'received_item_updated_by', $this->received_item_updated_by])
            ->andFilterWhere(['like', 'received_item_update_ops', $this->received_item_update_ops]);

        return $dataProvider;
    }
}
