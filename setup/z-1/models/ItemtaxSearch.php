<?php

namespace app\modules\setup\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\setup\models\Itemtax;

/**
 * ItemtaxSearch represents the model behind the search form about `app\modules\setup\models\Itemtax`.
 */
class ItemtaxSearch extends Itemtax
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'item_type_id', 'item_tax_id'], 'integer'],
            [['item_tax_active_status', 'item_tax_updated_by', 'item_tax_updated_on', 'item_tax_update_ops', 'item_tax_remarks'], 'safe'],
            [['item_tax_value'], 'number'],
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
        $query = Itemtax::find();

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
            'item_type_id' => $this->item_type_id,
            'item_tax_id' => $this->item_tax_id,
            'item_tax_value' => $this->item_tax_value,
            'item_tax_updated_on' => $this->item_tax_updated_on,
        ]);

        $query->andFilterWhere(['like', 'item_tax_active_status', $this->item_tax_active_status])
            ->andFilterWhere(['like', 'item_tax_updated_by', $this->item_tax_updated_by])
            ->andFilterWhere(['like', 'item_tax_update_ops', $this->item_tax_update_ops])
            ->andFilterWhere(['like', 'item_tax_remarks', $this->item_tax_remarks]);

        return $dataProvider;
    }
}
