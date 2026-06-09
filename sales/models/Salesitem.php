<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_item".
 *
 * @property integer $id
 * @property integer $sales_order_id
 * @property integer $item_id
 * @property integer $sales_item_uom
 * @property string $sales_item_qty
 * @property string $sales_item_price_with_tax
 * @property string $sales_item_discount_price_with_tax
 * @property string $sales_item_updated_by
 * @property string $sales_item_updated_on
 * @property string $sales_item_update_ops
 * @property string $sales_item_tax
 *
 * @property Item $item
 * @property SalesOrderr $salesOrder
 * @property Uom $salesItemUom
 */
class Salesitem extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_item';
    }
	public $sub_total;
	public $return_amount;
	public $sales_return_qty;
	public $stock;
	public $reserve;
	
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['item_id','sales_item_qty'], 'required'],
            [['id', 'sales_order_id', 'item_id', 'sales_item_uom'], 'integer'],
			// updated sushil start
            [['sales_item_qty', 'sales_item_price_with_tax', 'sales_item_discount_price_with_tax', 'sales_item_qty_requested', 'quantity_discount'], 'number'],
			// updated sushil stop
            ['sales_item_qty', 'compare', 'compareValue' => 0, 'operator' => '>'],
            ['sales_item_discount_price_with_tax', 'compare', 'compareValue' => 0, 'operator' => '>'],
            [['sales_item_updated_on'], 'safe'],
            [['sales_item_updated_by'], 'string', 'max' => 10],
            [['sales_item_update_ops'], 'string', 'max' => 3],
            ['sales_return_qty', 'compare', 'compareValue' =>'sales_item_qty', 'operator' => '<='],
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
            'item_id' => 'Item',
            'sales_item_uom' => 'Uom',
            // Updated Sushil start
            'sales_item_qty_requested' => 'Order Qty',
            'sales_item_qty' => 'Actual Qty',
            // Updated Sushil stop
            'sales_item_cost_price' => 'Cost Price',
            'sales_item_price_with_tax' => 'Sales Price',
            'sales_item_discount_price_with_tax' => 'Price',
            'sales_item_discount_price_with_tax' => 'Dis Price',
            'sales_item_updated_by' => 'Updated By',
            'sales_item_updated_on' => 'Updated On',
            'sales_item_update_ops' => 'Update Ops',
            
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
public function getSubtotal() {
    return $this->sales_item_qty * $this->sales_item_discount_price_with_tax;
}



public function getReturnamount() {
    return $this->sales_item_qty * $this->sales_item_discount_price_with_tax;
}

    public function getItem()
    {
        return $this->hasOne(Item::className(), ['id' => 'item_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrder()
    {
        return $this->hasOne(SalesOrderr::className(), ['id' => 'sales_order_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesItemUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'sales_item_uom']);
    }
}
