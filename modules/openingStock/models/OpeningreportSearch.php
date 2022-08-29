<?php

namespace app\modules\openingStock\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\openingStock\models\Openingreport;

/**
 * StockReceiptSearch represents the model behind the search form about `app\modules\openingStock\models\StockReceipt`.
 */
class OpeningreportSearch extends Openingreport
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
         return [
            [['item_type_id', 'item_id', 'def_item_uom'], 'integer'],
            [['Total_Qty', 'Total_AMOUNT'], 'number']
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
        $query = Openingreport::find();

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
            'item_type_id' => $this->item_type_id,
            'item_id' => $this->item_id,
            'def_item_uom' => $this->def_item_uom,
        ]);

   

        return $dataProvider;
    }
}
