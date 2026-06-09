<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\Salesreturnitem;

/**
 * SalesreturnitemSearch represents the model behind the search form about `app\modules\sales\models\Salesreturnitem`.
 */
class SalesreturnitemSearch extends Salesreturnitem
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'sales_return_id', 'uom_id', 'item_id'], 'integer'],
            [['sales_return_qty', 'sales_return_price'], 'number'],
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
        $query = Salesreturnitem::find();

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
            'sales_return_id' => $this->sales_return_id,
            'uom_id' => $this->uom_id,
            'item_id' => $this->item_id,
            'sales_return_qty' => $this->sales_return_qty,
            'sales_return_price' => $this->sales_return_price,
        ]);

        return $dataProvider;
    }
}
