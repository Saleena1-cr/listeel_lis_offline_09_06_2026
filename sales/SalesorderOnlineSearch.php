<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\SalesOrder;

/**
 * SalesOrderSearch represents the model behind the search form about `app\models\SalesOrder`.
 */
class SalesOrderSearch extends SalesOrder
{
    public $clientName;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id','created_by', 'updated_by'], 'integer'],
            [['date', 'description', 'client_id','clientName', 'status'], 'safe'],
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
        $query = SalesOrder::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
         $dataProvider->setSort([
            'defaultOrder' => ['id'=>SORT_ASC],
            'attributes' => [
                'id',
               'client_id',
                'description',
             
                'date',
                'clientName' => [
                    'asc' => ['client_details.name' => SORT_ASC],
                    'desc' => ['client_details.name' => SORT_DESC],
                    'label' => 'Client Name'
                ],
               
            ]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
             $query->JoinWith(['client']);
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'client_id' => $this->client_id,
            'date' => $this->date,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['like', 'description', $this->description])
        ->andFilterWhere(['like', 'client_id', $this->client_id])
            ->andFilterWhere(['like', 'status', $this->status]);
         $query->joinWith(['client' => function ($q) {
        $q->where('client_details.name LIKE "%' . $this->clientName . '%"' 
    );
    }]);
        
        return $dataProvider;
    }
}
