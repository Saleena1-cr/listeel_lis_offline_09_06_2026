<?php

namespace app\modules\stockDelivery\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\Salesorder;

/**
 * SalesorderSearch represents the model behind the search form about `app\modules\sales\models\Salesorder`.
 */
class SalesorderSearch extends Salesorder
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'financial_year_id', 'branch_id'], 'integer'],
            [['sales_order_no', 'customer_id', 'sales_order_status', 'sales_order_show_tax', 'sales_order_discount_amt', 'sales_order_updated_by', 'sales_order_updated_on', 'sales_order_update_ops', 'sales_order_remarks'], 'safe'],
            [['sales_order_transport_charge', 'sales_order_net_total', 'sales_order_net_balance'], 'number'],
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
        $query = Salesorder::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
		
		$query->joinWith('customer');

        $query->andFilterWhere([
            'id' => $this->id,
            'financial_year_id' => $this->financial_year_id,
            'branch_id' => $this->branch_id,
            'sales_order_transport_charge' => $this->sales_order_transport_charge,
            'sales_order_net_total' => $this->sales_order_net_total,
            'sales_order_net_balance' => $this->sales_order_net_balance,
            'sales_order_updated_on' => $this->sales_order_updated_on,
        ]);

        $query->andFilterWhere(['like', 'sales_order_no', $this->sales_order_no])
            ->andFilterWhere(['like', 'sales_order_status', $this->sales_order_status])
            ->andFilterWhere(['like', 'sales_order_show_tax', $this->sales_order_show_tax])
            ->andFilterWhere(['like', 'sales_order_discount_amt', $this->sales_order_discount_amt])
            ->andFilterWhere(['like', 'sales_order_updated_by', $this->sales_order_updated_by])
            ->andFilterWhere(['like', 'sales_order_update_ops', $this->sales_order_update_ops])
            ->andFilterWhere(['like', 'sales_order_remarks', $this->sales_order_remarks])
			->andFilterWhere(['like', 'customer.customer_name', $this->customer_id]);

        return $dataProvider;
    }
}
