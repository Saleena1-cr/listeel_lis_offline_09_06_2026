<?php

namespace app\modules\stockDelivery\models;

use Yii;

/**
 * This is the model class for table "sales_item".
 *
 * @property integer $id
 * @property integer $sales_order_id
 * @property integer $item_id
 * @property integer $sales_item_uom
 * @property string $sales_item_qty
 * @property string $sales_item_cost_price
 * @property string $sales_item_price_with_tax
 * @property string $sales_item_discount_price
 * @property string $sales_item_discount_price_with_tax
 * @property string $sales_item_updated_by
 * @property string $sales_item_updated_on
 * @property string $sales_item_update_ops
 *
 * @property Item $item
 * @property SalesOrder $salesOrder
 * @property Uom $salesItemUom
 * @property SalesItemTax[] $salesItemTaxes
 */
class SalesItem extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_item';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'sales_order_id', 'item_id', 'sales_item_uom', 'sales_item_qty', 'sales_item_cost_price', 'sales_item_price_with_tax', 'sales_item_discount_price', 'sales_item_discount_price_with_tax'], 'required'],
            [['id', 'sales_order_id', 'item_id', 'sales_item_uom'], 'integer'],
            [['sales_item_qty', 'sales_item_cost_price', 'sales_item_price_with_tax', 'sales_item_discount_price', 'sales_item_discount_price_with_tax'], 'number'],
            [['sales_item_updated_on'], 'safe'],
            [['sales_item_updated_by'], 'string', 'max' => 10],
            [['sales_item_update_ops'], 'string', 'max' => 3]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'sales_order_id' => 'Sales Order ID',
            'item_id' => 'Item ID',
            'sales_item_uom' => 'Sales Item Uom',
            'sales_item_qty' => 'Sales Item Qty',
            'sales_item_cost_price' => 'Sales Item Cost Price',
            'sales_item_price_with_tax' => 'Sales Item Price With Tax',
            'sales_item_discount_price' => 'Sales Item Discount Price',
            'sales_item_discount_price_with_tax' => 'Sales Item Discount Price With Tax',
            'sales_item_updated_by' => 'Sales Item Updated By',
            'sales_item_updated_on' => 'Sales Item Updated On',
            'sales_item_update_ops' => 'Sales Item Update Ops',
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
    public function getSalesOrder()
    {
        return $this->hasOne(SalesOrder::className(), ['id' => 'sales_order_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesItemUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'sales_item_uom']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesItemTaxes()
    {
        return $this->hasMany(SalesItemTax::className(), ['sales_item_id' => 'id']);
    }
}
