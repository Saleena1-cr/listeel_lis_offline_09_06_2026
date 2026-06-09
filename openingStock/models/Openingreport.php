<?php

namespace app\modules\openingStock\models;

use Yii;



use app\modules\setup\models\ItemType;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;

/**
 * This is the model class for table "openingreport".
 *
 * @property integer $item_type_id
 * @property integer $item_id
 * @property integer $def_item_uom
 * @property string $SUM(r.def_item_qty)
 * @property string $SUM(r.def_item_price * r.def_item_qty)
 */
class Openingreport extends \yii\db\ActiveRecord
{
   
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'openingreport';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['item_type_id', 'item_id', 'def_item_uom'], 'integer'],
            [['Total_Qty', 'Total_AMOUNT'], 'number']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'item_type_id' => 'Item Type ID',
            'item_id' => 'Item ID',
            'def_item_uom' => 'Def Item Uom',
            'Total_Qty' => 'Total Quantity',
            'Total_AMOUNT' => 'Total Amount',
        ];
    }

    //---------------------------------------------------------------------------------------------

    public function getItemType()
    {
        return $this->hasOne(ItemType::className(), ['id' => 'item_type_id']);
    }

    public function getItem()
    {
        return $this->hasOne(Item::className(), ['id' => 'item_id']);
    }

    public function getUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'def_item_uom']);
    }

    public function getTotalQty()
    {
        return ;
    }
}
