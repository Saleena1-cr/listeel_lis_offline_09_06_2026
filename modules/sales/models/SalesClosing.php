<?php

namespace app\modules\sales\models;

use Yii;

class SalesClosing extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'sales_closing';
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

    public function getSalesClosingItems()
    {
        return $this->hasMany(SalesClosingItems::className(), ['sales_closing_id' => 'id'])->onCondition(['record_status'=>'1']);
    }
}
