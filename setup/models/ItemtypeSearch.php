<?php

namespace app\modules\setup\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\setup\models\Itemtype;

/**
 * ItemtypeSearch represents the model behind the search form about `app\modules\setup\models\Itemtype`.
 */
class ItemtypeSearch extends Itemtype
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['item_type', 'item_type_active_status', 'item_type_desc', 'item_type_updated_by', 'item_type_updated_on', 'item_type_update_ops', 'item_type_remarks', 'hsn', 'item_igst_value'], 'safe'],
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
        $query = Itemtype::find();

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
            'item_type_updated_on' => $this->item_type_updated_on,
			'hsn' => $this->hsn,
			'item_igst_value' => $this->item_igst_value,
        ]);

        $query->andFilterWhere(['like', 'item_type', $this->item_type])
            ->andFilterWhere(['like', 'item_type_active_status', $this->item_type_active_status])
            ->andFilterWhere(['like', 'item_type_desc', $this->item_type_desc])
            ->andFilterWhere(['like', 'item_type_updated_by', $this->item_type_updated_by])
            ->andFilterWhere(['like', 'item_type_update_ops', $this->item_type_update_ops])
            ->andFilterWhere(['like', 'item_type_remarks', $this->item_type_remarks]);

        return $dataProvider;
    }
}
