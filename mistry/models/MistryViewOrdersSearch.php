<?php

namespace app\modules\mistry\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\mistry\models\MistryViewOrders;

/**
 * MistryViewOrdersSearch represents the model behind the search form about `app\modules\mistry\models\MistryViewOrders`.
 */
class MistryViewOrdersSearch extends MistryViewOrders
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'mistry_id', 'sales_order_id'], 'integer'],
            [['view_approved'], 'safe'],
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
        $query = MistryViewOrders::find();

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
            'mistry_id' => $this->mistry_id,
            'sales_order_id' => $this->sales_order_id,
        ]);

        $query->andFilterWhere(['like', 'view_approved', $this->view_approved]);

        return $dataProvider;
    }
}
