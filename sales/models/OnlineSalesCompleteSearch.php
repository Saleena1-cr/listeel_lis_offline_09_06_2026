<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\OnlineSalesComplete;

/**
 * OnlineSalesCompleteSearch represents the model behind the search form about `app\modules\sales\models\OnlineSalesComplete`.
 */
class OnlineSalesCompleteSearch extends OnlineSalesComplete
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'sales_order_id', 'truck_id', 'driver_id', 'status', 'remark', 'created_by'], 'integer'],
            [['created_date', 'updated_on'], 'safe'],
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
        $query = OnlineSalesComplete::find();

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
            'sales_order_id' => $this->sales_order_id,
            'truck_id' => $this->truck_id,
            'driver_id' => $this->driver_id,
            'status' => $this->status,
            'remark' => $this->remark,
            'created_by' => $this->created_by,
            'created_date' => $this->created_date,
            'updated_on' => $this->updated_on,
        ]);

        return $dataProvider;
    }
}
