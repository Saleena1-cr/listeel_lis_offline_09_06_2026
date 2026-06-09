<?php

namespace app\modules\stock\models;

use Yii;

/**
 * This is the model class for table "received_purchase_view".
 *
 * @property integer $purchase_item_id
 * @property integer $purchase_order_id
 * @property integer $purchase_order_item_uom
 * @property string $purchase_order_item_qty
 * @property integer $id
 * @property integer $stock_receipt_id
 * @property integer $item_id
 * @property integer $warehouse_id
 * @property integer $def_item_uom
 * @property string $def_item_qty
 * @property string $received_item_updated_by
 * @property string $received_item_updated_on
 * @property string $received_item_update_ops
 * @property integer $alt_item_uom
 * @property string $alt_item_qty
 */
class ReceivedPurchaseView extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'received_purchase_view';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['purchase_item_id', 'purchase_order_id', 'purchase_order_item_uom', 'id', 'stock_receipt_id', 'item_id', 'warehouse_id', 'def_item_uom', 'alt_item_uom'], 'integer'],
            [['purchase_order_item_qty', 'def_item_qty', 'alt_item_qty'], 'number'],
            [['id', 'alt_item_uom', 'alt_item_qty'], 'required'],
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
            'purchase_item_id' => 'Purchase Item ID',
            'purchase_order_id' => 'Purchase Order ID',
            'purchase_order_item_uom' => 'Purchase Order Item Uom',
            'purchase_order_item_qty' => 'Purchase Order Item Qty',
            'id' => 'ID',
            'stock_receipt_id' => 'Stock Receipt ID',
            'item_id' => 'Item ID',
            'warehouse_id' => 'Warehouse ID',
            'def_item_uom' => 'Def Item Uom',
            'def_item_qty' => 'Def Item Qty',
            'received_item_updated_by' => 'Received Item Updated By',
            'received_item_updated_on' => 'Received Item Updated On',
            'received_item_update_ops' => 'Received Item Update Ops',
            'alt_item_uom' => 'Alt Item Uom',
            'alt_item_qty' => 'Alt Item Qty',
        ];
    }
}
