<?php

namespace app\modules\project\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\project\models\ClientDetailsMistryProject;

/**
 * ClientDetailsMistryProjectSearch represents the model behind the search form about `app\modules\project\models\ClientDetailsMistryProject`.
 */
class ClientDetailsMistryProjectSearch extends ClientDetailsMistryProject
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'client_details_id'], 'integer'],
            [['name', 'start_date', 'end_date', 'project_status', 'status', 'created_at', 'updated_at'], 'safe'],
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
    public function search($params, $id)
    {
        $query = ClientDetailsMistryProject::find()->where(['status' => '1'])->andFilterWhere(['customer_id' => $id]);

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
            'client_details_id' => $this->client_details_id,
            // 'start_date' => $this->start_date,
            // 'end_date' => $this->end_date,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $start_date = $this->start_date ? date('Y-m-d', strtotime($this->start_date)) : '';
        $end_date = $this->end_date ? date('Y-m-d', strtotime($this->end_date)) : '';

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'Date(start_date)', $start_date ])
            ->andFilterWhere(['like', 'Date(end_date)', $end_date])
            ->andFilterWhere(['like', 'project_status', $this->project_status])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
