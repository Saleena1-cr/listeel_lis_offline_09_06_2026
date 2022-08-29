<?php

namespace app\modules\stock\models;

use Yii;

class StockClosing extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'stock_closing';
    }

    public function rules()
    {
        return [
            [['closed_by', 'closing_date', 'handover_to'], 'required'],
            [['closing_date'], 'safe'],
            [['closed_by', 'remark', 'accepted_by', 'accounts_approved_by'], 'string', 'max' => 255],
            [['status', 'record_status'], 'string', 'max' => 1]
        ];
    }

    public function attributeLabels()
    {
        return [
            'status' => 'Closing Status',
        ];
    }

    public function getStockClosingItems()
    {
        return $this->hasMany(StockClosingItems::className(), ['stock_closing_id' => 'id'])->onCondition(['record_status'=>'1']);
    }
}
