<?php

namespace app\modules\distribution\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\distribution\models\Branch;

/**
 * BranchSearch represents the model behind the search form about `app\modules\distribution\models\Branch`.
 */
class BranchSearch extends Branch
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['branch_code', 'branch_active_status', 'branch_name', 'branch_address', 'branch_contact', 'branch_updated_by', 'branch_updated_on', 'branch_update_ops', 'branch_remarks'], 'safe'],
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
        $query = Branch::find();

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
            'branch_updated_on' => $this->branch_updated_on,
        ]);

        $query->andFilterWhere(['like', 'branch_code', $this->branch_code])
            ->andFilterWhere(['like', 'branch_active_status', $this->branch_active_status])
            ->andFilterWhere(['like', 'branch_name', $this->branch_name])
            ->andFilterWhere(['like', 'branch_address', $this->branch_address])
            ->andFilterWhere(['like', 'branch_contact', $this->branch_contact])
            ->andFilterWhere(['like', 'branch_updated_by', $this->branch_updated_by])
            ->andFilterWhere(['like', 'branch_update_ops', $this->branch_update_ops])
            ->andFilterWhere(['like', 'branch_remarks', $this->branch_remarks]);

        return $dataProvider;
    }
}
