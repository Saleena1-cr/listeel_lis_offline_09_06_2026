<?php

namespace app\modules\distribution\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\distribution\models\StockDistribution;

/**
 * StockDistributionSearch represents the model behind the search form about `app\modules\distribution\models\StockDistribution`.
 */
class StockDistributionViewSearch extends StockDistribution
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'financial_year_id', 'source_warehouse_id', 'target_warehouse_id'], 'integer'],
            [['distribution_no', 'status', 'stock_distribution_updated_by', 'stock_distribution_updated_on', 'stock_distribution_update_ops', 'stock_distribution_reason', 'source_branch', 'target_branch'], 'safe'],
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
        $query = StockDistribution::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

       //  $query -> joinWith('sourceBranch');
       // $query -> joinWith('targetBranch');
      //  $query->joinWith(['targetBranch' => function($query) { $query->from(['targetbranch' => 'branch']); }]);




        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }


        $query->andFilterWhere([
            'id' => $this->id,
            'financial_year_id' => $this->financial_year_id,
            'source_warehouse_id' => $this->source_warehouse_id,
            'target_warehouse_id' => $this->target_warehouse_id,
            'stock_distribution_updated_on' => $this->stock_distribution_updated_on,
        ]);

        $query->andFilterWhere(['like', 'distribution_no', $this->distribution_no])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'stock_distribution_updated_by', $this->stock_distribution_updated_by])
            ->andFilterWhere(['like', 'stock_distribution_update_ops', $this->stock_distribution_update_ops])
            ->andFilterWhere(['like', 'stock_distribution_reason', $this->stock_distribution_reason]);//
            //->andFilterWhere(['like', 'branch.branch_name', $this->source_branch])
            //->andFilterWhere(['like', 'targetbranch.branch_name', $this->target_branch]);

        return $dataProvider;
    }
}
