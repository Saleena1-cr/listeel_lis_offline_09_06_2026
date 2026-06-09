<?php

namespace app\modules\purchase\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\purchase\models\PurchaseOrder;

/**
 * PurchaseOrderSearch represents the model behind the search form about `app\modules\purchase\models\PurchaseOrder`.
 */
class PurchaseOrderSearch extends PurchaseOrder
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'financial_year_id', 'supplier_id', 'tax_type'], 'integer'],
            [['purchase_order_no', 'purchase_order_date', 'purchase_order_status', 'purchase_order_expected_date', 'purchase_order_updated_by', 'purchase_order_updated_on', 'purchase_order_update_ops', 'purchase_order_remarks', 'tax_type'], 'safe'],
            [['purchase_order_amount', 'purchase_order_balance_amt'], 'number'],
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
        $query = PurchaseOrder::find();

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
            'financial_year_id' => $this->financial_year_id,
            'purchase_order_date' => $this->purchase_order_date,
            'purchase_order_expected_date' => $this->purchase_order_expected_date,
            'purchase_order_amount' => $this->purchase_order_amount,
            'purchase_order_balance_amt' => $this->purchase_order_balance_amt,
            'supplier_id' => $this->supplier_id,
			'tax_type' => $this->tax_type,
            'purchase_order_updated_on' => $this->purchase_order_updated_on,
        ]);

        $query->andFilterWhere(['like', 'purchase_order_no', $this->purchase_order_no])
            ->andFilterWhere(['like', 'purchase_order_status', $this->purchase_order_status])
            ->andFilterWhere(['like', 'purchase_order_updated_by', $this->purchase_order_updated_by])
            ->andFilterWhere(['like', 'purchase_order_update_ops', $this->purchase_order_update_ops])
            ->andFilterWhere(['like', 'purchase_order_remarks', $this->purchase_order_remarks]);

        return $dataProvider;
    }
}
