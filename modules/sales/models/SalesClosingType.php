<?php

namespace app\modules\sales\models;

use Yii;

class SalesClosingType extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'sales_closing_type';
    }

    public function rules()
    {
        return [
            [['name', 'created_by'], 'required'],
            [['created_by'], 'integer'],
            [['created_date'], 'safe'],
            [['name'], 'string', 'max' => 255],
            [['record_status'], 'string', 'max' => 1]
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'created_by' => 'Created By',
            'created_date' => 'Created Date',
            'record_status' => 'Record Status',
        ];
    }

    public function getSalesClosingItems()
    {
        return $this->hasMany(SalesClosingItems::className(), ['sales_closing_type_id' => 'id']);
    }
}
