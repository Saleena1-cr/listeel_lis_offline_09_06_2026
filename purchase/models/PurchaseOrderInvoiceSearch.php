<?php

namespace app\modules\purchase\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\purchase\models\PurchaseOrderInvoice;

/**
 * PurchaseOrderInvoiceSearch represents the model behind the search form about `app\modules\purchase\models\PurchaseOrderInvoice`.
 */
class PurchaseOrderInvoiceSearch extends PurchaseOrderInvoice
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'purchase_order_id', 'account_id'], 'integer'],
            [['purchase_order_invoice_amount'], 'safe'],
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
        $query = PurchaseOrderInvoice::find();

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
            'purchase_order_id' => $this->purchase_order_id,
            'account_id' => $this->account_id,
        ]);

        $query->andFilterWhere(['like', 'purchase_order_invoice_amount', $this->purchase_order_invoice_amount]);

        return $dataProvider;
    }
}
