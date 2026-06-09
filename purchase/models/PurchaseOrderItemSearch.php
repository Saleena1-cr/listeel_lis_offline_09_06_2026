<?php

namespace app\modules\purchase\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\purchase\models\PurchaseOrderItem;

/**
 * PurchaseOrderItemSearch represents the model behind the search form about `app\modules\purchase\models\PurchaseOrderItem`.
 */
class PurchaseOrderItemSearch extends PurchaseOrderItem
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'purchase_order_id', 'item_id', 'purchase_order_item_uom'], 'integer'],
            [['purchase_order_item_qty', 'purchase_order_item_rate', 'tax_rate'], 'number'],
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
        $query = PurchaseOrderItem::find();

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
            'purchase_order_id' => $this->purchase_order_id,
            'item_id' => $this->item_id,
			'tax_rate' => $this->tax_rate,
            'purchase_order_item_uom' => $this->purchase_order_item_uom,
            'purchase_order_item_qty' => $this->purchase_order_item_qty,
            'purchase_order_item_rate' => $this->purchase_order_item_rate,
            'purchase_order_item_factory_rate' => $this->purchase_order_item_factory_rate,
        ]);

        return $dataProvider;
    }
}
