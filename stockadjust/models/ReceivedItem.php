<?php

namespace app\modules\stockadjust\models;

use Yii;

use app\modules\distribution\models\Warehouse;
use app\modules\stock\models\Stock;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;
use app\modules\setup\models\Itemuom;

/**
 * This is the model class for table "received_item".
 *
 * @property integer $id
 * @property integer $stock_receipt_id
 * @property integer $item_id
 * @property integer $warehouse_id
 * @property integer $def_item_uom
 * @property string $def_item_qty
 * @property string $def_item_price
 * @property string $received_item_updated_by
 * @property string $received_item_updated_on
 * @property string $received_item_update_ops
 * @property integer $alt_item_uom
 * @property string $alt_item_qty
 *
 * @property StockReceipt $stockReceipt
 * @property Item $item
 * @property Warehouse $warehouse
 */
class ReceivedItem extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'received_item';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['stock_receipt_id', 'item_id', 'warehouse_id', 'def_item_uom', 'alt_item_uom'], 'integer'],
            [['def_item_qty', 'def_item_price', 'alt_item_qty'], 'number'],
            [['item_id', 'warehouse_id', 'def_item_uom', 'def_item_qty', 'def_item_price'], 'required'],
            [['received_item_updated_on'], 'safe'],
            [['received_item_updated_by'], 'string', 'max' => 10],
            [['received_item_update_ops'], 'string', 'max' => 3]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'stock_receipt_id' => 'Stock Receipt ID',
            'item_id' => 'Item ID',
            'warehouse_id' => 'Warehouse ID',
            'def_item_uom' => 'Def Item Uom',
            'def_item_qty' => 'Def Item Qty',
            'def_item_price' => 'Def Item Price',
            'received_item_updated_by' => 'Received Item Updated By',
            'received_item_updated_on' => 'Received Item Updated On',
            'received_item_update_ops' => 'Received Item Update Ops',
            'alt_item_uom' => 'Alt Item Uom',
            'alt_item_qty' => 'Alt Item Qty',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStockReceipt()
    {
        return $this->hasOne(StockReceipt::className(), ['id' => 'stock_receipt_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItem()
    {
        return $this->hasOne(Item::className(), ['id' => 'item_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getWarehouse()
    {
        return $this->hasOne(Warehouse::className(), ['id' => 'warehouse_id']);
    }

    public function getItemUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'def_item_uom']);
    }
}
