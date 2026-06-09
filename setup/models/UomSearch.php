<?php

namespace app\modules\setup\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\setup\models\Uom;

/**
 * UomSearch represents the model behind the search form about `app\modules\setup\models\Uom`.
 */
class UomSearch extends Uom
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['uom_active_status', 'uom_code', 'uom_desc'], 'safe'],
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
        $query = Uom::find();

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
        ]);

        $query->andFilterWhere(['like', 'uom_active_status', $this->uom_active_status])
            ->andFilterWhere(['like', 'uom_code', $this->uom_code])
            ->andFilterWhere(['like', 'uom_desc', $this->uom_desc]);

        return $dataProvider;
    }
}
