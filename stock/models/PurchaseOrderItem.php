<?php

namespace app\modules\stock\models;

use Yii;

/**
 * This is the model class for table "purchase_order_item".
 *
 * @property integer $id
 * @property integer $purchase_order_id
 * @property integer $item_id
 * @property integer $purchase_order_item_uom
 * @property string $purchase_order_item_qty
 * @property string $purchase_order_item_rate
 *
 * @property PurchaseOrder $purchaseOrder
 * @property Item $item
 */
class PurchaseOrderItem extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'purchase_order_item';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['purchase_order_id', 'item_id', 'purchase_order_item_uom'], 'integer'],
            [['purchase_order_item_qty', 'purchase_order_item_rate'], 'number']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'purchase_order_id' => 'Purchase Order ID',
            'item_id' => 'Item ID',
            'purchase_order_item_uom' => 'Purchase Order Item Uom',
            'purchase_order_item_qty' => 'Purchase Order Item Qty',
            'purchase_order_item_rate' => 'Purchase Order Item Rate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::className(), ['id' => 'purchase_order_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItem()
    {
        return $this->hasOne(Item::className(), ['id' => 'item_id']);
    }
}
