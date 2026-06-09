<?php

namespace app\modules\setup\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\setup\models\Item;

/**
 * ItemSearch represents the model behind the search form about `app\modules\setup\models\Item`.
 */
class ItemSearch extends Item
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'supplier_id', 'item_type_id', 'item_def_uom', 'item_pcs_per_pack'], 'integer'],
            [['item_code', 'item_active_status', 'item_desc', 'item_manufacturer', 'item_brand', 'item_is_packed', 'item_taxable_ind', 'item_updated_by', 'item_updated_on', 'item_update_ops', 'item_remarks'], 'safe'],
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
        $query = Item::find();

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
            'supplier_id' => $this->supplier_id,
            'item_type_id' => $this->item_type_id,
            'item_def_uom' => $this->item_def_uom,
            'item_pcs_per_pack' => $this->item_pcs_per_pack,
            'item_updated_on' => $this->item_updated_on,
        ]);

        $query->andFilterWhere(['like', 'item_code', $this->item_code])
            ->andFilterWhere(['like', 'item_active_status', $this->item_active_status])
            ->andFilterWhere(['like', 'item_desc', $this->item_desc])
            ->andFilterWhere(['like', 'item_manufacturer', $this->item_manufacturer])
            ->andFilterWhere(['like', 'item_brand', $this->item_brand])
            ->andFilterWhere(['like', 'item_is_packed', $this->item_is_packed])
            ->andFilterWhere(['like', 'item_taxable_ind', $this->item_taxable_ind])
            ->andFilterWhere(['like', 'item_updated_by', $this->item_updated_by])
            ->andFilterWhere(['like', 'item_update_ops', $this->item_update_ops])
            ->andFilterWhere(['like', 'item_remarks', $this->item_remarks]);

        return $dataProvider;
    }
}
