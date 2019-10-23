<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\Salesitem;

/**
 * SalesitemSearch represents the model behind the search form about `app\modules\sales\models\Salesitem`.
 */
class SalesitemSearch extends Salesitem
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'sales_order_id', 'item_id', 'sales_item_uom', 'discount_type'], 'integer'],
            [['sales_item_qty', 'sales_item_price', 'sales_item_discount_value', 'sales_item_tax'], 'number'],
            [['sales_item_updated_by', 'sales_item_updated_on', 'sales_item_update_ops'], 'safe'],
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
        $query = Salesitem::find();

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
            'id' => $this->sales_item_id,
            'sales_order_id' => $this->sales_order_id,
            'item_id' => $this->item_id,
            'sales_item_uom' => $this->sales_item_uom,
            'sales_item_qty' => $this->sales_item_qty,
            'sales_item_price' => $this->sales_item_price,
            'discount_type' => $this->discount_type,
            'sales_item_discount_value' => $this->sales_item_discount_value,
            'sales_item_updated_on' => $this->sales_item_updated_on,
            'sales_item_tax' => $this->sales_item_tax,
        ]);

        $query->andFilterWhere(['like', 'sales_item_updated_by', $this->sales_item_updated_by])
            ->andFilterWhere(['like', 'sales_item_update_ops', $this->sales_item_update_ops]);

        return $dataProvider;
    }
}
