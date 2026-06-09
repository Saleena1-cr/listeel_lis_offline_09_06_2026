<?php

namespace app\modules\distribution\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\distribution\models\Warehouse;

/**
 * WarehouseSearch represents the model behind the search form about `app\modules\distribution\models\Warehouse`.
 */
class WarehouseSearch extends Warehouse
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'branch_id'], 'integer'],
            [['warehouse_code', 'warehouse_name', 'warehouse_location', 'warehouse_active_status'], 'safe'],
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
        $query = Warehouse::find();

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
            'branch_id' => $this->branch_id,
        ]);

        $query->andFilterWhere(['like', 'warehouse_code', $this->warehouse_code])
            ->andFilterWhere(['like', 'warehouse_name', $this->warehouse_name])
            ->andFilterWhere(['like', 'warehouse_location', $this->warehouse_location])
            ->andFilterWhere(['like', 'warehouse_active_status', $this->warehouse_active_status]);

        return $dataProvider;
    }
}
