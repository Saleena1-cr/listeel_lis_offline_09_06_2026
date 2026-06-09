<?php

namespace app\modules\setup\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\setup\models\Truck;

/**
 * TruckSearch represents the model behind the search form about `app\modules\setup\models\Truck`.
 */
class TruckSearch extends Truck
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'body_type', 'created_by'], 'integer'],
            [['truck_id', 'registration_no', 'engine_no', 'chassis_no', 'status', 'created_date', 'owner', 'fuel_type'], 'safe'],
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
        $query = Truck::find();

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
            'body_type' => $this->body_type,
            'created_by' => $this->created_by,
            'created_date' => $this->created_date,
        ]);

        $query->andFilterWhere(['like', 'truck_id', $this->truck_id])
			->andFilterWhere(['like', 'owner', $this->owner])
            ->andFilterWhere(['like', 'registration_no', $this->registration_no])
            ->andFilterWhere(['like', 'engine_no', $this->engine_no])
            ->andFilterWhere(['like', 'chassis_no', $this->chassis_no])
            ->andFilterWhere(['like', 'fuel_type', $this->fuel_type])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
