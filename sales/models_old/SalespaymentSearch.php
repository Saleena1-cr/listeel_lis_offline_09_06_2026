<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\Salespayment;

/**
 * SalespaymentSearch represents the model behind the search form about `app\modules\sales\models\Salespayment`.
 */
class SalespaymentSearch extends Salespayment
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['sales_payment_id', 'sales_order_id'], 'integer'],
            [['sales_payment_mode', 'sales_payment_date', 'sales_payment_updated_by', 'sales_payment_updated_on', 'sales_payment_update_ops', 'sales_payment_remarks'], 'safe'],
            [['sales_payment_amt', 'sales_payment_balance'], 'number'],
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
        $query = Salespayment::find();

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
            'sales_payment_id' => $this->sales_payment_id,
            'sales_order_id' => $this->sales_order_id,
            'sales_payment_date' => $this->sales_payment_date,
            'sales_payment_amt' => $this->sales_payment_amt,
            'sales_payment_balance' => $this->sales_payment_balance,
            'sales_payment_updated_on' => $this->sales_payment_updated_on,
        ]);

        $query->andFilterWhere(['like', 'sales_payment_mode', $this->sales_payment_mode])
            ->andFilterWhere(['like', 'sales_payment_updated_by', $this->sales_payment_updated_by])
            ->andFilterWhere(['like', 'sales_payment_update_ops', $this->sales_payment_update_ops])
            ->andFilterWhere(['like', 'sales_payment_remarks', $this->sales_payment_remarks]);

        return $dataProvider;
    }
}
