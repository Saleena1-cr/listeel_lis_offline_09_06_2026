<?php

namespace app\modules\deposit\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\deposit\models\Deposit;

/**
 * DepositSearch represents the model behind the search form about `app\modules\deposit\models\Deposit`.
 */
class DepositSearch extends Deposit
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'c_ledger_id', 'd_ledger_id', 'created_by', 'updated_by', 'approved_by'], 'integer'],
            [['amount'], 'number'],
            [['created_date', 'updated_date', 'approved_date', 'status','deposit_no','remark','cheque_no'], 'safe'],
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
        $query = Deposit::find();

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
            'c_ledger_id' => $this->c_ledger_id,
            'd_ledger_id' => $this->d_ledger_id,
            'amount' => $this->amount,
            'created_by' => $this->created_by,
            'created_date' => $this->created_date,
            'updated_by' => $this->updated_by,
            'updated_date' => $this->updated_date,
            'approved_by' => $this->approved_by,
            'approved_date' => $this->approved_date,
        ]);
		$query->andFilterWhere(['like', 'deposit_no', $this->deposit_no])
			  ->andFilterWhere(['like', 'remark', $this->remark])
			  ->andFilterWhere(['like', 'cheque_no', $this->cheque_no])
			  ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
