<?php

namespace app\modules\setup\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\setup\models\Supplier;

/**
 * SupplierSearch represents the model behind the search form about `app\modules\setup\models\Supplier`.
 */
class SupplierSearch extends Supplier
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'supplier_type_id'], 'integer'],
            [['supplier_active_status', 'supplier_code', 'supplier_name', 'supplier_address', 'supplier_contact', 'supplier_updated_by', 'supplier_updated_on', 'supplier_update_ops', 'supplier_remarks'], 'safe'],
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
        $query = Supplier::find();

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
            'supplier_type_id' => $this->supplier_type_id,
            'supplier_updated_on' => $this->supplier_updated_on,
        ]);

        $query->andFilterWhere(['like', 'supplier_active_status', $this->supplier_active_status])
            ->andFilterWhere(['like', 'supplier_code', $this->supplier_code])
            ->andFilterWhere(['like', 'supplier_name', $this->supplier_name])
            ->andFilterWhere(['like', 'supplier_address', $this->supplier_address])
            ->andFilterWhere(['like', 'supplier_contact', $this->supplier_contact])
            ->andFilterWhere(['like', 'supplier_updated_by', $this->supplier_updated_by])
            ->andFilterWhere(['like', 'supplier_update_ops', $this->supplier_update_ops])
            ->andFilterWhere(['like', 'supplier_remarks', $this->supplier_remarks]);

        return $dataProvider;
    }
}
