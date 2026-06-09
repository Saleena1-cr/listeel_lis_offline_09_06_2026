<?php

namespace app\modules\lowstock\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\lowstock\models\Stock;

/**
 * LowstockSearch represents the model behind the search form about `app\modules\lowstock\models\Stock`.
 */
class LowstockSearch extends Lowstock
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'item_id', 'uom_id', 'warehouse_id', 'branch_id'], 'integer'],
            [['quantity', 'item_reorder_qty'], 'number'],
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
        $query = Lowstock::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
            'attributes' => [
                    'branch_id' => [
                        'asc' => ['branch_id' => SORT_ASC],
                        'desc' => ['branch_id' => SORT_DESC],
                            ],

                    'warehouse_id' => [
                        'asc' => ['warehouse_id' => SORT_ASC],
                        'desc' => ['warehouse_id' => SORT_DESC],
                            ],



                    'item_id' => [
                        'asc' => ['item_id' => SORT_ASC],
                        'desc' => ['item_id' => SORT_DESC],
                            ]
                          ],

                            'sortParam' => 'post-sort',
                            'defaultOrder' => ['branch_id' => SORT_ASC,'warehouse_id' => SORT_ASC, 'item_id' => SORT_ASC]
             ],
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
            'branch_id' => $this->branch_id,
            'uom_id' => $this->uom_id,
            'warehouse_id' => $this->warehouse_id,
            'quantity' => $this->quantity,
            'item_reorder_qty' => $this->item_reorder_qty,
        ]);

        return $dataProvider;
    }
}
