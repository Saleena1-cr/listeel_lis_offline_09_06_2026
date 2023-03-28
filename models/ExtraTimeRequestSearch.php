<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ExtraTimeRequest;

/**
 * ExtraTimeRequestSearch represents the model behind the search form about `app\models\ExtraTimeRequest`.
 */
class ExtraTimeRequestSearch extends ExtraTimeRequest
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'extra_time'], 'integer'],
            [['id','remark', 'status', 'created_on'], 'safe'],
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
        if(Yii::$app->user->can('admin')){
            $query = ExtraTimeRequest::find();    
        }else{
            $query = ExtraTimeRequest::find()->where(['user_id' => Yii::$app->user->id]);
        }        

        // if(Yii::$app->user->can('admin')){
        //     $query = ExtraTimeRequest::find()->where(['=','date(created_on)',date('Y-m-d')]);    
        // }else{
        //     $query = ExtraTimeRequest::find()->where(['user_id' => Yii::$app->user->id])->andWhere(['=','date(created_on)',date('Y-m-d')]);
        // }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ]
            ],

        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'extra_time' => $this->extra_time,
            'created_on' => $this->created_on,
        ]);

        $query->andFilterWhere(['like', 'remark', $this->remark])
            // ->andFilterWhere(['like', $user->username, $this->user_id]);
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
