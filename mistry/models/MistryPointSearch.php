<?php

namespace app\modules\mistry\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\mistry\models\MistryPoint;

/**
 * MistryPointSearch represents the model behind the search form about `app\modules\mistry\models\MistryPoint`.
 */
class MistryPointSearch extends MistryPoint
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'mistry_id', 'client_details_project_id', 'sales_order_id', 'point', 'original_point'], 'integer'],
            [['approval', 'approval_taken_by', 'approval_taken_date', 'redeemed', 'redeemed_date', 'created_at', 'updated_at'], 'safe'],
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
    public function search($params,$mistry_id)
    {
        $query = MistryPoint::find()->where(['mistry_id' => $mistry_id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['id' => SORT_DESC]],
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
            'client_details_project_id' => $this->client_details_project_id,
            'sales_order_id' => $this->sales_order_id,
            'point' => $this->point,
            'original_point' => $this->original_point,
            'approval_taken_date' => $this->approval_taken_date,
            'redeemed_date' => $this->redeemed_date,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'approval', $this->approval])
            ->andFilterWhere(['like', 'approval_taken_by', $this->approval_taken_by])
            ->andFilterWhere(['like', 'redeemed', $this->redeemed]);

        return $dataProvider;
    }
}
