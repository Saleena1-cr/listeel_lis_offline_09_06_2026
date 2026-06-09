<?php

namespace app\modules\setup\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\setup\models\Suppliertype;

/**
 * SuppliertypeSearch represents the model behind the search form about `app\modules\setup\models\Suppliertype`.
 */
class SuppliertypeSearch extends Suppliertype
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['supplier_type_active_status', 'supplier_type', 'supplier_type_desc', 'supplier_type_updated_by', 'supplier_type_updated_on', 'supplier_type_update_ops', 'supplier_type_remarks'], 'safe'],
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
        $query = Suppliertype::find();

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
            'supplier_type_updated_on' => $this->supplier_type_updated_on,
        ]);

        $query->andFilterWhere(['like', 'supplier_type_active_status', $this->supplier_type_active_status])
            ->andFilterWhere(['like', 'supplier_type', $this->supplier_type])
            ->andFilterWhere(['like', 'supplier_type_desc', $this->supplier_type_desc])
            ->andFilterWhere(['like', 'supplier_type_updated_by', $this->supplier_type_updated_by])
            ->andFilterWhere(['like', 'supplier_type_update_ops', $this->supplier_type_update_ops])
            ->andFilterWhere(['like', 'supplier_type_remarks', $this->supplier_type_remarks]);

        return $dataProvider;
    }
}
