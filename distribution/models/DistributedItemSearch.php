<?php

namespace app\modules\distribution\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\distribution\models\DistributedItem;

/**
 * DistributedItemSearch represents the model behind the search form about `app\modules\distribution\models\DistributedItem`.
 */
class DistributedItemSearch extends DistributedItem
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'stock_distribution_id', 'item_id', 'def_uom', 'alt_uom'], 'integer'],
            [['def_qty'], 'number'],
            [['alt_qty', 'distributed_item_updated_by', 'distributed_item_updated_on', 'distributed_item_update_ops'], 'safe'],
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
        $query = DistributedItem::find();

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
            'stock_distribution_id' => $this->stock_distribution_id,
            'item_id' => $this->item_id,
            'def_uom' => $this->def_uom,
            'def_qty' => $this->def_qty,
            'alt_uom' => $this->alt_uom,
            'distributed_item_updated_on' => $this->distributed_item_updated_on,
        ]);

        $query->andFilterWhere(['like', 'alt_qty', $this->alt_qty])
            ->andFilterWhere(['like', 'distributed_item_updated_by', $this->distributed_item_updated_by])
            ->andFilterWhere(['like', 'distributed_item_update_ops', $this->distributed_item_update_ops]);

        return $dataProvider;
    }
}
