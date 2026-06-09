<?php

namespace app\modules\setup\models;

use Yii;

class Settings extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'settings';
    }

    public function rules()
    {
        return [
            ['closing_time', 'match', 'pattern' => '/^(1[6-9]):[0-5][0-9](?::[0-5][0-9])?$/', 'message' => 'The time must be in 24-hour format and between 16:00 and 19:00.'],
            ['cash_closing_penalty', 'integer', 'min' => 0, 'max' => 1000],
        ];
    }
}
