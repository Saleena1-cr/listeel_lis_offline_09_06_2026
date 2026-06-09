<?php

namespace app\modules\sales\models;

use Yii;

class SalesClosingItems extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'sales_closing_items';
    }

    public function rules()
    {
        return [
            [['sales_closing_type_id', 'amount', 'created_by', 'sales_closing_id'], 'required'],
            [['sales_closing_type_id', 'created_by'], 'integer'],
            [['amount'], 'number'],
            [['created_date'], 'safe'],
            [['record_status'], 'string', 'max' => 1]
        ];
    }

    public function attributeLabels()
    {
        return [
            'sales_closing_type_id' => 'Particular',
            'amount' => 'Amount / Qty',
        ];
    }

    public function getSalesClosingType()
    {
        return $this->hasOne(SalesClosingType::className(), ['id' => 'sales_closing_type_id']);
    }
}
