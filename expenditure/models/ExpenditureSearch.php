<?php

namespace app\modules\expenditure\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\expenditure\models\Expenditure;

/**
 * ExpenditureSearch represents the model behind the search form about `app\modules\expenditure\models\Expenditure`.
 */
class ExpenditureSearch extends Expenditure
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id','branch_id', 'c_ledger_id', 'd_ledger_id'], 'integer'],
            [['status', 'expenditure_no', 'remark', 'updated_by', 'updated_on'], 'safe'],
            [['amount'], 'number'],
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
        $query = Expenditure::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id'=>SORT_DESC]]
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
            'updated_on' => $this->updated_on,
        ]);

        $query->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'expenditure_no', $this->expenditure_no])
            ->andFilterWhere(['like', 'remark', $this->remark])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

        return $dataProvider;
    }
}
