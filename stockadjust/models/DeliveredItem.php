<?php

namespace app\modules\stockadjust\models;

use Yii;

use app\modules\distribution\models\Warehouse;
use app\modules\stock\models\Stock;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;
use app\modules\setup\models\Itemuom;

/**
 * This is the model class for table "delivered_item".
 *
 * @property integer $id
 * @property integer $stock_delivery_id
 * @property integer $item_id
 * @property integer $warehouse_id
 * @property integer $item_uom
 * @property string $item_qty
 * @property string $delivered_item_updated_by
 * @property string $delivered_item_updated_on
 * @property string $delivered_item_update_ops
 * @property integer $alt_item_uom
 * @property string $alt_item_qty
 *
 * @property Item $item
 * @property StockDelivery $stockDelivery
 * @property Uom $itemUom
 * @property Warehouse $warehouse
 */
class DeliveredItem extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'delivered_item';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['stock_delivery_id', 'item_id', 'warehouse_id', 'item_uom', 'alt_item_uom'], 'integer'],
            [['item_qty', 'alt_item_qty','item_price'], 'number'],
            [['delivered_item_updated_on'], 'safe'],
            [['delivered_item_updated_by'], 'string', 'max' => 10],
            [['delivered_item_update_ops'], 'string', 'max' => 3],
            [['item_price', 'item_id', 'warehouse_id', 'item_uom', 'item_qty'], 'required'],

        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'stock_delivery_id' => 'Stock Delivery ID',
            'item_id' => 'Item ID',
            'warehouse_id' => 'Warehouse ID',
            'item_uom' => 'Item Uom',
            'item_qty' => 'Item Qty',
            'delivered_item_updated_by' => 'Delivered Item Updated By',
            'delivered_item_updated_on' => 'Delivered Item Updated On',
            'delivered_item_update_ops' => 'Delivered Item Update Ops',
            'alt_item_uom' => 'Alt Item Uom',
            'alt_item_qty' => 'Alt Item Qty',
        ];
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
    public function getStockDelivery()
    {
        return $this->hasOne(StockDelivery::className(), ['id' => 'stock_delivery_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'item_uom']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getWarehouse()
    {
        return $this->hasOne(Warehouse::className(), ['id' => 'warehouse_id']);
    }
}
