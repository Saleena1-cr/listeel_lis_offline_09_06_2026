<?php

namespace app\modules\expenditure\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\expenditure\models\Entries;

/**
 * EntriesSearch represents the model behind the search form about `app\modules\expenditure\models\Entries`.
 */
class EntriesSearch extends Entries
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'tag_id', 'entrytype_id', 'number'], 'integer'],
            [['date', 'narration', 'reference'], 'safe'],
            [['dr_total', 'cr_total'], 'number'],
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
        $query = Entries::find();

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
            'tag_id' => $this->tag_id,
            'entrytype_id' => $this->entrytype_id,
            'number' => $this->number,
            'date' => $this->date,
            'dr_total' => $this->dr_total,
            'cr_total' => $this->cr_total,
        ]);

        $query->andFilterWhere(['like', 'narration', $this->narration])
            ->andFilterWhere(['like', 'reference', $this->reference]);

        return $dataProvider;
    }
}
