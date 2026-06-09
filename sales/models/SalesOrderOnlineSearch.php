<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\SalesOrderOnline;
use app\modules\sales\models\Customer;

/**
 * SalesOrderOnlineSearch represents the model behind the search form about `app\modules\sales\models\SalesOrderOnline`.
 */
class SalesOrderOnlineSearch extends SalesOrderOnline
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'client_id', 'created_by', 'updated_by'], 'integer'],
            [['date', 'description', 'status', 'new_order','remark', 'sales_order_no', 'payment_mode', 'delivery_date'], 'safe'],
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
        $query = SalesOrderOnline::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['date' => SORT_DESC]],
			/*'sort'=> [
                'attributes' => [
                    'delivery_date' => [
                        'asc' => ['delivery_date' => SORT_ASC, 'date' => SORT_DESC],
                        'desc' => ['delivery_date' => SORT_DESC, 'date' => SORT_ASC],
                    ],
                    'date',
                ],
                'defaultOrder' => ['delivery_date' => SORT_DESC]
            ],*/
        ]);

        $this->status = 'Price Confirmed';
        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

		$query = $query->where('client_id IS NOT NULL');
		
        $query->andFilterWhere([
            'id' => $this->id,
            'client_id' => $this->client_id,
            'DATE(date)' => $this->date,
            'delivery_date' => $this->delivery_date,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
			'new_order' => $this->new_order,
			'payment_mode' => $this->payment_mode,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'description', $this->description])
			->andFilterWhere(['like', 'sales_order_no', $this->sales_order_no])
			->andFilterWhere(['like', 'description', $this->remark]);
			
		/* if (!empty($params['SalesOrderOnlineSearch']['client_id']))
		$cus = Customer::find()->where(['online_id' => $this->client_id])->one();
		$query->joinWith(['customer'=> function($q) { 
			$q ->where('customer.id LIKE "%' . $cus->id . '%"');
		}]); */

        return $dataProvider;
    }
}
