<?php

namespace app\modules\stock\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\stock\models\Stock;
use app\modules\distribution\models\Branch;
/**
 * StockSearch represents the model behind the search form about `app\modules\stock\models\Stock`.
 */
class StockSearch extends Stock
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id','warehouse_id', 'item_id', 'uom_id'], 'integer'],
            [['quantity'], 'number'],
            [['branch'], 'safe'],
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
        $query = Stock::find()->joinWith("item")->where(['item.item_active_status'=>'y']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,

              'sort' => [
            'attributes' => [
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
                            'defaultOrder' => ['warehouse_id' => SORT_ASC, 'item_id' => SORT_ASC]
             ],
			 

        ]);


       // $query->joinWith('warehouse');
       // $query->joinWith('item');

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'uom_id' => $this->uom_id,
            'quantity' => $this->quantity,
            'warehouse_id' => $this->warehouse_id,
            'item_id' => $this->item_id,
        ]);

        //$query->andFilterWhere(['like', 'warehouse.warehouse_name', $this->warehouse_id])
           //   ->andFilterWhere(['like', 'item.item_code', $this->item_id]);



        return $dataProvider;
    }
}
