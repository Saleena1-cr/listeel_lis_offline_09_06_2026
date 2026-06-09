<?php

namespace app\modules\lottery\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\lottery\models\MistryLotteryEnrollment;

/**
 * MistryLotteryEnrollmentSearch represents the model behind the search form about `app\modules\lottery\models\MistryLotteryEnrollment`.
 */
class MistryLotteryEnrollmentSearch extends MistryLotteryEnrollment
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'mistry_id', 'mistry_lottery_id', 'phase'], 'integer'],
            [['win', 'lottery_date', 'status', 'created_at'], 'safe'],
            [['reward_amount'], 'number'],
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
    public function search($params,$lottery_id)
    {   
        $query = MistryLotteryEnrollment::find()->where(['mistry_lottery_id' => $lottery_id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                        'defaultOrder' => [
                            'phase' => SORT_DESC,
                        ],
                       ] 
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'mistry_id' => $this->mistry_id,
            'mistry_lottery_id' => $this->mistry_lottery_id,
            'reward_amount' => $this->reward_amount,
            'lottery_date' => $this->lottery_date,
            'phase' => $this->phase,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'win', $this->win])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
