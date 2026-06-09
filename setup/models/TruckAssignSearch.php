<?php

namespace app\modules\setup\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\setup\models\TruckAssign;

/**
 * TruckAssignSearch represents the model behind the search form about `app\modules\setup\models\TruckAssign`.
 */
class TruckAssignSearch extends TruckAssign
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'truck_id', 'driver_id', 'created_by'], 'integer'],
            [['status', 'created_date'], 'safe'],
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
        $query = TruckAssign::find();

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
            'truck_id' => $this->truck_id,
            'driver_id' => $this->driver_id,
            'created_date' => $this->created_date,
            'created_by' => $this->created_by,
        ]);

        $query->andFilterWhere(['like', 'status', $this->status]);
		
		//$query->andFilterWhere(['like', 'registration', $this->registration]);
		
		/* $query->joinWith(['truck'=> function($q) { 
            $q->where('truck.registration_no LIKE "%' . $this->registration. '%"');
        }]); */

        return $dataProvider;
    }
}
