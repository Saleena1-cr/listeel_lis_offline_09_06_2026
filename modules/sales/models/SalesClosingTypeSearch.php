<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\SalesClosingType;

class SalesClosingTypeSearch extends SalesClosingType
{
    public function rules()
    {
        return [
            [['id', 'created_by'], 'integer'],
            [['name', 'created_date', 'record_status'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = SalesClosingType::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->record_status = '1';
        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'record_status' => $this->record_status,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name]);  

        return $dataProvider;
    }
}
