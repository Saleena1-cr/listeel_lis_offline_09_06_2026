<?php

namespace app\modules\stock\models;

use Yii;
use app\modules\sales\models\Item;

class StockClosingItems extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'stock_closing_items';
    }

    public function rules()
    {
        return [
            [['item_id', 'qty', 'created_by', 'stock_closing_id', 'warehouse_id', 'item_uom_id'], 'required'],
            [['item_id', 'created_by'], 'integer'],
            [['qty'], 'number'],
            [['created_date'], 'safe'],
            [['record_status'], 'string', 'max' => 1]
        ];
    }

    public function attributeLabels()
    {
        return [
            'item_id' => 'Item',
        ];
    }

    public function getItem()
    {
        return $this->hasOne(Item::className(), ['id' => 'item_id']);
    }
}
