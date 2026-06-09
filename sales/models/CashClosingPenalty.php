<?php

namespace app\modules\sales\models;

use Yii;

class CashClosingPenalty extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'cash_closing_penalty';
    }

    public static function getDb()
    {
        return Yii::$app->get('db2');
    }

    public function rules()
    {
        return [
            ['biometric_id', 'integer'],
            ['penalty_date', 'string', 'min' => '10'],
            ['penalty_amount', 'integer', 'min' => 0, 'max' => 1000],
            ['status', 'string', 'min' => 1, 'max' => 1],
            ['updated_by', 'string', 'min' => 0, 'max' => 255]
        ];
    }
}
