<?php

namespace app\modules\setup\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\setup\models\Itemuom;

/**
 * ItemuomSearch represents the model behind the search form about `app\modules\setup\models\Itemuom`.
 */
class ItemuomSearch extends Itemuom
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'item_id', 'uom_id'], 'integer'],
            [['item_reorder_qty', 'item_sales_price', 'item_show_price', 'item_cost_price'], 'number'],
            [['item_updated_by', 'item_updated_on', 'item_update_ops', 'item_remarks'], 'safe'],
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
        $query = Itemuom::find();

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
            'uom_id' => $this->uom_id,
            'item_reorder_qty' => $this->item_reorder_qty,
            'item_sales_price' => $this->item_sales_price,
            'item_show_price' => $this->item_show_price,
            'item_cost_price' => $this->item_cost_price,
            'item_updated_on' => $this->item_updated_on,
        ]);

        $query->andFilterWhere(['like', 'item_updated_by', $this->item_updated_by])
            ->andFilterWhere(['like', 'item_update_ops', $this->item_update_ops])
            ->andFilterWhere(['like', 'item_remarks', $this->item_remarks]);

        return $dataProvider;
    }
}
