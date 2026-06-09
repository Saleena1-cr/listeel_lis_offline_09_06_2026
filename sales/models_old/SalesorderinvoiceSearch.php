<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\Salesorderinvoice;

/**
 * SalesorderinvoiceSearch represents the model behind the search form about `app\modules\sales\models\Salesorderinvoice`.
 */
class SalesorderinvoiceSearch extends Salesorderinvoice
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['sales_order_invoice_id', 'sales_order_id', 'account_no'], 'integer'],
            [['sales_order_invoice_amount'], 'safe'],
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
        $query = Salesorderinvoice::find();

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
            'sales_order_invoice_id' => $this->sales_order_invoice_id,
            'sales_order_id' => $this->sales_order_id,
            'account_no' => $this->account_no,
        ]);

        $query->andFilterWhere(['like', 'sales_order_invoice_amount', $this->sales_order_invoice_amount]);

        return $dataProvider;
    }
}
