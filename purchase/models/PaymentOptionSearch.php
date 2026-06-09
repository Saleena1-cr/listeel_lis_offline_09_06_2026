<?php

namespace app\modules\purchase\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\purchase\models\PaymentOption;

/**
 * PaymentOptionSearch represents the model behind the search form about `app\modules\purchase\models\PaymentOption`.
 */
class PaymentOptionSearch extends PaymentOption
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'payment_option'], 'safe'],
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
        $query = PaymentOption::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'payment_option', $this->payment_option]);

        return $dataProvider;
    }
}
