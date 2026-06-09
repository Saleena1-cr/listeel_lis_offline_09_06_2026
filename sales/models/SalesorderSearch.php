<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\Salesorder;

/**
 * SalesorderSearch represents the model behind the search form about `app\modules\sales\models\Salesorder`.
 */
class SalesorderSearch extends Salesorder
{

     public $net_balance_filter;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'financial_year_id', 'branch_id', 'online_client_id'], 'integer'],
            [['sales_order_no', 'customer_id', 'sales_order_status', 'sales_order_show_tax', 'sales_order_discount_amt', 'sales_order_updated_by', 'sales_order_updated_on', 'sales_order_update_ops', 'sales_order_remarks', 'online_client_id', 'online', 'created_date','net_balance_filter'], 'safe'],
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
            'sort' => [
            'attributes' => [
                                'branch_id' => [
                                    'asc' => ['branch_id' => SORT_ASC],
                                    'desc' => ['branch_id' => SORT_DESC],
                                    ],

								'created_date' => [
                                    'asc' => ['created_date' => SORT_ASC],
                                    'desc' => ['created_date' => SORT_DESC],
                                    ],
									
								'id' => [
                                    'asc' => ['id' => SORT_ASC],
                                    'desc' => ['id' => SORT_DESC],
                                    ],
									
                                'sales_order_no' => [
                                    'asc' => ['sales_order_no' => SORT_ASC],
                                    'desc' => ['sales_order_no' => SORT_DESC],
                                    ],

                                'sales_order_status' => [
                                    'asc' => ['sales_order_status' => SORT_ASC],
                                    'desc' => ['sales_order_status' => SORT_DESC],
                                    ],
									
                          ],

                            'sortParam' => 'post-sort',
                            'defaultOrder' => ['branch_id' => SORT_ASC, 'created_date' => SORT_DESC, 'id' => SORT_ASC]
             ],

        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

		$query->joinWith('customer');
        $query->joinWith('status');

        $query->andFilterWhere([
            'id' => $this->id,
            'financial_year_id' => $this->financial_year_id,
            'branch_id' => $this->branch_id,
			'online_client_id' => $this->online_client_id,
			'online' => $this->online,
            'sales_order_transport_charge' => $this->sales_order_transport_charge,
            'sales_order_net_total' => $this->sales_order_net_total,
            'sales_order_net_balance' => $this->sales_order_net_balance,
            'sales_order_updated_on' => $this->sales_order_updated_on,
        ]);

        $query->andFilterWhere(['like', 'sales_order_no', $this->sales_order_no])
            ->andFilterWhere(['like', 'status.status_desc', $this->sales_order_status])
            ->andFilterWhere(['like', 'sales_order_show_tax', $this->sales_order_show_tax])
            ->andFilterWhere(['like', 'sales_order_discount_amt', $this->sales_order_discount_amt])
            ->andFilterWhere(['like', 'sales_order_updated_by', $this->sales_order_updated_by])
            ->andFilterWhere(['like', 'sales_order_update_ops', $this->sales_order_update_ops])
            ->andFilterWhere(['like', 'sales_order_remarks', $this->sales_order_remarks])
			->andFilterWhere(['like', 'customer.customer_name', $this->customer_id]);

        $paidSubQuery = "SELECT IFNULL(SUM(sp.sales_payment_amt), 0)
                        FROM sales_payment sp
                        INNER JOIN sales_order_invoice soi 
                            ON soi.id = sp.sales_order_invoice_id
                        WHERE soi.sales_order_id = sales_order.id
                    ";

                    if ($this->net_balance_filter == 'Due') {
                        $query->andWhere("sales_order.sales_order_net_total > ($paidSubQuery)");
                    } elseif ($this->net_balance_filter == 'Full Paid') {
                        $query->andWhere("sales_order.sales_order_net_total = ($paidSubQuery)");
                    } elseif ($this->net_balance_filter == 'Advance') {
                        $query->andWhere("sales_order.sales_order_net_total < ($paidSubQuery)");
                    }

        return $dataProvider;
    }
}
