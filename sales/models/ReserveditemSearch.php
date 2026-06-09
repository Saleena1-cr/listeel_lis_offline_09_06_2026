<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\Reserveditem;

/**
 * ReserveditemSearch represents the model behind the search form about `app\modules\sales\models\Reserveditem`.
 */
class ReserveditemSearch extends Reserveditem
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'reserved_id', 'item_id', 'uom_id'], 'integer'],
            [['quantity'], 'number'],
            [['reserved_item_updated_by', 'reserved_item_updated_on', 'reserved_item_update_ops'], 'safe'],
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
        $query = Reserveditem::find();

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
            'reserved_id' => $this->reserved_id,
            'item_id' => $this->item_id,
            'uom_id' => $this->uom_id,
            'quantity' => $this->quantity,
            'reserved_item_updated_on' => $this->reserved_item_updated_on,
        ]);

        $query->andFilterWhere(['like', 'reserved_item_updated_by', $this->reserved_item_updated_by])
            ->andFilterWhere(['like', 'reserved_item_update_ops', $this->reserved_item_update_ops]);

        return $dataProvider;
    }
}
