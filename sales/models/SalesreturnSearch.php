<?php

namespace app\modules\sales\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\sales\models\Salesreturn;

/**
 * SalesreturnSearch represents the model behind the search form about `app\modules\sales\models\Salesreturn`.
 */
class SalesreturnSearch extends Salesreturn
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'sales_order_id'], 'integer'],
            [['sales_return_amount'], 'number'],
            [['sales_return_updated_on', 'sales_return_updated_by', 'sales_return_update_ops', 'sales_return_remarks'], 'safe'],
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
        $query = Salesreturn::find();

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
            'sales_order_id' => $this->sales_order_id,
            'sales_return_amount' => $this->sales_return_amount,
            'sales_return_updated_on' => $this->sales_return_updated_on,
        ]);

        $query->andFilterWhere(['like', 'sales_return_updated_by', $this->sales_return_updated_by])
            ->andFilterWhere(['like', 'sales_return_update_ops', $this->sales_return_update_ops])
            ->andFilterWhere(['like', 'sales_return_remarks', $this->sales_return_remarks]);

        return $dataProvider;
    }
}
