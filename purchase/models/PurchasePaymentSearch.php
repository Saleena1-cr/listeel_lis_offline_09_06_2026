<?php

namespace app\modules\purchase\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\purchase\models\PurchasePayment;

/**
 * PurchasePaymentSearch represents the model behind the search form about `app\modules\purchase\models\PurchasePayment`.
 */
class PurchasePaymentSearch extends PurchasePayment
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'purchase_invoice_id', 'financial_year_id'], 'integer'],
            [['purchase_payment_mode', 'purchase_payment_date', 'purchase_payment_updated_by', 'purchase_payment_updated_on', 'purchase_payment_update_ops', 'purchase_payment_remarks'], 'safe'],
            [['purchase_payment_amt', 'purchase_payment_balance'], 'number'],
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
        $query = PurchasePayment::find();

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
            'purchase_invoice_id' => $this->purchase_invoice_id,
            'financial_year_id' => $this->financial_year_id,
            'purchase_payment_date' => $this->purchase_payment_date,
            'purchase_payment_amt' => $this->purchase_payment_amt,
            'purchase_payment_balance' => $this->purchase_payment_balance,
            'purchase_payment_updated_on' => $this->purchase_payment_updated_on,
        ]);

        $query->andFilterWhere(['like', 'purchase_payment_mode', $this->purchase_payment_mode])
            ->andFilterWhere(['like', 'purchase_payment_updated_by', $this->purchase_payment_updated_by])
            ->andFilterWhere(['like', 'purchase_payment_update_ops', $this->purchase_payment_update_ops])
            ->andFilterWhere(['like', 'purchase_payment_remarks', $this->purchase_payment_remarks]);

        return $dataProvider;
    }
}
