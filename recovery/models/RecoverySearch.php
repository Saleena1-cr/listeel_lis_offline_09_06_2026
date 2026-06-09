<?php

namespace app\modules\recovery\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\recovery\models\Recovery;

/**
 * RecoverySearch represents the model behind the search form about `app\modules\recovery\models\Recovery`.
 */
class RecoverySearch extends Recovery
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id','branch_id', 'cr_id', 'dr_id'], 'integer'],
            [['receipt_no', 'remark'], 'safe'],
            [['amount','advance_at_this_point'], 'number'],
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
        $query = Recovery::find();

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
            'branch_id' => $this->branch_id,
            'cr_id' => $this->cr_id,
            'dr_id' => $this->dr_id,
            'amount' => $this->amount,
        ]);

        $query->andFilterWhere(['like', 'receipt_no', $this->receipt_no])
            ->andFilterWhere(['like', 'remark', $this->remark])
            ->andFilterWhere(['like', 'advance_at_this_point', $this->advance_at_this_point]);

        return $dataProvider;
    }
}
